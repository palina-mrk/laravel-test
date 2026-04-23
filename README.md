# Каталог товаров — тестовое задание (Junior Full-Stack)

Веб-приложение: **публичный каталог** и **админ-панель** для управления товарами. Реализовано по ТЗ: REST API на **Laravel**, интерфейс на **Vue 3 (Composition API)** и **Inertia.js**, БД **PostgreSQL**.

## Стек

| Слой        | Технологии |
|------------|------------|
| Backend    | Laravel 13+, REST API, Eloquent, Form Requests, API Resources, HTTP-статусы |
| Auth API   | Laravel Sanctum (Bearer-токен для операций изменения данных) |
| Frontend   | Vue 3, Inertia.js, Tailwind CSS, axios |
| БД         | PostgreSQL |
| Дополнительно | Docker Compose, soft delete у товаров, seeders, базовый PHPUnit-тест |

## Функциональность

### Публичная часть (без авторизации)

- **`/`** — список товаров с пагинацией (10–15 на страницу), краткое описание, категория, цена.
- **`/product/{id}`** — карточка товара; при отсутствии товара — сообщение об ошибке.
- Фильтр по категории (выпадающий список, запрос к API).
- Поиск по названию/описанию с **debounce**.

### Административная часть (токен в `localStorage`)

- **`/login`** — вход; после успеха токен сохраняется в браузере.
- В шапке: переход к управлению товарами и **выход** (очистка токена и `POST /api/logout`).
- **`/admin/products`** — таблица с кнопками «Изменить» / «Удалить», кнопка «Добавить товар»; перед удалением — **модальное подтверждение**.
- **`/admin/products/create`**, **`/admin/products/{id}/edit`** — поля: название, категория (из API), описание, цена; клиентская валидация; сохранение через API; после успеха — редирект на список.

### Backend: API

Префикс маршрутов: **`/api`**.

| Метод | Путь | Доступ | Описание |
|--------|------|--------|----------|
| POST | `/login` | публично | Выдача токена (`email`, `password`) |
| POST | `/logout` | Sanctum | Отзыв текущего токена |
| GET | `/categories` | публично | Все категории (без пагинации, для select) |
| GET | `/products` | публично | Список с пагинацией и связью `category`; query: `page`, `per_page` (10–15), `category_id`, `search` |
| GET | `/products/{id}` | публично | Один товар с категорией |
| POST | `/products` | Sanctum | Создание |
| PUT/PATCH | `/products/{id}` | Sanctum | Обновление |
| DELETE | `/products/{id}` | Sanctum | Удаление (soft delete) |

Валидация товара: `name` — обязательно, строка; `price` — число &gt; 0; `category_id` — существующая категория.

Чтение каталога — без токена; создание, изменение, удаление — только с заголовком `Authorization: Bearer <token>`.

## Запуск через Docker (рекомендуется)

Требования: Docker и Docker Compose.

```bash
cp .env.example .env
docker compose up --build
```

- Приложение: **http://localhost:8000**
- Vite (HMR): **http://localhost:5173**

Первый запуск миграций выполняется в контейнере `app`. Заполнение демо-данными и админом:

```bash
docker compose exec app php artisan db:seed
```

**Тестовый администратор (после сида):**

- Email: `admin@example.com`
- Пароль: `password`

## Локальный запуск (без Docker)

Нужны PHP 8.3+ (расширения **dom**, **xml**, **mbstring**, **pdo_pgsql** и др.), Composer, Node.js, PostgreSQL.

```bash
cp .env.example .env
# Укажите доступ к PostgreSQL в .env (DB_*)
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install
npm run build   # или npm run dev для разработки
php artisan serve
```

Тесты (SQLite in-memory по умолчанию в `phpunit.xml`):

```bash
php artisan test
```

## Структура проекта (ключевое)

- `routes/api.php` — REST и авторизация.
- `routes/web.php` — маршруты Inertia (публичные и админ-страницы).
- `app/Http/Controllers/Api/` — API-контроллеры.
- `app/Http/Requests/` — валидация форм.
- `app/Http/Resources/` — формат JSON-ответов.
- `resources/js/Pages/` — страницы Vue.
- `resources/js/composables/useAuth.js`, `useProductApi.js` — работа с токеном и API.

## Критерии ТЗ (кратко)

- Eloquent: связи, eager loading `with('category')`.
- Разделение: контроллеры, модели, Form Requests, Resources.
- Vue: Composition API (`ref`, `reactive`, `computed`, `watch`), состояние токена и загрузки/ошибок, обработка ошибок API.

## Лицензия

Исходный каркас приложения — [MIT License](https://opensource.org/licenses/MIT) (Laravel). Код задания распространяется на условиях репозитория автора.
