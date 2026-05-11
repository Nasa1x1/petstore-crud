@extends('layouts.app')

@php
    $isEdit = $mode === 'edit';
    $action = $isEdit ? route('pets.update', ['pet' => $pet['id']]) : route('pets.store');

    $defaults = [
        'id' => old('id', $pet['id'] ?? ''),
        'name' => old('name', $pet['name'] ?? ''),
        'status' => old('status', $pet['status'] ?? 'available'),
        'category_name' => old('category_name', data_get($pet, 'category.name', '')),
        'photo_urls' => old('photo_urls', isset($pet['photoUrls']) ? implode("\n", $pet['photoUrls']) : ''),
        'tags' => old('tags', isset($pet['tags']) ? implode("\n", array_map(fn ($t) => $t['name'] ?? '', $pet['tags'])) : ''),
    ];

    $inputClass = 'w-full border rounded px-2 py-1 bg-white';
@endphp

@section('title', $isEdit ? 'Edytuj zwierzaka' : 'Dodaj zwierzaka')

@section('content')
    <h1 class="text-2xl font-bold mb-4">{{ $isEdit ? 'Edytuj zwierzaka #' . $pet['id'] : 'Dodaj zwierzaka' }}</h1>

    <form method="post" action="{{ $action }}" class="max-w-md space-y-3">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        @unless ($isEdit)
            <div>
                <label class="block mb-1 text-sm font-medium">ID (opcjonalne, Petstore wygeneruje jeśli puste)</label>
                <input type="number" name="id" min="1" class="{{ $inputClass }}" value="{{ $defaults['id'] }}">
            </div>
        @endunless

        <div>
            <label class="block mb-1 text-sm font-medium">Nazwa *</label>
            <input type="text" name="name" class="{{ $inputClass }}" value="{{ $defaults['name'] }}" required>
        </div>

        <div>
            <label class="block mb-1 text-sm font-medium">Status *</label>
            <select name="status" class="{{ $inputClass }}" required>
                @foreach ($statuses as $value)
                    <option value="{{ $value }}" @selected($defaults['status'] === $value)>{{ ucfirst($value) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1 text-sm font-medium">Kategoria (nazwa)</label>
            <input type="text" name="category_name" class="{{ $inputClass }}" value="{{ $defaults['category_name'] }}">
        </div>

        <div>
            <label class="block mb-1 text-sm font-medium">Adresy zdjęć (jeden na linię)</label>
            <textarea name="photo_urls" class="{{ $inputClass }}" rows="3">{{ $defaults['photo_urls'] }}</textarea>
        </div>

        <div>
            <label class="block mb-1 text-sm font-medium">Tagi (jeden na linię)</label>
            <textarea name="tags" class="{{ $inputClass }}" rows="3">{{ $defaults['tags'] }}</textarea>
        </div>

        <div class="flex gap-2 pt-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">{{ $isEdit ? 'Zapisz zmiany' : 'Dodaj zwierzaka' }}</button>
            <a href="{{ route('pets.index') }}" class="bg-white border px-4 py-2 rounded hover:bg-gray-100">Anuluj</a>
        </div>
    </form>
@endsection
