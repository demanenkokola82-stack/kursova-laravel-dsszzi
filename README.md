# СпецЗв'язок.Освіта

WEB-застосунок для запису військовослужбовців Державної служби спеціального зв'язку та захисту інформації України (ДССЗЗІ) на курси підвищення кваліфікації. Курсова робота з дисципліни «WEB-технології».

**Технології:** PHP 8.3+, Laravel 13, Blade, Tailwind CSS 4 (Vite), JavaScript, MariaDB / MySQL, Eloquent ORM. Архітектура — MVC.

## Можливості

| Роль | Функції |
|---|---|
| Гість | головна сторінка, каталог курсів, пошук, фільтри за категорією й датою, детальна сторінка, реєстрація, вхід |
| Військовослужбовець (`user`) | подання / скасування заявки, повторне подання, особистий кабінет, вихід |
| Адміністратор (`admin`) | CRUD курсів, завантаження зображень, публікація / архівування, заявки на курс, статистика |

Правила заявок: одна активна заявка на курс; кількість активних заявок не перевищує місткість (перевірка в транзакції з `SELECT … FOR UPDATE`); скасування звільняє місце; курс із заявками не видаляється, а архівується.

## Встановлення

Потрібні: PHP ≥ 8.3 (розширення `pdo_mysql`, `gd`, `fileinfo`), Composer, Node.js ≥ 20, MariaDB ≥ 10.6 або MySQL ≥ 8.

```bash
git clone <repo> spec-courses && cd spec-courses
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Створіть базу даних і вкажіть параметри в `.env`:

```sql
CREATE DATABASE spec_courses CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```dotenv
DB_CONNECTION=mysql   # або mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spec_courses
DB_USERNAME=root
DB_PASSWORD=
```

Міграції, демонстраційні дані, зображення та збірка ресурсів:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

Застосунок буде доступний за адресою http://localhost:8000.

## Демонстраційні облікові записи

Пароль для всіх: `password`

| Роль | Email |
|---|---|
| Адміністратор | admin@spec.test |
| Військовослужбовець | petrenko@spec.test, kovalenko@spec.test, shevchuk@spec.test, bondar@spec.test, melnyk@spec.test, tkachenko@spec.test |

Сідер створює 4 категорії, 16 курсів (13 опубліковано, 2 чернетки, 1 архів), 17 активних і 3 скасовані заявки, курс «Аналіз шкідливого програмного забезпечення» має всі місця зайнятими.

## Тестування

```bash
php artisan test
```

37 Feature-тестів (144 перевірки) у `tests/Feature`: публічні сторінки, автентифікація й авторизація, CRUD і валідація, механізм заявок, особистий кабінет, статистика. За замовчуванням тести використовують SQLite в пам'яті (`phpunit.xml`).

Запуск тестів на MySQL (окрема база `spec_courses_test`, PowerShell):

```powershell
$env:DB_CONNECTION='mysql'; $env:DB_DATABASE='spec_courses_test'; php vendor/bin/phpunit --testdox
```

Перевірено на MySQL 9.7.1 (DBngin): 37/37 тестів успішні.

## Структура

```
app/Http/Controllers/        HomeController, ItemController, ApplicationController, CabinetController
app/Http/Controllers/Admin/  DashboardController, ItemController (CRUD), ItemApplicationController, StatisticsController
app/Http/Controllers/Auth/   LoginController, RegisterController
app/Http/Middleware/         EnsureUserIsAdmin (аліас admin)
app/Http/Requests/           StoreItemRequest, UpdateItemRequest
app/Models/                  User, Category, Item, Application
database/migrations|seeders|factories
resources/views/             layouts, partials, components, items, auth, cabinet, admin, errors
resources/js/app.js          мобільне меню, підтвердження дій, перегляд зображення, лічильники
routes/web.php               усі маршрути
```
