{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel App')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-800 font-sans">
    <header class="bg-white shadow py-4 mb-8">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-xl font-bold">My Laravel App</h1>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-white shadow py-4 mt-12 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} My Laravel App. All rights reserved.
    </footer>
</body>
</html>