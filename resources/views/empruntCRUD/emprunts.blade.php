<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emprunts - GestionBU</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-5xl mx-auto mt-10 p-6">

    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        Gestion des Emprunts
    </h1>

    <!-- FORMULAIRE -->
    <div class="bg-white shadow-md rounded-lg p-6 mb-10">

        <h2 class="text-xl font-semibold mb-4">
            Ajouter un emprunt
        </h2>

        <form action="/emprunts" method="POST" class="space-y-4">
            @csrf

            <!-- Étudiant -->
            <div>
                <label class="block text-gray-700 mb-1">
                    Étudiant
                </label>

                <select
                    name="etudiant_id"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"
                >

                    <option value="">
                        Sélectionner un étudiant
                    </option>

                    @foreach($etudiants as $etudiant)

                        <option value="{{ $etudiant->id }}">
                            {{ $etudiant->nom }} {{ $etudiant->prenom }}
                        </option>

                    @endforeach

                </select>
            </div>


            <!-- Livre -->
            <div>
                <label class="block text-gray-700 mb-1">
                    Livre
                </label>

                <select
                    name="livre_id"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"
                >

                    <option value="">
                        Sélectionner un livre
                    </option>

                    @foreach($livres as $livre)

                        <option value="{{ $livre->id }}">
                            {{ $livre->titre }}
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
            Liste des emprunts
        </h2>

        <div class="overflow-x-auto">

            <table class="w-full text-left border-collapse">

                <thead class="bg-gray-100">

                    <tr>
                        <th class="p-3">Étudiant</th>
                        <th class="p-3">Livre</th>
                        <th class="p-3">Date</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($emprunts as $emprunt)

                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-3">
                                {{ $emprunt->etudiant->nom }}
                                {{ $emprunt->etudiant->prenom }}
                            </td>

                            <td class="p-3">
                                {{ $emprunt->livre->titre }}
                            </td>

                            <td class="p-3">
                                {{ $emprunt->created_at->format('d/m/Y') }}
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