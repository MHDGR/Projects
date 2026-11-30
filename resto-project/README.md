# مدیریت رستوران - Laravel 10 + Sanctum

پروژه ساده API برای رستوران. غذا، کاربر و سفارش.

## چی داره
- منوی غذا (عمومی برای دیدن، بقیه با توکن)
- ثبت‌نام و مدیریت پروفایل کاربر
- ثبت سفارش با آیتم‌ها، تخفیف و مالیات
- اعتبارسنجی با FormRequest و خروجی با Resource

## نصب

```bash
composer create-project laravel/laravel:^10.0 restaurant
cd restaurant
composer require laravel/sanctum:^3.3
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

فایل‌های این پروژه رو کپی کن روی پروژه جدید (app و database و routes/api.php).

`.env` رو اینجوری ست کن:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant
DB_USERNAME=root
DB_PASSWORD=
```

بعد:

```bash
php artisan migrate --seed
php artisan serve
```

## API ها

| متد | مسیر | دسترسی |
|---|---|---|
| POST | /api/users | عمومی - ثبت‌نام |
| POST | /api/login | عمومی |
| POST | /api/logout | توکن |
| GET/PUT/DELETE | /api/users/{id} | توکن (فقط خودش) |
| GET | /api/foods | عمومی |
| POST/PUT/DELETE | /api/foods | توکن |
| GET/POST/PUT/DELETE | /api/orders | توکن (فقط سفارش‌های خودش) |

هدر:

```
Authorization: Bearer TOKEN
```

### نمونه سفارش
```json
{
  "items": [
    { "food_id": 1, "quantity": 2 },
    { "food_id": 3, "quantity": 1 }
  ],
  "discount": 20000,
  "tax": 10000
}
```

قیمت از جدول foods خونده میشه و final_price = subtotal - discount + tax حساب میشه.

## Postman
کالکشن `postman/restaurant.postman_collection.json` رو ایمپورت کن. اول ثبت‌نام بعد لاگین، توکن اتومات ذخیره میشه.
