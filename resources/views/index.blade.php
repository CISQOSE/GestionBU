<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GestionBU</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-lg rounded-xl p-10 text-center max-w-md">

        <h1 class="text-3xl font-bold text-gray-800 mb-4">
            Bienvenue sur GestionBU
        </h1>

        <p class="text-gray-600 mb-8">
            Veuillez vous connecter ou vous inscrire pour accéder à la gestion de la bibliothèque universitaire.
        </p>

        <div class="flex justify-center gap-4">

            <a href="/login"
               class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                Se connecter
            </a>

            <a href="/register"
               class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
                S'inscrire
            </a>

        </div>

    </div>

</body>
</html>