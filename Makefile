.PHONY: up down logs ps shell install

up:
	docker compose up -d

down:
	docker compose down

logs:
	docker compose logs -f

ps:
	docker compose ps

shell:
	docker compose exec php bash

install:
	docker compose exec php composer install --no-interaction
	docker compose exec php chmod -R 777 app/cache app/logs
