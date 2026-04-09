<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lavirix - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.min.js"></script>
    <style>
        body { font-family: 'Sora', sans-serif; }
        .bg-glow {
            background: radial-gradient(circle at 50% -20%, #1e3a8a 0%, #09090b 50%);
        }
        .glass-card {
            background: rgba(24, 24, 27, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(63, 63, 70, 0.4);
        }
    </style>
</head>
<body class="bg-zinc-950 text-zinc-200 bg-glow min-h-screen">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    <footer class="py-12 border-t border-zinc-800 text-center">
        <p class="text-zinc-500 text-sm italic">&copy; 2026 Lavirix Creative. Built for the future.</p>
    </footer>

</body>
</html>