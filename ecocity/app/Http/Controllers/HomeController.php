<?php
namespace App\Http\Controllers;
use App\Models\{Event,User,Team,Direction};
use Illuminate\Support\Facades\Cache;
class HomeController extends Controller {
 public function home(){ $events=Event::with('direction')->whereIn('status',['open','closed'])->where('starts_at','>',now())->orderByRaw("CASE WHEN status='open' THEN 0 ELSE 1 END")->orderBy('starts_at')->limit(3)->get(); $stats=Cache::remember('ecocity.stats',now()->addMinutes(config('ecocity.stats_cache_minutes')),fn()=>['users'=>User::where('role','user')->where('is_blocked',false)->count(),'teams'=>Team::where('is_dissolved',false)->count(),'events'=>Event::where('status','completed')->count(),'volunteers'=>0]); return view('home',compact('events','stats')); }
 public function about(){ $directions=Direction::withCount(['events'=>fn($q)=>$q->where('status','!=','draft')])->get(); $stats=['users'=>User::where('role','user')->where('is_blocked',false)->count(),'teams'=>Team::where('is_dissolved',false)->count(),'events'=>Event::where('status','completed')->count(),'volunteers'=>0]; return view('about',compact('directions','stats')); }
}
