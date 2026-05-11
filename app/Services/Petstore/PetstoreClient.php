<?php

namespace App\Services\Petstore;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Log;
use Throwable;

class PetstoreClient
{
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_PENDING = 'pending';
    public const STATUS_SOLD = 'sold';

    public const STATUSES = [
        self::STATUS_AVAILABLE,
        self::STATUS_PENDING,
        self::STATUS_SOLD,
    ];

    public function __construct(
        private readonly HttpFactory $http,
        private readonly string $baseUrl,
        private readonly int $timeout,
        private readonly ?string $apiKey = null,
    ) {
    }

    public function findByStatus(string $status): array
    {
        $response = $this->call(
            'GET',
            '/pet/findByStatus',
            fn (PendingRequest $r) => $r->get($this->url('/pet/findByStatus'), ['status' => $status]),
        );

        $data = $response->json();

        return is_array($data) ? $data : [];
    }

    public function find(int $id): array
    {
        $response = $this->call(
            'GET',
            "/pet/{$id}",
            fn (PendingRequest $r) => $r->get($this->url("/pet/{$id}")),
        );

        return $response->json() ?? [];
    }

    public function create(array $payload): array
    {
        $response = $this->call(
            'POST',
            '/pet',
            fn (PendingRequest $r) => $r->post($this->url('/pet'), $payload),
        );

        return $response->json() ?? [];
    }

    public function update(array $payload): array
    {
        $response = $this->call(
            'PUT',
            '/pet',
            fn (PendingRequest $r) => $r->put($this->url('/pet'), $payload),
        );

        return $response->json() ?? [];
    }

    public function delete(int $id): void
    {
        $this->call(
            'DELETE',
            "/pet/{$id}",
            fn (PendingRequest $r) => $r->delete($this->url("/pet/{$id}")),
        );
    }

    private function call(string $method, string $path, \Closure $fn): Response
    {
        try {
            $response = $fn($this->request());
        } catch (ConnectionException $e) {
            Log::warning('Petstore API unreachable', [
                'method' => $method,
                'path' => $path,
                'error' => $e->getMessage(),
            ]);

            throw new PetstoreException(
                'Nie udało się połączyć z Petstore API. Spróbuj ponownie za chwilę.',
                previous: $e,
            );
        } catch (Throwable $e) {
            Log::error('Petstore API unexpected error', [
                'method' => $method,
                'path' => $path,
                'error' => $e->getMessage(),
            ]);

            throw new PetstoreException(
                'Nieoczekiwany błąd komunikacji z Petstore API.',
                previous: $e,
            );
        }

        if ($response->failed()) {
            $this->throwForResponse($method, $path, $response);
        }

        return $response;
    }

    private function url(string $path): string
    {
        return $this->baseUrl . $path;
    }

    private function request(): PendingRequest
    {
        $request = $this->http
            ->timeout($this->timeout)
            ->acceptJson()
            ->asJson()
            ->retry(2, 200, throw: false);

        if ($this->apiKey) {
            $request = $request->withHeaders(['api_key' => $this->apiKey]);
        }

        return $request;
    }

    private function throwForResponse(string $method, string $path, Response $response): void
    {
        $status = $response->status();
        $body = $response->json();

        $apiMessage = is_array($body) && isset($body['message']) && is_string($body['message'])
            ? $body['message']
            : null;

        $message = match (true) {
            $status === 404 => 'Nie znaleziono zwierzaka o podanym ID.',
            $status === 400 => 'Nieprawidłowe dane wysłane do API.',
            $status === 405 => 'Petstore API odrzuciło żądanie (walidacja).',
            $status >= 500 => 'Petstore API zwróciło błąd serwera. Spróbuj ponownie później.',
            default => 'Petstore API zwróciło błąd HTTP ' . $status . '.',
        };

        if ($apiMessage) {
            $message .= ' (' . $apiMessage . ')';
        }

        Log::warning('Petstore API returned error', [
            'method' => $method,
            'path' => $path,
            'status' => $status,
            'body' => $body,
        ]);

        throw new PetstoreException(
            $message,
            status: $status,
            context: is_array($body) ? $body : null,
            previous: new RequestException($response),
        );
    }
}
