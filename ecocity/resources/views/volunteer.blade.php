@extends('layouts.app')
@section('title','Как стать волонтёром — EcoCity')
@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">ПРИСОЕДИНЯЙТЕСЬ</span><h1>Как стать волонтёром</h1><p>Вступить в сообщество EcoCity просто — всего пять шагов.</p></div></section>
<section class="section"><div class="container split"><div><h2>Пять шагов к участию</h2><ol class="steps"><li>Познакомьтесь с деятельностью EcoCity.</li><li>Подайте предварительную заявку на этой странице.</li><li>Создайте команду или присоединитесь к существующей.</li><li>Выберите подходящее экологическое мероприятие.</li><li>Примите участие в мероприятии в составе команды.</li></ol><img class="rounded-photo" src="/media/images/volunteer.jpg" alt="Волонтёрская уборка"></div>
<div class="form-card"><h2>Предварительная регистрация</h2><p class="muted">Поля, отмеченные *, обязательны.</p>@auth <p>Вы уже участник сообщества EcoCity.</p><a class="btn" href="/teams">Найти команду</a>@else
<form method="post" action="/volunteer">@csrf
<label>Имя и фамилия *<input name="name" value="{{old('name')}}" required minlength="2" maxlength="100" placeholder="Айгерим Садыкова"></label>
<label>Электронная почта *<input type="email" name="email" value="{{old('email')}}" required placeholder="name@example.com"></label>
<label>Номер телефона *<input name="phone" value="{{old('phone')}}" required placeholder="+7 (700) 000-00-00"></label>
<label>Формат участия *<select name="participation_type" required><option value="individual">Индивидуальное участие</option><option value="team" @selected(old('participation_type')==='team')>Участие в составе команды</option></select></label>
<label>Название команды<input name="team_name" value="{{old('team_name')}}" placeholder="Название команды"></label>
<label>Предпочтительное направление *<select name="direction_id" required>@foreach($directions as $d)<option value="{{$d->id}}">{{$d->name}}</option>@endforeach</select></label>
<fieldset><legend>Удобное время *</legend><label class="check"><input type="checkbox" name="preferred_times[]" value="weekdays_morning"> Будние дни утром</label><label class="check"><input type="checkbox" name="preferred_times[]" value="weekdays_evening"> Будние дни вечером</label><label class="check"><input type="checkbox" name="preferred_times[]" value="weekends"> Выходные дни</label></fieldset>
<label>Комментарий<textarea name="comment" rows="3" maxlength="1000">{{old('comment')}}</textarea></label>
<div class="trap"><label>Не заполняйте это поле<input name="website" tabindex="-1" autocomplete="off"></label></div>
<label class="check"><input type="checkbox" name="consent" value="1" required> Согласен на обработку персональных данных *</label>
<button class="btn" type="submit">Отправить заявку</button><p class="muted small">Это предварительная заявка. После рассмотрения координатор свяжется с вами по электронной почте.</p>
</form>@endauth</div></div></section>
@endsection
