<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Missky Florist</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- SIDEBAR (punya kamu) -->
    @include('admin.sidebar')

    <div class="flex-1">

        <!-- NAVBAR ADMIN -->
        @include('admin.navbar')

        <!-- CONTENT -->
        <main class="p-6">
            {{ $slot }}
        </main>

    </div>

</div>

</body>
</html>