# User Manager API

## О проекте

Back-end приложение на Laravel с GraphQL API для управления пользователями. Включает CRUD операции, авторизацию с логированием входов и экспорт данных в Excel.

**Архитектура:** Repositories → Services → Actions → GraphQL Resolvers

**Технологии:** Laravel 12, GraphQL (Lighthouse), MySQL, Docker, Nginx, MailHog

## Быстрый старт

### 1. Клонирование и настройка

```bash
git clone <repository-url>
cd user-manager-api
cp .env.example .env
```

### 2. Запуск проекта

**Через Makefile (рекомендуется):**
```bash
make install
```

**Вручную:**
```bash
docker compose up -d
docker compose exec app composer update
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

### 3. Готово!

- GraphQL API: http://localhost:8080/graphql
- GraphQL Playground: http://localhost:8080/graphql-playground
- MailHog: http://localhost:8025

## Примеры использования

**Список пользователей:**
```graphql
query {
  users(first: 10) {
    data { id name email last_login_at }
  }
}
```

**Создание пользователя:**
```graphql
mutation {
  upsertUser(name: "Test", email: "test@test.com", password: "password123") {
    id name email
  }
}
```

**Авторизация:**
```graphql
mutation {
  login(email: "admin@example.com", password: "password") {
    success user { id name } token
  }
}
```

**Экспорт в Excel:**
```bash
make export email="admin@example.com"
```

## Полезные команды

```bash
make help           # Все доступные команды
make up             # Запустить контейнеры
make down           # Остановить контейнеры
make fresh          # Пересоздать БД
make shell          # Войти в контейнер
make logs           # Просмотр логов
make clear          # Очистить кэш
```

## Тестовые данные

После установки доступны:
- **admin@example.com** / password
- **superadmin@example.com** / password
- 30 случайных пользователей
