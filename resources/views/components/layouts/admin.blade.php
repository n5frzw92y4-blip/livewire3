<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">
<nav class="mb-8 flex gap-4">
    <a href="/" class="text-gray-600 hover:text-black">Main Site</a>
    <a href="/admin/articles/create" class="font-bold text-indigo-600">Create Article</a>
</nav>

<main class="bg-white p-6 rounded shadow max-w-2xl mx-auto">
    {{ $slot }}
</main>
</body>
</html>
