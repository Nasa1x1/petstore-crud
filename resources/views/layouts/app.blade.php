<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Petstore') – {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white border-b">
        <div class="max-w-5xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('pets.index') }}" class="font-bold">Petstore</a>
            <div class="flex gap-4">
                <a href="{{ route('pets.index') }}" class="text-blue-600 hover:underline">Lista</a>
                <a href="{{ route('pets.create') }}" class="text-blue-600 hover:underline">Dodaj</a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-6">
        @if (session('status'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('petstore'))
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2 rounded mb-4">
                {{ $errors->first('petstore') }}
            </div>
        @endif

        @if ($errors->any() && ! ($errors->count() === 1 && $errors->has('petstore')))
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2 rounded mb-4">
                <strong>Popraw poniższe pola:</strong>
                <ul class="list-disc ml-6 mt-1">
                    @foreach ($errors->all() as $message)
                        @if ($message !== $errors->first('petstore'))
                            <li>{{ $message }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
