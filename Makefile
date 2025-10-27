.PHONY: help build up down restart logs shell composer artisan migrate seed fresh test clear export

# Цвета для вывода
GREEN  := \033[0;32m
YELLOW := \033[0;33m
NC     := \033[0m # No Color

# Переменные
# Определяем какая команда docker compose доступна
DOCKER_COMPOSE := $(shell command -v docker-compose 2> /dev/null)
ifndef DOCKER_COMPOSE
	DOCKER_COMPOSE := docker compose
endif

APP_CONTAINER = app
DB_CONTAINER = db

##@ Основные команды

help: ## Показать эту справку
	@echo "$(GREEN)Доступные команды:$(NC)"
	@awk 'BEGIN {FS = ":.*##"; printf "\n"} /^[a-zA-Z_-]+:.*?##/ { printf "  $(YELLOW)%-15s$(NC) %s\n", $$1, $$2 } /^##@/ { printf "\n$(GREEN)%s$(NC)\n", substr($$0, 5) } ' $(MAKEFILE_LIST)

##@ Docker управление

build: ## Собрать Docker образы
	@echo "$(GREEN)Сборка Docker образов...$(NC)"
	$(DOCKER_COMPOSE) build

build-no-cache: ## Собрать Docker образы без кэша
	@echo "$(GREEN)Сборка Docker образов без кэша...$(NC)"
	$(DOCKER_COMPOSE) build --no-cache

up: ## Запустить все контейнеры
	@echo "$(GREEN)Запуск контейнеров...$(NC)"
	$(DOCKER_COMPOSE) up -d
	@echo "$(GREEN)Контейнеры запущены!$(NC)"
	@echo "GraphQL Playground: http://localhost:8080/graphql-playground"
	@echo "MailHog: http://localhost:8025"

down: ## Остановить все контейнеры
	@echo "$(YELLOW)Остановка контейнеров...$(NC)"
	$(DOCKER_COMPOSE) down

restart: ## Перезапустить все контейнеры
	@echo "$(YELLOW)Перезапуск контейнеров...$(NC)"
	$(DOCKER_COMPOSE) restart

stop: ## Остановить контейнеры (без удаления)
	@echo "$(YELLOW)Остановка контейнеров...$(NC)"
	$(DOCKER_COMPOSE) stop

start: ## Запустить остановленные контейнеры
	@echo "$(GREEN)Запуск контейнеров...$(NC)"
	$(DOCKER_COMPOSE) start

ps: ## Показать статус контейнеров
	$(DOCKER_COMPOSE) ps

logs: ## Показать логи всех контейнеров
	$(DOCKER_COMPOSE) logs -f

logs-app: ## Показать логи приложения
	$(DOCKER_COMPOSE) logs -f $(APP_CONTAINER)

logs-db: ## Показать логи базы данных
	$(DOCKER_COMPOSE) logs -f $(DB_CONTAINER)

##@ Управление приложением

shell: ## Войти в контейнер приложения (bash)
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) bash

composer: ## Установить composer зависимости
	@echo "$(GREEN)Установка composer зависимостей...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) composer install

composer-update: ## Обновить composer зависимости
	@echo "$(YELLOW)Обновление composer зависимостей...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) composer update

artisan: ## Выполнить artisan команду (использование: make artisan cmd="migrate")
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan $(cmd)

tinker: ## Запустить tinker
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan tinker

##@ База данных

migrate: ## Запустить миграции
	@echo "$(GREEN)Запуск миграций...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan migrate

migrate-rollback: ## Откатить последнюю миграцию
	@echo "$(YELLOW)Откат миграции...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan migrate:rollback

migrate-fresh: ## Пересоздать базу данных
	@echo "$(YELLOW)Пересоздание базы данных...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan migrate:fresh

seed: ## Запустить сидеры
	@echo "$(GREEN)Запуск сидеров...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan db:seed

fresh: ## Пересоздать БД с сидерами
	@echo "$(YELLOW)Пересоздание базы данных с сидерами...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan migrate:fresh --seed

##@ Кэш и очистка

clear: ## Очистить весь кэш
	@echo "$(GREEN)Очистка кэша...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan cache:clear
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan config:clear
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan route:clear
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan view:clear

cache: ## Кэширование конфигурации и роутов
	@echo "$(GREEN)Кэширование конфигурации...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan config:cache
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan route:cache

cache-clear: ## Очистить кэш приложения
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan cache:clear

config-clear: ## Очистить кэш конфигурации
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan config:clear

route-clear: ## Очистить кэш роутов
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan route:clear

view-clear: ## Очистить кэш views
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan view:clear

##@ Тестирование

test: ## Запустить тесты
	@echo "$(GREEN)Запуск тестов...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan test

test-coverage: ## Запустить тесты с покрытием
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan test --coverage

##@ GraphQL

graphql: ## Открыть GraphQL Playground
	@echo "$(GREEN)GraphQL Playground: http://localhost:8080/graphql-playground$(NC)"
	@xdg-open http://localhost:8080/graphql-playground 2>/dev/null || open http://localhost:8080/graphql-playground 2>/dev/null || echo "Откройте вручную: http://localhost:8080/graphql-playground"

##@ Экспорт

export: ## Экспорт пользователей в Excel (использование: make export email="admin@example.com")
	@if [ -z "$(email)" ]; then \
		echo "$(YELLOW)Использование: make export email=\"admin@example.com\"$(NC)"; \
	else \
		echo "$(GREEN)Экспорт пользователей на $(email)...$(NC)"; \
		$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan users:export $(email); \
		echo "$(GREEN)Проверьте MailHog: http://localhost:8025$(NC)"; \
	fi

mailhog: ## Открыть MailHog
	@echo "$(GREEN)MailHog: http://localhost:8025$(NC)"
	@xdg-open http://localhost:8025 2>/dev/null || open http://localhost:8025 2>/dev/null || echo "Откройте вручную: http://localhost:8025"

##@ Развертывание

install: ## Полная установка проекта (первый запуск)
	@echo "$(GREEN)Начало установки проекта...$(NC)"
	@if [ ! -f .env ]; then \
		echo "$(YELLOW)Создание .env файла...$(NC)"; \
		cp .env.example .env 2>/dev/null || echo "Файл .env.example не найден"; \
	fi
	@echo "$(GREEN)Сборка и запуск контейнеров...$(NC)"
	$(DOCKER_COMPOSE) up -d --build
	@echo "$(YELLOW)Ожидание запуска базы данных...$(NC)"
	@sleep 10
	@echo "$(GREEN)Установка зависимостей...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) composer install
	@echo "$(GREEN)Генерация ключа приложения...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan key:generate
	@echo "$(GREEN)Запуск миграций...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan migrate --force
	@echo "$(GREEN)Запуск сидеров...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan db:seed
	@echo "$(GREEN)Кэширование конфигурации...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) php artisan config:cache
	@echo ""
	@echo "$(GREEN)✅ Установка завершена!$(NC)"
	@echo "$(GREEN)GraphQL Playground: http://localhost:8080/graphql-playground$(NC)"
	@echo "$(GREEN)MailHog: http://localhost:8025$(NC)"

reinstall: ## Полная переустановка (удалит все данные!)
	@echo "$(YELLOW)⚠️  Это удалит все данные! Продолжить? [y/N]$(NC)" && read ans && [ $${ans:-N} = y ]
	@echo "$(YELLOW)Удаление контейнеров и volumes...$(NC)"
	$(DOCKER_COMPOSE) down -v
	@make install

##@ Права доступа

permissions: ## Исправить права доступа
	@echo "$(GREEN)Исправление прав доступа...$(NC)"
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) chown -R www-data:www-data /var/www/storage
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) chmod -R 775 /var/www/storage
	$(DOCKER_COMPOSE) exec $(APP_CONTAINER) chmod -R 775 /var/www/bootstrap/cache

