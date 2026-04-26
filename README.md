# Library Catalog

Каталог книг с авторами (M:N), подписками гостей и SMS-уведомлениями. Написан на **Yii2 Basic** (PHP 8.2+) с использованием **MySQL 8**, **Redis** (кэш отчёта и сессии), **RabbitMQ + yii2-queue** (очередь SMS) и **Vue 3 / Vite** (виджет выбора авторов).

## Стек

| Слой | Технология |
| --- | --- |
| Backend | PHP 8.2, Yii2 (`yiisoft/yii2:~2.0.45`) |
| БД | MySQL 8 |
| Кэш / сессии | Redis 7 (`yiisoft/yii2-redis`) |
| Очередь | RabbitMQ 3.13 (`yiisoft/yii2-queue` + `enqueue/amqp-lib`) |
| HTTP-клиент | `yiisoft/yii2-httpclient` |
| Frontend | Bootstrap 5, Vue 3 island (Vite IIFE-сборка) |
| SMS | `smspilot.ru` (тестовый ключ `эмулятор`) |

## Быстрый старт

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec php composer install --no-interaction
docker compose exec php php yii migrate --interactive=0
docker run --rm -v "$PWD/web/widgets/authors-picker:/app" -w /app node:20-alpine sh -c "npm install && npm run build"
```

Открыть: **http://localhost:8080**

Креды администратора: `admin / admin` (создаются миграцией `m260426_100006_seed_admin`).

## Сервисы и порты

| Сервис | Порт хоста | Контейнер |
| --- | --- | --- |
| nginx | 8080 → 80 | веб |
| mysql | 3307 → 3306 | `library` / `library` / `library` |
| redis | 6380 → 6379 | без auth |
| rabbitmq UI | 15673 → 15672 | `guest` / `guest` |

## Структура

```
controllers/   — BookController, AuthorController, ReportController, SubscriptionController
models/        — Book, Author, Subscription, User + *Search
migrations/    — 6 миграций: user / author / book / book_author / subscription / seed_admin
components/    — SmsPilot (HTTP-клиент к smspilot.ru)
jobs/          — NotifySubscribersJob (отправка SMS подписчикам автора)
config/        — db.php / web.php / console.php / params.php (env-driven)
docker/        — Dockerfile для PHP, конфиг nginx
web/widgets/authors-picker/ — Vue 3 + Vite виджет multi-select авторов
```

## Страницы и доступ

| Маршрут | Гость | Авторизованный |
| --- | --- | --- |
| `/` лендинг | ✅ | ✅ |
| `/book` список | ✅ | ✅ |
| `/book/view?id=N` | ✅ | ✅ |
| `/book/create`, `/book/update`, `/book/delete` | ❌ | ✅ |
| `/author` список | ✅ | ✅ |
| `/author/view?id=N` (с формой подписки) | ✅ | ✅ |
| `/author/create`, `/author/update`, `/author/delete` | ❌ | ✅ |
| `/author/list?q=...` JSON для виджета | ❌ | ✅ |
| `/report?year=YYYY` Топ-10 авторов | ✅ | ✅ |
| `/subscription/create` (POST) | ✅ | ✅ |

## Архитектурные решения и обоснования

### Yii2 server-rendered + Vue 3 island

ТЗ требует «веб-интерфейс», а не SPA. Полный SPA + REST API за 8 часов означал бы поверхностную реализацию обоих. Поэтому: классический Yii2 (GridView, ActiveForm, DetailView, AccessControl) — а Vue 3 точечно для UX там, где это даёт реальную пользу: виджет выбора авторов в форме книги (поиск с дебаунсом, чипы, отправка через скрытый `<select multiple>` как fallback).

### Redis для отчёта

Запрос «топ-10 авторов за год» — это `JOIN + GROUP BY + COUNT + ORDER + LIMIT`, и **год меняется редко**. Идеальный кандидат на кэш с TTL (по умолчанию 600 секунд). Сессии тоже в Redis — это устраняет проблему «sticky sessions» при горизонтальном масштабировании web-фронта. См. `controllers/ReportController.php`.

### RabbitMQ для SMS

Если бы я отправлял SMS прямо из `BookController::actionCreate`, форма создания книги зависела бы от доступности smspilot.ru. На N подписчиков это N HTTP-запросов в HTTP-цикле — TTFB может уйти в секунды и форма повиснет, если smspilot ляжет. Решение — `Yii::$app->queue->push(new NotifySubscribersJob)`: книга сохраняется мгновенно, SMS уходят в фоне.

Воркер: `php yii queue/listen` в сервисе `queue-worker` контейнера.

### M:N через viaTable + транзакция

Книга имеет много авторов и наоборот → junction `book_author`. В `Book::syncAuthors()` используется `unlinkAll('authors', true)` + `link()` — это идиоматичный способ синхронизации связи в Yii2. Save книги + cover + sync обёрнуты в `db->beginTransaction()`: при провале связки откатывается всё, включая запись о книге, чтобы не было «полусохранённой» книги без авторов.

### Без RBAC DbManager

ТЗ выделяет всего две роли: гость (`?`) и авторизованный (`@`). DbManager (с `auth_item`, `auth_assignment` и т.п.) для двух ролей — оверкилл, поэтому используется простой `AccessControl` filter c правами по ролям Yii из коробки.

### Без отдельного `/register`

ТЗ не требует регистрации — нужен «авторизованный пользователь». Один админ создаётся миграцией. Достаточно для проверяющего; в проде подключим `register` action или хук на DbManager.

## Команды для повседневной работы

```bash
docker compose exec php php yii migrate                      # накатить новые миграции
docker compose exec php php yii migrate/down 1               # откатить последнюю
docker compose exec php php yii queue/listen --verbose=1     # ручной воркер очереди
docker compose exec php php yii queue/info                   # размер очереди
docker compose logs -f queue-worker                          # лог воркера
```

Перестроить виджет:
```bash
docker run --rm -v "$PWD/web/widgets/authors-picker:/app" -w /app node:20-alpine sh -c "npm install && npm run build"
```

## Не реализовано

- **Elasticsearch / поиск книг** — не входит в ТЗ; за 8 часов не оправдано.
- **Регистрация пользователей** — не требуется ТЗ.
- **Отписка от уведомлений** — явно исключена в ответах на вопросы (#10).
- **Тесты** — для тестового задания не требуется; Codeception оставлен в составе скелета.

## Что отдаётся в архив

`vendor/`, `runtime/`, `web/assets/`, `web/uploads/*` и `web/widgets/authors-picker/{node_modules,dist}` — в `.gitignore` и **не входят** в архив. Достаточно `composer install` + `docker compose up -d --build` + миграция + сборка виджета.
