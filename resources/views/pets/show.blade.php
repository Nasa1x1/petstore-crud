@extends('layouts.app')

@section('title', 'Zwierzak #' . ($pet['id'] ?? '?'))

@section('content')
    <h1 class="text-2xl font-bold">{{ $pet['name'] ?? '(bez nazwy)' }}</h1>
    <p class="text-gray-500 mb-4">ID: {{ $pet['id'] ?? '-' }}</p>

    <dl class="grid grid-cols-[140px_1fr] gap-y-2 gap-x-4 mb-6">
        <dt class="font-medium">Status</dt>
        <dd>{{ $pet['status'] ?? '-' }}</dd>

        <dt class="font-medium">Kategoria</dt>
        <dd>{{ data_get($pet, 'category.name', '-') }}</dd>

        <dt class="font-medium">Zdjęcia</dt>
        <dd>
            @if (! empty($pet['photoUrls']))
                <ul class="list-disc ml-5">
                    @foreach ($pet['photoUrls'] as $url)
                        <li><a href="{{ $url }}" target="_blank" rel="noopener" class="text-blue-600 hover:underline">{{ $url }}</a></li>
                    @endforeach
                </ul>
            @else
                <span class="text-gray-500">brak</span>
            @endif
        </dd>

        <dt class="font-medium">Tagi</dt>
        <dd>
            @if (! empty($pet['tags']))
                <div class="flex flex-wrap gap-1">
                    @foreach ($pet['tags'] as $tag)
                        <span class="bg-indigo-50 text-indigo-800 px-2 py-0.5 rounded-full text-sm">{{ $tag['name'] ?? '?' }}</span>
                    @endforeach
                </div>
            @else
                <span class="text-gray-500">brak</span>
            @endif
        </dd>
    </dl>

    <div class="flex gap-2">
        <a href="{{ route('pets.edit', ['pet' => $pet['id']]) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Edytuj</a>

        <form method="post" action="{{ route('pets.destroy', ['pet' => $pet['id']]) }}"
              onsubmit="return confirm('Usunąć zwierzaka #{{ $pet['id'] }}?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Usuń</button>
        </form>

        <a href="{{ route('pets.index') }}" class="bg-white border px-4 py-2 rounded hover:bg-gray-100">Wróć</a>
    </div>
@endsection
