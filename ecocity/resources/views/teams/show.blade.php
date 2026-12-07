@extends('layouts.app')
@section('title',$team->name.' — EcoCity')
@section('content')<section class="section"><div class="container narrow"><a class="text-link" href="/teams">← Все команды</a><h1>{{$team->name}}</h1><p>{{$team->description}}</p><p>Капитан: {{$team->captain->name}}</p><h2>Участники</h2><ul>@foreach($team->members as $m)<li>{{$m->user->name}} @if($m->user_id===$team->captain_id)<b>· Капитан</b>@endif</li>@endforeach</ul>
@auth @if(auth()->user()->teamMembership()->doesntExist() && auth()->id()!==$team->captain_id)<form method="post" action="/teams/{{$team->id}}/join">@csrf<button class="btn">Подать заявку</button></form>@endif
@if(auth()->id()===$team->captain_id)<h2>Заявки на вступление</h2>@foreach($team->requests->where('status','pending') as $join)<div class="request-row"><span>{{$join->user->name}}</span><form method="post" action="/teams/{{$team->id}}/requests/{{$join->id}}">@csrf<button name="decision" value="approved" class="btn">Одобрить</button><button name="decision" value="rejected" class="btn btn-outline">Отклонить</button></form></div>@endforeach @endif @endauth
</div></section>@endsection
