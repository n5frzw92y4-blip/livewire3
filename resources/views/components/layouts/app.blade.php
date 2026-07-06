<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Application</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-900 text-gray-100 min-h-screen flex flex-col font-['Inter']" x-data x-on:click="$dispatch('search:clear-results')" >

<nav class="bg-gray-800 border-b border-gray-700 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl flex items-center justify-between mx-auto p-4 sm:px-6 lg:px-8">

        <div class="flex items-center gap-8">
            <ul class="font-medium flex flex-row space-x-8 mt-0 border-0">
                <li>
                    <a href="/" class="block py-2 text-blue-500 hover:text-blue-400 transition-colors">Home</a>
                </li>
                <li>
                    <a href="/admin/articles/create" class="block py-2 text-blue-500 hover:text-blue-400 transition-colors">Admin</a>
                </li>
            </ul>
        </div>

        <div class="w-f1/2">
            <livewire:search placeholder="Type something to search" />
        </div>

    </div>
</nav>

<main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{ $slot }}
</main>

<script data-navigate-once>
    console.log('cleared results');
</script>

</body>
</html>
