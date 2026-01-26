.PHONY: build up install test shell lint

build:
	docker compose build

up:
	docker compose up -d

install:
	docker compose run --rm php composer install

test:
	docker compose run --rm php ./vendor/bin/phpunit

coverage:
	docker compose exec -e XDEBUG_MODE=coverage php ./vendor/bin/phpunit --coverage-text

shell:
	docker compose run --rm php sh

lint:
	docker compose run --rm php composer validate
