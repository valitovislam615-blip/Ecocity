<?php
namespace App\Http\Controllers;
use App\Http\Requests\VolunteerRequest; use App\Models\{Direction,VolunteerApplication,User};
use Illuminate\Http\Request; use Illuminate\Support\Facades\RateLimiter;
class VolunteerController extends Controller {
 public function show(){return view('volunteer', ['directions'=>Direction::all()]);}
 public function store(VolunteerRequest $request){$key='volunteer:'.$request->ip();if(RateLimiter::tooManyAttempts($key,config('ecocity.volunteer_form_rate_limit')))abort(429);RateLimiter::hit($key,3600);if($request->filled('website'))return redirect('/volunteer/thanks');$d=$request->validated();if(User::where('email',$d['email'])->exists())return back()->withErrors(['email'=>'Пользователь с таким адресом электронной почты уже зарегистрирован.'])->withInput();if(VolunteerApplication::where('email',$d['email'])->where('status','pending')->exists())return back()->withErrors(['email'=>'Заявка с таким адресом уже находится на рассмотрении.'])->withInput();$app=VolunteerApplication::create(['name'=>$d['name'],'email'=>$d['email'],'phone'=>$d['phone'],'participation_type'=>$d['participation_type'],'team_name'=>$d['team_name']??null,'direction_id'=>$d['direction_id'],'preferred_times'=>$d['preferred_times'],'comment'=>$d['comment']??null,'status'=>'pending']);return redirect('/volunteer/thanks')->with('application_id',$app->id);}
 public function thanks(){return view('thanks');}
}
