# مدیریت پرواز - Laravel 10 + Sanctum

API ساده برای مدیریت خلبان و هواپیما.

## امکانات
- ثبت‌نام خلبان (عمومی)
- CRUD هواپیماها (فقط با توکن)
- لاگین/لاگ‌اوت با Sanctum

## راه‌اندازی

```bash
composer create-project laravel/laravel:^10.0 flight-management
cd flight-management
composer require laravel/sanctum:^3.3
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

فایل‌های پروژه (Models, Controllers, Requests, Resources, migrations, seeder, routes/api.php) رو کپی کن.

در `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flight_management
DB_USERNAME=root
DB_PASSWORD=
```

دیتابیس خالی بساز بعد:

```bash
php artisan migrate --seed
php artisan serve
```

## API

| متد | مسیر | دسترسی |
|---|---|---|
| POST | /api/pilots | عمومی - ثبت خلبان |
| POST | /api/login | عمومی |
| POST | /api/logout | توکن |
| GET/PUT/DELETE | /api/pilots/{id} | توکن |
| GET/POST/PUT/DELETE | /api/airplanes | توکن |

توکن رو اینجوری بفرست:

```
Authorization: Bearer TOKEN
```

## تست
کالکشن Postman داخل پوشه postman هست. اول خلبان ثبت کن، بعد لاگین کن تا توکن ست بشه.

کاربر نمونه بعد از seed:
- ایمیل: mehdi@test.com
- رمز: password123
