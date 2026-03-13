<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - GestionBU</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- Header -->
    <header class="bg-white shadow">

        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <h1 class="text-2xl font-bold text-gray-800">
                GestionBU
            </h1>

            <a
                href="/logout"
                class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600"
            >
                Se déconnecter
            </a>

        </div>

    </header>

    <!-- Content -->
    <div class="max-w-6xl mx-auto mt-10 px-6">

        <h2 class="text-3xl font-bold text-gray-800 mb-2">
            @if(auth()->check())
                Bienvenue {{ auth()->user()->name }}
            @endif        
        </h2>

        <p class="text-gray-600 mb-8">
            Gestion de la bibliothèque universitaire
        </p>

        <!-- Cards -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Auteur -->
            <a
                href="/auteurs"
                class="bg-white shadow rounded-xl p-6 hover:shadow-lg transition"
            >

                <h3 class="text-xl font-semibold text-gray-800">
                    Auteurs
                </h3>

                <p class="text-gray-600 mt-2">
                    Ajouter et gérer les auteurs
                </p>

            </a>

            <!-- Etudiants -->
            <a
                href="/etudiants"
                class="bg-white shadow rounded-xl p-6 hover:shadow-lg transition"
            >

                <h3 class="text-xl font-semibold text-gray-800">
                    Etudiants
                </h3>

                <p class="text-gray-600 mt-2">
                    Ajouter et gérer les étudiants
                </p>

            </a>

            <!-- Livres -->
            <a
                href="/livres"
                class="bg-white shadow rounded-xl p-6 hover:shadow-lg transition"
            >

                <h3 class="text-xl font-semibold text-gray-800">
                    Livres
                </h3>

                <p class="text-gray-600 mt-2">
                    Ajouter et gérer les livres
                </p>

            </a>

            <!-- Emprunts -->
            <a
                href="/emprunts"
                class="bg-white shadow rounded-xl p-6 hover:shadow-lg transition"
            >

                <h3 class="text-xl font-semibold text-gray-800">
                    Emprunts
                </h3>

                <p class="text-gray-600 mt-2">
                    Gérer les emprunts
                </p>

            </a>

        </div>

    </div>

</body>

</html>