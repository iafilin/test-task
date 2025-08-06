# Laravel CRUD API

Современное REST API приложение, построенное на Laravel 12 с использованием SOLID принципов, Docker контейнеризации и Swagger документации.

## 🚀 Возможности

- **Аутентификация и авторизация** с Laravel Sanctum
- **CRUD операции** для пользователей, постов и комментариев
- **SOLID архитектура** с репозиториями и сервисами
- **Swagger документация** для API
- **Docker контейнеризация** с Nginx, MySQL и Redis
- **Логирование активности** пользователей
- **Тестирование** с PHPUnit
- **Очереди** с Redis

## 🏗️ Архитектура

Проект следует принципам SOLID архитектуры:

- **Models**: User, Post, Comment
- **Controllers**: AuthController, UserController, PostController, CommentController
- **Services**: Бизнес-логика вынесена в сервисные классы
- **Repositories**: Абстракция доступа к данным
- **Contracts**: Интерфейсы для зависимостей

## 📋 Требования

- Docker и Docker Compose
- PHP 8.2+
- MySQL 8.0
- Redis

## 🛠️ Установка и запуск

### 1. Клонирование репозитория
   ```bash
   git clone <repository-url>
   cd test-task
   ```

### 2. Настройка окружения
```bash
cp .env.example .env
```

### 3. Запуск с Docker
```bash
# Сборка контейнеров
make build

# Запуск контейнеров
make up

# Выполнение миграций
make migrate

# Заполнение базы данных тестовыми данными
make seed
```

### 4. Генерация документации
```bash
make docs
```

## 🐳 Docker команды

| Команда | Описание |
|---------|----------|
| `make build` | Сборка Docker контейнеров |
| `make up` | Запуск контейнеров |
| `make down` | Остановка контейнеров |
| `make restart` | Перезапуск контейнеров |
| `make logs` | Просмотр логов |
| `make shell` | Открытие shell в контейнере приложения |

## 🗄️ База данных

| Команда | Описание |
|---------|----------|
| `make migrate` | Выполнение миграций |
| `make fresh` | Свежие миграции с сидами |
| `make seed` | Заполнение тестовыми данными |

## 🧪 Тестирование

```bash
# Запуск тестов
make test

# Очистка кэша
make clear
```

## 📚 API Документация

После запуска приложения документация Swagger доступна по адресу:
```
http://localhost:8001/api/documentation
```

## 🔐 Аутентификация

API использует Laravel Sanctum для аутентификации. Для доступа к защищенным маршрутам необходимо:

1. Зарегистрироваться: `POST /api/auth/register`
2. Войти: `POST /api/auth/login`
3. Использовать полученный токен в заголовке: `Authorization: Bearer {token}`

## 📡 API Endpoints

### Аутентификация
- `POST /api/auth/register` - Регистрация пользователя
- `POST /api/auth/login` - Вход в систему
- `POST /api/auth/logout` - Выход из системы
- `GET /api/auth/me` - Информация о текущем пользователе

### Пользователи (требует аутентификации)
- `GET /api/users` - Список пользователей
- `POST /api/users` - Создание пользователя
- `GET /api/users/{id}` - Получение пользователя
- `PUT /api/users/{id}` - Обновление пользователя
- `DELETE /api/users/{id}` - Удаление пользователя
- `GET /api/users/{id}/posts` - Посты пользователя
- `GET /api/users/{id}/comments` - Комментарии пользователя

### Посты (требует аутентификации)
- `GET /api/posts` - Список постов
- `POST /api/posts` - Создание поста
- `GET /api/posts/{id}` - Получение поста
- `PUT /api/posts/{id}` - Обновление поста
- `DELETE /api/posts/{id}` - Удаление поста
- `GET /api/posts/{id}/comments` - Комментарии поста

### Комментарии (требует аутентификации)
- `GET /api/comments` - Список комментариев
- `POST /api/comments` - Создание комментария
- `GET /api/comments/{id}` - Получение комментария
- `PUT /api/comments/{id}` - Обновление комментария
- `DELETE /api/comments/{id}` - Удаление комментария

### Активность (требует аутентификации)
- `GET /api/activities` - Список всех активностей
- `GET /api/activities/{id}` - Детали конкретной активности
- `GET /api/activities/user/{userId}` - Активность пользователя

## 🏗️ Структура проекта

```
├── app/
│   ├── Contracts/          # Интерфейсы
│   ├── Http/
│   │   └── Controllers/    # Контроллеры
│   ├── Models/             # Модели Eloquent
│   ├── Repositories/       # Репозитории
│   └── Services/           # Сервисы
├── config/                 # Конфигурация
├── database/
│   ├── migrations/         # Миграции
│   └── seeders/           # Сиды
├── docker/                 # Docker конфигурация
├── routes/
│   └── api.php            # API маршруты
├── tests/                  # Тесты
├── docker-compose.yml      # Docker Compose
├── Dockerfile             # Docker образ
└── Makefile               # Команды для разработки
```

## 🔧 Конфигурация

### Переменные окружения
Основные переменные в `.env`:
- `DB_HOST=db` - Хост базы данных
- `DB_DATABASE=laravel` - Имя базы данных
- `REDIS_HOST=redis` - Хост Redis
- `CACHE_DRIVER=redis` - Драйвер кэша
- `QUEUE_CONNECTION=redis` - Драйвер очередей

### Порты
- **Приложение**: `http://localhost:8001`
- **MySQL**: `localhost:3307`
- **Redis**: `localhost:6380`

## 🚀 Разработка

### Добавление новых функций
1. Создайте миграцию: `php artisan make:migration create_table_name`
2. Создайте модель: `php artisan make:model ModelName`
3. Создайте контроллер: `php artisan make:controller ControllerName`
4. Добавьте маршруты в `routes/api.php`
5. Напишите тесты в `tests/`

### Стиль кода
Проект использует Laravel Pint для автоматического форматирования кода:
```bash
docker-compose exec app php artisan pint
```

## 📝 Логирование

Приложение использует **Spatie Activity Log** для автоматического логирования всех CRUD операций:

### 🔍 Что логируется:
- **Создание** пользователей, постов и комментариев
- **Обновление** данных пользователей, постов и комментариев  
- **Удаление** записей
- **Изменения** в полях моделей

### 📊 API для просмотра логов:
- `GET /api/activities` - Все логи активности
- `GET /api/activities/{id}` - Детали конкретной активности
- `GET /api/activities/user/{userId}` - Активность конкретного пользователя

### 🔧 Фильтрация логов:
- `?log_name=user` - Логи пользователей
- `?log_name=post` - Логи постов
- `?log_name=comment` - Логи комментариев
- `?event=created` - Только создание
- `?event=updated` - Только обновления
- `?event=deleted` - Только удаления

### 📋 Настройки логирования:
- Логируются только измененные поля (`logOnlyDirty()`)
- Пустые логи не сохраняются (`dontSubmitEmptyLogs()`)
- Каждая модель имеет свой `log_name` для группировки

## 🔍 Мониторинг

- **Логи приложения**: `docker-compose logs app`
- **Логи базы данных**: `docker-compose logs db`
- **Логи Redis**: `docker-compose logs redis`
