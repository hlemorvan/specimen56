.PHONY: up down logs ps shell install fixtures index-offers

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

fixtures:
	docker compose exec php php app/console doctrine:schema:drop --force --env=prod --no-debug
	docker compose exec php php app/console doctrine:schema:create --env=prod --no-debug
	docker compose exec php php app/console doctrine:fixtures:load --no-interaction --env=prod --no-debug
	docker compose exec php chmod -R 777 app/cache app/logs

index-offers:
	docker compose exec php php app/console app:index-offers --env=prod --no-debug
