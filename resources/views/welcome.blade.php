<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Dépendances</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background-image: url({{ asset('images/background.png') }});
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Roboto', sans-serif;
            color: #333;
        }
    </style>
</head>

<body class="bg-slate-100 p-10 loaded"> <!-- Tailwind -->

    <div class="flex min-h-screen items-center justify-center bg-slate-100 px-4 py-10">
        <div class="w-full max-w-2xl rounded-3xl bg-white p-8 shadow-lg ring-1 ring-slate-200">
            <div class="space-y-6 text-center">
                <h1 class="text-4xl font-semibold text-slate-900">Bienvenue dans votre gestion de cabinet dentaire</h1>
                <p class="mx-auto max-w-xl text-base leading-7 text-slate-600">Un espace simple et sécurisé pour gérer
                    vos patients, rendez-vous, actes dentaires et facturation depuis une interface claire.</p>
                <a href="{{ route('login') }}"
                    class="inline-flex items-center justify-center rounded-full bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700">Se
                    connecter</a>
            </div>
        </div>
</body>

</html>
