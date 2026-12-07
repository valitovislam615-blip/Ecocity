@extends('layouts.app')
@section('title','Профиль — EcoCity')
@section('content')<section class="section"><div class="container narrow"><h1>Мой профиль</h1><div class="simple-card"><p><b>Имя:</b> {{auth()->user()->name}}</p><p><b>Email:</b> {{auth()->user()->email}}</p><p><b>Телефон:</b> {{auth()->user()->phone}}</p><p><b>Дата регистрации:</b> {{auth()->user()->created_at->format('d.m.Y')}}</p><a class="text-link" href="/teams">Мои команды →</a></div></div></section>@endsection
