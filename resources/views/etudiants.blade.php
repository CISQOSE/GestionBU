<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Étudiants - GestionBU</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-5xl mx-auto mt-10 p-6">

        <h1 class="text-3xl font-bold text-gray-800 mb-6">
            Gestion des Étudiants
        </h1>

        <!-- FORMULAIRE -->
        <div class="bg-white shadow-md rounded-lg p-6 mb-10">

            <h2 class="text-xl font-semibold mb-4">
                Ajouter un étudiant
            </h2>

            <form action="/etudiants" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-gray-700 mb-1">
                        Nom
                    </label>

                    <input
                        type="text"
                        name="nom"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">
                        Prénom
                    </label>

                    <input
                        type="text"
                        name="prenom"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700"
                >
                    Ajouter
                </button>

            </form>

        </div>

        <!-- TABLEAU -->
        <div class="bg-white shadow-md rounded-lg p-6">

            <h2 class="text-xl font-semibold mb-4">
                Liste des étudiants
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Nom</th>
                            <th class="p-3">Prénom</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($etudiants as $etudiant)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-3">
                                    {{ $etudiant->nom }}
                                </td>

                                <td class="p-3">
                                    {{ $etudiant->prenom }}
                                </td>

                                <td class="p-3">
                                    {{ $etudiant->email }}
                                </td>

                                <td class="p-3 flex gap-2">

                                    <a
                                        href="/etudiants/{{ $etudiant->id }}/edit"
                                        class="text-blue-600 hover:underline"
                                    >
                                        Modifier
                                    </a>

                                    <form action="/etudiants/{{ $etudiant->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button class="text-red-600 hover:underline">
                                            Supprimer
                                        </button>
                                    </form>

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