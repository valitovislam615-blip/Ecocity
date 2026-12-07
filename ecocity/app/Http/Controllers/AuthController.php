<?php
namespace App\Http\Controllers;
use App\Http\Requests\RegisterRequest; use App\Models\User; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use Illuminate\Support\Facades\Hash; use Illuminate\Support\Facades\RateLimiter; use Illuminate\Support\Str;
class AuthController extends Controller {
 public function registerForm(){return view('auth.register');}
 public function register(RegisterRequest $request){$data=$request->validated();$data['role']='user';$data['password']=Hash::make($data['password']);$user=User::create($data);Auth::login($user);$request->session()->regenerate();return redirect('/teams')->with('success','Регистрация прошла успешно.');}
 public function loginForm(){return view('auth.login');}
 public function login(Request $request){$request->validate(['email'=>'required|email','password'=>'required']);$key=Str::lower($request->email).'|'.$request->ip();if(RateLimiter::tooManyAttempts($key,config('ecocity.login_max_attempts')))return back()->withErrors(['email'=>'Слишком много попыток входа. Повторите через '.RateLimiter::availableIn($key).' сек.']);$credentials=['email'=>mb_strtolower(trim($request->email)),'password'=>$request->password];if(!Auth::attempt($credentials,$request->boolean('remember'))){RateLimiter::hit($key,60);return back()->withErrors(['email'=>'Неверный адрес электронной почты или пароль.']);}RateLimiter::clear($key);if(auth()->user()->is_blocked){Auth::logout();return back()->withErrors(['email'=>'Ваша учётная запись заблокирована. Обратитесь к администратору.']);}$request->session()->regenerate();return redirect()->intended('/teams');}
 public function logout(Request $request){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect('/');}
}
