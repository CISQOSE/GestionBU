<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livres - GestionBU</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-5xl mx-auto mt-10 p-6">

        <h1 class="text-3xl font-bold text-gray-800 mb-6">
            Gestion des Livres
        </h1>

        <!-- FORMULAIRE -->
        <div class="bg-white shadow-md rounded-lg p-6 mb-10">

            <h2 class="text-xl font-semibold mb-4">
                Ajouter un livre
            </h2>

            <form action="/livres" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-gray-700 mb-1">
                        Titre
                    </label>

                    <input
                        type="text"
                        name="titre"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >
                </div>

                <div>

                    <label class="block text-gray-700 mb-1">
                        Auteur
                    </label>

                    <select
                        name="auteur_id"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"
                    >

                        <option value="">
                            Sélectionnez un auteur
                        </option>

                        @foreach($auteurs as $auteur)

                            <option value="{{ $auteur->id }}">
                                {{ $auteur->nom }} {{ $auteur->prenom }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700"
                >
                    Ajouter
                </button>

            </form>

        </div>

        <!-- TABLEAU -->
        <div class="bg-white shadow-md rounded-lg p-6">

            <h2 class="text-xl font-semibold mb-4">
                Liste des livres
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="p-3">Titre</th>
                            <th class="p-3">Auteur</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($livres as $livre)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-3">
                                    {{ $livre->titre }}
                                </td>

                                <td class="p-3">
                                    {{ $livre->auteur->nom }} {{ $livre->auteur->prenom }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>