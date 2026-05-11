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
Na Windowsie dodatkowo potrzebny cacert.pem (z https://curl.se/ca/cacert.pem) wskazany w php.ini przez curl.cainfo i openssl.cafile, inaczej HTTPS do Petstore'a wywala się na cURL error 60.

## Notatki

Klient HTTP wydzielony do `App\Services\Petstore\PetstoreClient` (osobny wyjątek + retry na transient errors). Walidacja w `PetRequest`. UI na Tailwind CDN, bez build pipeline.
