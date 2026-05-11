# Petstore (Laravel)

Aplikacja CRUD na zasobie `pet` z [petstore.swagger.io](https://petstore.swagger.io/).

## Uruchomienie

```
docker compose up
```

Otwórz http://localhost:8000/pets

## Testy

```
docker compose run --rm app php artisan test
```

## Bez Dockera

Wymaga PHP 8.3+ i Composera (lista wymaganych rozszerzeń w `composer.json`).

```
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

## Notatki

Klient HTTP wydzielony do `App\Services\Petstore\PetstoreClient` (osobny wyjątek + retry na transient errors). Walidacja w `PetRequest`. UI na Tailwind CDN, bez build pipeline.
