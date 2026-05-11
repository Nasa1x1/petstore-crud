@extends('layouts.app')

@section('title', 'Lista zwierzaków')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Zwierzaki</h1>

    @if ($error)
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2 rounded mb-4">
            {{ $error }}
        </div>
    @endif

    <form method="get" action="{{ route('pets.index') }}" class="mb-6 max-w-xs">
        <label class="block mb-1 text-sm font-medium">Status</label>
        <select name="status" class="w-full border rounded px-2 py-1 bg-white" onchange="this.form.submit()">
            @foreach ($statuses as $value)
                <option value="{{ $value }}" @selected($value === $status)>{{ ucfirst($value) }}</option>
            @endforeach
        </select>
        <noscript><button type="submit" class="mt-2 bg-blue-600 text-white px-3 py-1 rounded">Filtruj</button></noscript>
    </form>

    @if (count($pets) === 0 && ! $error)
        <p class="text-gray-500">Brak zwierzaków o statusie <strong>{{ $status }}</strong>.</p>
    @endif

    @if (count($pets) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border rounded">
                <thead class="bg-gray-100 text-sm uppercase tracking-wide">
                    <tr>
                        <th class="text-left px-3 py-2">ID</th>
                        <th class="text-left px-3 py-2">Nazwa</th>
                        <th class="text-left px-3 py-2">Kategoria</th>
                        <th class="text-left px-3 py-2">Status</th>
                        <th class="text-left px-3 py-2">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach (array_slice($pets, 0, 50) as $pet)
                        <tr>
                            <td class="px-3 py-2">{{ $pet['id'] ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $pet['name'] ?? '(bez nazwy)' }}</td>
                            <td class="px-3 py-2">{{ data_get($pet, 'category.name', '-') }}</td>
                            <td class="px-3 py-2">{{ $pet['status'] ?? '-' }}</td>
                            <td class="px-3 py-2">
                                @if (! empty($pet['id']))
                                    <div class="flex gap-3 text-sm">
                                        <a href="{{ route('pets.show', ['pet' => $pet['id']]) }}" class="text-blue-600 hover:underline">Podgląd</a>
                                        <a href="{{ route('pets.edit', ['pet' => $pet['id']]) }}" class="text-blue-600 hover:underline">Edycja</a>
                                        <form method="post" action="{{ route('pets.destroy', ['pet' => $pet['id']]) }}"
                                              onsubmit="return confirm('Usunąć zwierzaka #{{ $pet['id'] }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Usuń</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if (count($pets) > 50)
            <p class="text-gray-500 mt-2 text-sm">Pokazano pierwsze 50 z {{ count($pets) }} wyników.</p>
        @endif
    @endif
@endsection
