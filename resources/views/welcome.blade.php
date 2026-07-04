<!DOCTYPE html>
<html lang="id" data-theme="night">
<head>
    <!-- Script untuk Animasi Confetti -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SplitZ - Kalkulator Patungan Nongkrong</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-base-300 font-sans antialiased text-base-content p-4 md:p-8">
    
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-extrabold text-primary tracking-wider">💸 SplitZ</h1>
            <p class="text-sm text-gray-400 mt-2">Hitung patungan nongkrong anti-ribet, anti-drama!</p>
        </div>

        <livewire:split-bill />
    </div>

    @livewireScripts
</body>
</html>