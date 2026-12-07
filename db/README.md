# Database
Схема создаётся Laravel-миграциями в `ecocity/database/migrations`.
Основные сущности: users, directions, teams, team_members, team_join_requests, events, event_registrations, event_registration_members, volunteer_applications, notifications, audit_logs.
Для генерации ER-диаграммы импортируйте миграции в MySQL Workbench после `php artisan migrate`.
