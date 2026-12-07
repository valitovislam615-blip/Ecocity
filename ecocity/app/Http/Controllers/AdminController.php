<?php
namespace App\Http\Controllers;
use App\Models\{VolunteerApplication,User};
use Illuminate\Http\Request; use Illuminate\Support\Facades\{DB,Hash};
use Illuminate\Support\Str;
class AdminController extends Controller {
 public function applications(){ $apps=VolunteerApplication::when(request('status'),fn($q,$s)=>$q->where('status',$s))->orderByRaw("CASE WHEN status='pending' THEN 0 ELSE 1 END")->latest()->paginate(15);return view('admin.applications',compact('apps')); }
 public function decide(Request $r,VolunteerApplication $application){$r->validate(['decision'=>'required|in:approved,rejected','reason'=>'required_if:decision,rejected|string|min:10']);abort_unless($application->status==='pending',422,'Заявка уже рассмотрена.');DB::transaction(function()use($r,$application){if($r->decision==='approved'){abort_if(User::where('email',$application->email)->exists(),422,'Пользователь с таким адресом электронной почты уже зарегистрирован.');$password=Str::random(12);User::create(['name'=>$application->name,'email'=>$application->email,'phone'=>$application->phone,'password'=>Hash::make($password),'role'=>'user','must_change_password'=>true]);} $application->update(['status'=>$r->decision,'decision_reason'=>$r->reason]);});return back()->with('success','Решение по заявке сохранено.');}
 public function users(){ $users=User::where('role','user')->when(request('q'),fn($q,$s)=>$q->where(fn($x)=>$x->where('name','like',"%$s%")->orWhere('email','like',"%$s%")->orWhere('phone','like',"%$s%")))->latest()->paginate(15)->withQueryString();return view('admin.users',compact('users')); }
}
