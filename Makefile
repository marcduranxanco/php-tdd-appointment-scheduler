.PHONY: build up install test shell lint

build:
	docker compose build

up:
	docker compose up -d

install:
	docker compose run --rm php composer install

test:
	docker compose run --rm php ./vendor/bin/phpunit

shell:
	docker compose run --rm php sh

lint:
	docker compose run --rm php composer validate
