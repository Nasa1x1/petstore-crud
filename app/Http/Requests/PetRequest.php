<?php

namespace App\Http\Requests;

use App\Services\Petstore\PetstoreClient;
use Illuminate\Foundation\Http\FormRequest;

class PetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => ['nullable', 'integer', 'min:1'],
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:' . implode(',', PetstoreClient::STATUSES)],
            'category_name' => ['nullable', 'string', 'max:255'],
            'photo_urls' => ['nullable', 'string'],
            'tags' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Pole "name" jest wymagane.',
            'status.in' => 'Status musi być jednym z: available, pending, sold.',
            'id.integer' => 'ID musi być liczbą całkowitą.',
        ];
    }

    public function toPetPayload(): array
    {
        $payload = [
            'name' => trim((string) $this->input('name')),
            'status' => (string) $this->input('status'),
            'photoUrls' => $this->splitLines($this->input('photo_urls')),
            'tags' => $this->mapTags($this->input('tags')),
        ];

        if ($this->filled('id')) {
            $payload['id'] = (int) $this->input('id');
        }

        if ($this->filled('category_name')) {
            $payload['category'] = ['name' => trim((string) $this->input('category_name'))];
        }

        return $payload;
    }

    private function splitLines(?string $value): array
    {
        if ($value === null || trim($value) === '') {
            return [];
        }

        return collect(preg_split('/[\r\n,]+/', $value) ?: [])
            ->map(fn ($line) => trim((string) $line))
            ->filter()
            ->values()
            ->all();
    }

    private function mapTags(?string $value): array
    {
        return collect($this->splitLines($value))
            ->map(fn (string $name) => ['name' => $name])
            ->all();
    }
}
