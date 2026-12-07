<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\TeamMember;
use App\Models\TeamJoinRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with('captain')
            ->withCount('members')
            ->where('is_dissolved', false)
            ->when(request('q'), function ($q, $s) {
                $q->where('name', 'like', '%' . $s . '%');
            })
            ->latest()
            ->get();

        return view('teams.index', compact('teams'));
    }

    public function show(Team $team)
    {
        abort_if($team->is_dissolved, 404);
        $team->load('captain', 'members.user', 'requests.user');

        return view('teams.show', compact('team'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();

        return view('teams.form', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'min:3', 'max:50'],
            'description'  => ['nullable', 'string', 'max:2000'],
            'max_members'  => ['required', 'integer', 'min:1', 'max:100'],
            'member_ids'   => ['nullable', 'array'],
            'member_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $team = DB::transaction(function () use ($data) {
            $team = Team::create([
                'name'         => $data['name'],
                'description'  => $data['description'] ?? null,
                'captain_id'   => auth()->id(),
                'max_members'  => $data['max_members'],
                'is_dissolved' => false,
            ]);

            $memberIds = collect($data['member_ids'] ?? [])
                ->push(auth()->id())
                ->unique()
                ->take($data['max_members']);

            foreach ($memberIds as $userId) {
                $existing = TeamMember::where('team_id', $team->id)
                    ->where('user_id', $userId)
                    ->latest('id')
                    ->first();

                if ($existing) {
                    $existing->update([
                        'joined_at'    => now(),
                        'left_at'      => null,
                        'leave_reason' => null,
                    ]);
                } else {
                    TeamMember::create([
                        'team_id'   => $team->id,
                        'user_id'   => $userId,
                        'joined_at' => now(),
                        'left_at'   => null,
                    ]);
                }
            }

            return $team;
        });

        return redirect()
            ->route('teams.show', $team)
            ->with('status', 'Команда успешно создана.');
    }

    public function addMember(Request $request, Team $team)
    {
        abort_if($team->is_dissolved, 404);
        abort_unless($team->captain_id === auth()->id(), 403, 'Только капитан может добавлять участников.');

        $data = $request->validate([
            'user_id' => ['nullable', 'integer', 'exists:users,id', 'required_without:email'],
            'email'   => ['nullable', 'email', 'exists:users,email', 'required_without:user_id'],
        ]);

        $user = isset($data['user_id'])
            ? User::findOrFail($data['user_id'])
            : User::where('email', $data['email'])->firstOrFail();

        DB::transaction(function () use ($team, $user) {
            $existing = TeamMember::where('team_id', $team->id)
                ->where('user_id', $user->id)
                ->latest('id')
                ->first();

            if ($existing && is_null($existing->left_at)) {
                return;
            }

            if ($existing && !is_null($existing->left_at)) {
                $existing->update([
                    'joined_at'    => now(),
                    'left_at'      => null,
                    'leave_reason' => null,
                ]);
                return;
            }

            TeamMember::create([
                'team_id'   => $team->id,
                'user_id'   => $user->id,
                'joined_at' => now(),
                'left_at'   => null,
            ]);
        });

        return back()->with('status', 'Участник добавлен в команду.');
    }

    public function join(Request $request, Team $team)
    {
        abort_if($team->is_dissolved, 404);

        $alreadyMember = TeamMember::where('team_id', $team->id)
            ->where('user_id', auth()->id())
            ->whereNull('left_at')
            ->exists();

        if ($alreadyMember) {
            return back()->with('status', 'Вы уже состоите в этой команде.');
        }

        TeamMember::create([
            'team_id'   => $team->id,
            'user_id'   => auth()->id(),
            'joined_at' => now(),
            'left_at'   => null,
        ]);

        return back()->with('status', 'Вы вступили в команду.');
    }

    public function decide(Request $request, Team $team, TeamJoinRequest $join)
    {
        abort_unless($team->captain_id === auth()->id(), 403);
        abort_unless($join->team_id === $team->id, 404);

        $action = $request->input('action');

        if ($action === 'approve') {
            $join->update(['status' => 'approved']);

            TeamMember::firstOrCreate(
                [
                    'team_id' => $team->id,
                    'user_id' => $join->user_id,
                ],
                [
                    'joined_at' => now(),
                    'left_at'   => null,
                ]
            );
        } elseif ($action === 'reject') {
            $join->update(['status' => 'rejected']);
        }

        return back();
    }
}