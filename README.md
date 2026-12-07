# EcoCity — Laravel volunteer platform

Реализация учебного проекта по `EcoCity_task.pdf`.

## Стек
PHP 8.2+, Laravel 11/12, MySQL 8, Blade, HTML/CSS, Vite (без SPA и CSS-фреймворков).

## Быстрый запуск
1. Установить PHP 8.2+, Composer, MySQL 8 и Node.js.
2. `cd ecocity`
3. `composer install`
4. `cp .env.example .env`
5. Создать БД `ecocity`, заполнить параметры `DB_*` в `.env`.
6. `php artisan key:generate`
7. `php artisan migrate --seed`
8. `php artisan serve`
9. Открыть `http://127.0.0.1:8000`

Администратор: `admin@ecocity.wsk` / `adminpass`.
Пользователь: `user01@ecocity.wsk` / `userpass1`.

Письма пишутся в `storage/logs/laravel.log` (`MAIL_MAILER=log`).

## Состав
- Публичные страницы EcoCity, мероприятия из БД, форма предварительной заявки.
- Ручная регистрация/вход/выход (без Breeze/Jetstream/Fortify).
- Роли user/admin, профиль, команды, заявки в команды.
- Административные операции с мероприятиями и предварительными заявками.
- MySQL-миграции, сидеры, Form Request, Policies, сервисы, тесты-основа.
- Медиа-материалы из `media_files.zip`.

## Важно
Это рабочая базовая версия учебного проекта, а не заявление о полном прохождении всех 24 контрольных сценариев PDF. Полная спецификация также требует атомарной очереди ожидания, снимков состава, параллельной блокировки мест, полной истории аудита, отчётов, CSV, всех уведомлений, расширенных ограничений членства и обязательной Git-истории с ветками/тегами. Эти части отмечены в `decisions.md` и требуют отдельной реализации и проверки на MySQL 8.
# Ecocity
