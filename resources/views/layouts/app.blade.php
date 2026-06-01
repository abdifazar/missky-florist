<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Missky Florist</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- ALPINE -->
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-100">

    <!-- NAVBAR -->
    @include('layouts.navigation')

    <!-- NOTIF -->
    @if(session('success'))
<div 
    x-data="{ show: true }" 
    x-init="setTimeout(() => show = false, 3000)"
    x-show="show"
    x-transition
    class="fixed top-5 right-5 z-50">

    <div class="bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg">
        {{ session('success') }}
    </div>
</div>
@endif

    <!-- CONTENT -->
    <main class="p-6">
        {{ $slot }}
    </main>

</body>
</html>