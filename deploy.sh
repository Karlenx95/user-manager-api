#!/bin/bash

echo "Запуск развертывания приложения..."

# Создание .env файла если он не существует
if [ ! -f .env ]; then
    echo "Копирование .env.example в .env..."
    cp .env.example .env
fi

# Запуск Docker контейнеров
echo "Запуск Docker контейнеров..."
docker-compose up -d

# Ожидание запуска базы данных
echo "Ожидание запуска базы данных..."
sleep 10

# Установка зависимостей
echo "Установка зависимостей..."
docker-compose exec -T app composer install

# Генерация ключа приложения
echo "Генерация ключа приложения..."
docker-compose exec -T app php artisan key:generate

# Запуск миграций
echo "Запуск миграций..."
docker-compose exec -T app php artisan migrate --force

# Запуск сидеров
echo "Запуск сидеров..."
docker-compose exec -T app php artisan db:seed

# Очистка кэша
echo "Очистка кэша..."
docker-compose exec -T app php artisan config:cache
docker-compose exec -T app php artisan route:cache

echo "Развертывание завершено!"
echo "Приложение доступно по адресу: http://localhost:8080"
echo "GraphQL playground: http://localhost:8080/graphql-playground"
echo "MailHog: http://localhost:8025"

