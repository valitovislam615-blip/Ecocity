@extends('layouts.app')

@section('title', 'Создать команду — EcoCity')

@section('content')
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Новая команда</span>
        <h1>Создать команду</h1>
        <p>Соберите команду участников и задайте нужный лимит мест.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="margin-bottom: 16px;">
            <a href="/teams">← Назад к списку команд</a>
        </div>

        <div class="team-form-card" style="max-width: 700px;">
            @if ($errors->any())
                <div style="padding: 14px 16px; border-radius: 11px; margin-bottom: 20px; background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(248, 113, 113, 0.45); color: #fecaca;">
                    <strong>Проверьте заполнение полей:</strong>
                    <ul style="margin: 6px 0 0 18px; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/teams" style="display: flex; flex-direction: column; gap: 18px;">
                @csrf

                <div>
                    <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px;">Название команды</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Например: Ночной дозор" required>
                </div>

                <div>
                    <label for="description" style="display: block; font-weight: 600; margin-bottom: 6px;">Описание</label>
                    <textarea id="description" name="description" rows="4" placeholder="Чем занимается команда и какие задачи планируете...">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label for="max_members" style="display: block; font-weight: 600; margin-bottom: 6px;">Количество участников</label>
                    <input id="max_members" type="number" name="max_members" min="1" max="100" value="{{ old('max_members', 5) }}" style="max-width: 190px;" required>
                </div>

                @isset($users)
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Добавить участников сразу</label>
                        <div style="max-height: 230px; overflow-y: auto; border: 1px solid var(--border-subtle); border-radius: 12px; padding: 8px; background: var(--bg-elevated); display: flex; flex-direction: column; gap: 6px;">
                            @php
                                $selectedIds = collect(old('member_ids', []))->map(fn ($id) => (int) $id)->all();
                            @endphp

                            @foreach ($users as $user)
                                <label style="display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 9px; cursor: pointer;">
                                    <input
                                        type="checkbox"
                                        name="member_ids[]"
                                        value="{{ $user->id }}"
                                        style="width: auto;"
                                        @if (in_array((int) $user->id, $selectedIds, true)) checked @endif
                                    >
                                    <span>
                                        <strong>{{ $user->name }}</strong>
                                        <span style="display: block; font-size: 0.82rem; color: var(--text-secondary);">{{ $user->email }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endisset

                <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 6px;">
                    <button type="submit" class="btn btn-amber">Создать команду</button>
                    <a href="/teams" class="btn btn-outline">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection