<?php
namespace App\Http\Controllers;
use App\Models\{Event,Direction,Team,EventRegistration};
use App\Http\Requests\EventRequest;
class EventController extends Controller {
 public function index(){ $q=Event::with('direction')->withCount(['registrations as occupied_teams'=>fn($q)=>$q->where('status','confirmed')]); if(!auth()->user()?->isAdmin())$q->where('status','!=','draft'); else $q->when(request('status'),fn($q,$s)=>$q->where('status',$s));$q->when(request('direction'),fn($q,$d)=>$q->where('direction_id',$d));$q->when(request('q'),fn($q,$s)=>$q->where(fn($x)=>$x->where('title','like',"%$s%")->orWhere('address','like',"%$s%")));$events=$q->orderBy('starts_at')->paginate(9)->withQueryString();return view('events.index',compact('events')); }
 public function show(Event $event){if($event->status==='draft'&&!auth()->user()?->isAdmin())abort(404);$event->load('direction','registrations.team.members.user');return view('events.show',compact('event'));}
 public function create(){abort_unless(auth()->user()?->isAdmin(),403);return view('events.form',['event'=>new Event,'directions'=>Direction::all()]);}
 public function store(EventRequest $request){$d=$request->validated();$d['status']='draft';Event::create($d);return redirect('/events')->with('success','Мероприятие создано как черновик.');}
 public function edit(Event $event){abort_unless(auth()->user()?->isAdmin(),403);return view('events.form',compact('event')+['directions'=>Direction::all()]);}
 public function update(EventRequest $request,Event $event){abort_unless(auth()->user()?->isAdmin(),403);$event->update($request->validated());return redirect('/events/'.$event->id)->with('success','Мероприятие обновлено.');}
 public function status(Event $event){abort_unless(auth()->user()?->isAdmin(),403);$request=request();$request->validate(['status'=>'required|in:open,closed,completed,cancelled','cancel_reason'=>'required_if:status,cancelled|string|min:10']);$allowed=['draft'=>['open'],'open'=>['closed','draft','cancelled'],'closed'=>['open','completed','cancelled'],'completed'=>[],'cancelled'=>[]];abort_unless(in_array($request->status,$allowed[$event->status]??[]),422,'Недопустимый переход статуса.');if($request->status==='completed')abort_if(now()->lt($event->ends_at),422,'Мероприятие ещё не завершено.');$event->update(['status'=>$request->status,'cancel_reason'=>$request->cancel_reason]);cache()->forget('ecocity.stats');return back()->with('success','Статус мероприятия изменён.');}
 public function register(Event $event){$user=auth()->user();abort_unless($user,401);$team=$user->teamMembership?->team;abort_unless($team && $team->captain_id===$user->id,403);app(\App\Services\EventRegistrationService::class)->register($event,$team);return back()->with('success','Команда зарегистрирована.');}
}
