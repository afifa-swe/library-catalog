.PHONY: up down build migrate widget worker logs sh smoke reset

up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose build

migrate:
	docker compose exec php php yii migrate --interactive=0

migrate-down:
	docker compose exec php php yii migrate/down 1 --interactive=0

widget:
	docker run --rm -v "$(PWD)/web/widgets/authors-picker:/app" -w /app node:20-alpine sh -c "npm install --no-audit --no-fund && npm run build"

worker:
	docker compose exec php php yii queue/listen --verbose=1

logs:
	docker compose logs -f

sh:
	docker compose exec php sh

smoke:
	./bin/smoke.sh

reset:
	docker compose down -v
	docker compose up -d --build
	sleep 10
	$(MAKE) migrate
	$(MAKE) widget
