@extends('layouts.app')
@section('title','Вход — EcoCity')
@section('content')<section class="section"><div class="container narrow form-card"><h1>Вход в EcoCity</h1><form method="post" action="/login">@csrf<label>Email<input type="email" name="email" value="{{old('email')}}" required></label><label>Пароль<input type="password" name="password" required></label><label class="check"><input type="checkbox" name="remember"> Запомнить меня</label><button class="btn">Войти</button></form><p>Нет аккаунта? <a href="/register">Зарегистрироваться</a></p></div></section>@endsection
