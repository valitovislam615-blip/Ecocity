@extends('layouts.app')
@section('title','Экологические мероприятия — EcoCity')
@section('content')<section class="page-hero"><div class="container"><span class="eyebrow">ВЫБИРАЙТЕ И УЧАСТВУЙТЕ</span><h1>Экологические мероприятия</h1><p>Уборки и озеленение в разных районах города.</p></div></section><section class="section"><div class="container">
<form class="filters" method="get"><input name="q" value="{{request('q')}}" placeholder="Поиск по названию или адресу"><button class="btn">Найти</button>@auth @if(auth()->user()->isAdmin())<a class="btn btn-outline" href="/events/new">Создать мероприятие</a>@endif @endauth</form>
<div class="cards">@forelse($events as $event)@include('partials.event-card')@empty<p>Мероприятия не найдены.</p>@endforelse</div><div class="pagination">{{$events->links()}}</div></div></section>@endsection
