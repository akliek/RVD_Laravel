# Tasks App (RVD_Laravel)

Підсумковий проєкт з дисципліни «Розробка веб-додатків на основі фреймворку Laravel»: менеджер задач, у якому зібрано практичні завдання до лекцій 0–6.

Студент: Клєк Антон, КН-23-1 (КНУБА, кафедра інформаційних технологій).
Звіт до проєкту: `Підсумковий_звіт_Клєк_Антон.docx`.

## Можливості

- реєстрація, вхід і вихід користувачів;
- задачі (опис, статус `pending` / `in_progress` / `done`, термін виконання): створення, перегляд, редагування, видалення;
- валідація через Form Request-класи;
- доступ лише до власних задач (`TaskPolicy`, чужа задача повертає 404), сторінка `/admin` лише для адміністратора;
- JSON API `/api/tasks` з HTTP Basic-автентифікацією;
- лист власнику після створення задачі, що надсилається через чергу;
- інтерфейс на Blade, Tailwind CSS та daisyUI; Vite із SCSS;
- автоматичні тести на Pest.

## Вимоги

PHP 8.4 або новіший, Composer, Node.js та npm (зручно використовувати Laravel Herd).

## Запуск

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm run build
php artisan serve
```

Застосунок відкриється за адресою http://127.0.0.1:8000. Зареєструйтеся на `/register`, після цього стають доступні задачі на `/tasks`.

Лист про нову задачу надсилається через чергу, тому для його обробки в окремому терміналі запустіть:

```bash
php artisan queue:work
```

(за замовчуванням листи записуються у `storage/logs/laravel.log`).

Щоб зробити користувача адміністратором (сторінка `/admin`):

```bash
php artisan tinker
>>> App\Models\User::first()->update(['is_admin' => true]);
```

## API

```bash
curl -i -u "email:пароль" http://127.0.0.1:8000/api/tasks -H "Accept: application/json"
```

Доступні `GET /api/tasks`, `POST /api/tasks`, `GET|PATCH|DELETE /api/tasks/{id}`.

## Тести

```bash
php artisan test
```
