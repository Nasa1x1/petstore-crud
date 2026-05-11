<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PetControllerTest extends TestCase
{
    private string $baseUrl;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.petstore', [
            'base_url' => 'https://petstore.test/v2',
            'timeout' => 5,
            'api_key' => 'test-key',
        ]);

        $this->baseUrl = 'https://petstore.test/v2';
    }

    public function test_index_renders_list_of_pets_returned_by_api(): void
    {
        Http::fake([
            "{$this->baseUrl}/pet/findByStatus*" => Http::response([
                ['id' => 1, 'name' => 'Reksio', 'status' => 'available'],
                ['id' => 2, 'name' => 'Burek',  'status' => 'available'],
            ], 200),
        ]);

        $response = $this->get('/pets');

        $response->assertOk();
        $response->assertSee('Reksio');
        $response->assertSee('Burek');
    }

    public function test_index_defaults_to_available_status_when_invalid_status_passed(): void
    {
        Http::fake([
            "{$this->baseUrl}/pet/findByStatus*" => Http::response([], 200),
        ]);

        $response = $this->get('/pets?status=garbage');

        $response->assertOk();

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'status=available');
        });
    }

    public function test_index_shows_friendly_error_when_api_is_unreachable(): void
    {
        Http::fake(function () {
            throw new ConnectionException('Connection timed out');
        });

        $response = $this->get('/pets');

        $response->assertOk();
        $response->assertSee('Nie udało się połączyć z Petstore API', false);
    }

    public function test_show_redirects_with_error_on_404(): void
    {
        Http::fake([
            "{$this->baseUrl}/pet/9999" => Http::response(
                ['code' => 1, 'type' => 'error', 'message' => 'Pet not found'],
                404
            ),
        ]);

        $response = $this->get('/pets/9999');

        $response->assertRedirect(route('pets.index'));
        $response->assertSessionHasErrors('petstore');
        $this->assertStringContainsString(
            'Nie znaleziono zwierzaka',
            session('errors')->first('petstore')
        );
    }

    public function test_store_validates_required_fields(): void
    {
        Http::fake();

        $response = $this->post('/pets', []);

        $response->assertSessionHasErrors(['name', 'status']);
        Http::assertNothingSent();
    }

    public function test_store_sends_correct_payload_and_redirects_on_success(): void
    {
        Http::fake([
            "{$this->baseUrl}/pet" => Http::response([
                'id' => 42,
                'name' => 'Azor',
                'status' => 'available',
            ], 200),
        ]);

        $response = $this->post('/pets', [
            'name' => 'Azor',
            'status' => 'available',
            'category_name' => 'Pies',
            'photo_urls' => "https://example.com/a.jpg\nhttps://example.com/b.jpg",
            'tags' => "rasowy, szczepiony",
        ]);

        $response->assertRedirect(route('pets.show', ['pet' => 42]));
        $response->assertSessionHas('status', 'Zwierzak został dodany.');

        Http::assertSent(function ($request) {
            $body = $request->data();

            return $request->method() === 'POST'
                && $body['name'] === 'Azor'
                && $body['status'] === 'available'
                && $body['category'] === ['name' => 'Pies']
                && $body['photoUrls'] === [
                    'https://example.com/a.jpg',
                    'https://example.com/b.jpg',
                ]
                && $body['tags'] === [
                    ['name' => 'rasowy'],
                    ['name' => 'szczepiony'],
                ];
        });
    }

    public function test_store_shows_api_error_message_on_400(): void
    {
        Http::fake([
            "{$this->baseUrl}/pet" => Http::response(
                ['code' => 400, 'type' => 'error', 'message' => 'Invalid input'],
                400
            ),
        ]);

        $response = $this->post('/pets', [
            'name' => 'Azor',
            'status' => 'available',
        ]);

        $response->assertSessionHasErrors('petstore');
        $this->assertStringContainsString(
            'Nieprawidłowe dane',
            session('errors')->first('petstore')
        );
    }

    public function test_destroy_calls_api_and_redirects_with_success(): void
    {
        Http::fake([
            "{$this->baseUrl}/pet/7" => Http::response('', 200),
        ]);

        $response = $this->delete('/pets/7');

        $response->assertRedirect(route('pets.index'));
        $response->assertSessionHas('status', 'Zwierzak #7 został usunięty.');

        Http::assertSent(fn ($request) => $request->method() === 'DELETE'
            && str_ends_with($request->url(), '/pet/7'));
    }
}