##@ Информация

check: ## Проверить окружение
	@echo "$(GREEN)Проверка окружения...$(NC)"
	@echo ""
	@echo "$(YELLOW)Docker:$(NC)"
	@docker --version 2>/dev/null || echo "❌ Docker не установлен"
	@echo ""
	@echo "$(YELLOW)Docker Compose:$(NC)"
	@docker compose version 2>/dev/null || docker-compose --version 2>/dev/null || echo "❌ Docker Compose не установлен"
	@echo ""
	@echo "$(YELLOW)Make:$(NC)"
	@make --version | head -n 1
	@echo ""
	@echo "$(YELLOW)Используется команда:$(NC) $(DOCKER_COMPOSE)"
	@echo ""

info: ## Показать информацию о проекте
	@echo "$(GREEN)═══════════════════════════════════════════════$(NC)"
	@echo "$(GREEN)  User Manager API - Информация о проекте$(NC)"
	@echo "$(GREEN)═══════════════════════════════════════════════$(NC)"
	@echo ""
	@echo "$(YELLOW)📦 Сервисы:$(NC)"
	@echo "  • GraphQL API:       http://localhost:8080"
	@echo "  • GraphQL Playground: http://localhost:8080/graphql-playground"
	@echo "  • MailHog:           http://localhost:8025"
	@echo "  • MySQL:             localhost:3306"
	@echo ""
	@echo "$(YELLOW)🗄️  База данных:$(NC)"
	@echo "  • Database:          user_manager"
	@echo "  • Username:          laravel"
	@echo "  • Password:          secret"
	@echo "  • Root Password:     secret"
	@echo ""
	@echo "$(YELLOW)📊 Статус контейнеров:$(NC)"
	@$(DOCKER_COMPOSE) ps
	@echo ""
	@echo "$(YELLOW)💡 Полезные команды:$(NC)"
	@echo "  • make help          - Список всех команд"
	@echo "  • make install       - Первая установка"
	@echo "  • make up            - Запустить проект"
	@echo "  • make down          - Остановить проект"
	@echo "  • make fresh         - Пересоздать БД"
	@echo "  • make export email=\"test@example.com\" - Экспорт"
	@echo ""

status: ## Показать статус контейнеров
	@echo "$(GREEN)Статус контейнеров:$(NC)"
	@$(DOCKER_COMPOSE) ps

##@ Очистка

clean: ## Удалить временные файлы
	@echo "$(YELLOW)Очистка временных файлов...$(NC)"
	@rm -rf storage/logs/*.log
	@rm -rf storage/framework/cache/*
	@rm -rf storage/framework/sessions/*
	@rm -rf storage/framework/views/*
	@echo "$(GREEN)Очистка завершена!$(NC)"

clean-all: ## Удалить все (контейнеры, volumes, временные файлы)
	@echo "$(YELLOW)⚠️  Это удалит все данные! Продолжить? [y/N]$(NC)" && read ans && [ $${ans:-N} = y ]
	@echo "$(YELLOW)Удаление всего...$(NC)"
	$(DOCKER_COMPOSE) down -v --remove-orphans
	@make clean
	@echo "$(GREEN)Очистка завершена!$(NC)"

##@ По умолчанию

.DEFAULT_GOAL := help

