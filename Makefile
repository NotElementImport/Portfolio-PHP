APP = docker compose exec app

# ─── Init ─────────────────────────────────────────────────
init:
	@echo ">> Copying .env..."
	@test -f .env || cp .env.example .env
	@echo ">> Building images..."
	docker compose build
	@echo ">> Starting containers..."
	docker compose up -d
	@echo ">> Waiting for MySQL to be ready..."
	@until docker compose exec mysql mysqladmin ping -u root -p$${DB_ROOT_PASSWORD:-root} --silent 2>/dev/null; do \
		echo "   MySQL not ready, retrying..."; sleep 2; \
	done
	@echo ">> Running migrations..."
	$(APP) php cli.php migrate
	@echo ""
	@echo "✓ API:     http://localhost:8080"
	@echo "✓ Swagger: http://localhost:8082"

# ─── Docker ───────────────────────────────────────────────
build:
	docker compose build

up:
	docker compose up -d

down:
	docker compose down

restart:
	docker compose restart

logs:
	docker compose logs -f

ps:
	docker compose ps

# ─── Shell ────────────────────────────────────────────────
shell:
	$(APP) bash

shell-mysql:
	docker compose exec mysql mysql -u${DB_USERNAME:-user} -p${DB_PASSWORD:-secret} ${DB_DATABASE:-slim_demo}

shell-redis:
	docker compose exec redis redis-cli

# ─── App ──────────────────────────────────────────────────
migrate:
	$(APP) php cli.php migrate

rollback:
	$(APP) php cli.php migrate:rollback

migration:
	$(APP) php cli.php make:migration $(name)

composer-install:
	$(APP) composer install

composer-update:
	$(APP) composer update

.PHONY: build up down restart logs ps shell shell-mysql shell-redis migrate rollback migration composer-install composer-update
