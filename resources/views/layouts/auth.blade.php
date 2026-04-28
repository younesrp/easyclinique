<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Connexion') — EasyClinique</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-surface font-sans h-full flex items-center justify-center min-h-screen">

<div class="w-full max-w-md px-4">
    @yield('content')
</div>

@vite(['resources/js/app.js'])
</body>
</html>
