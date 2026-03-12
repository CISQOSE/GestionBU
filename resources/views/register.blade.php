<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - GestionBU</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">

    <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">
        Inscription
    </h1>

    <form action="/register" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-gray-700 mb-1">Nom</label>
            <input
                type="text"
                name="name"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
            >
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Email</label>
            <input
                type="email"
                name="email"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
            >
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Mot de passe</label>
            <input
                type="password"
                name="password"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
            >
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Confirmer le mot de passe</label>
            <input
                type="password"
                name="password_confirmation"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
            >
        </div>

        <button
            type="submit"
            class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition"
        >
            S'inscrire
        </button>

    </form>

    <div class="text-center mt-6">
        <p class="text-gray-600">
            Vous avez déjà un compte ?
        </p>

        <a href="/login" class="text-blue-600 hover:underline font-medium">
            Se connecter
        </a>
    </div>

</div>

</body>
</html>