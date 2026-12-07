EcoCity — установка и запуск

Требования: PHP 8.2+, Composer 2, MySQL 8.0, Node.js 20+ (для Vite при необходимости).
1. cd ecocity
2. composer install
3. cp .env.example .env
4. Создать базу ecocity с utf8mb4_unicode_ci и настроить DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD.
5. php artisan key:generate
6. php artisan migrate --seed
7. php artisan serve

Демонстрационные учётные записи:
admin@ecocity.wsk / adminpass
user01@ecocity.wsk / userpass1
user02@ecocity.wsk / userpass1

Почта: MAIL_MAILER=log — содержимое писем в storage/logs/laravel.log.
Планировщик: php artisan schedule:work (после реализации расписания).
Очередь: php artisan queue:work (QUEUE_CONNECTION=database).
Тесты: php artisan test.

Ограничения: см. README.md и decisions.md. Проверяйте бизнес-операции на MySQL 8, а не SQLite.
