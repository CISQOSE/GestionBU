<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emprunt</title>
</head>
<body>
    <h1>Formulaire d'ajout d'emprunt</h1>
    <form action="/emprunts" method="POST">
        @csrf
        <label for="etudiant_id">Étudiant:</label>
        <select id="etudiant_id" name="etudiant_id" required>
            <option value="">Sélectionnez un étudiant</option>
            @foreach($etudiants as $etudiant)
                <option value="{{ $etudiant->id }}">{{ $etudiant->nom }} {{ $etudiant->prenom }}</option>
            @endforeach
        </select>
        <br>
        <label for="livre_id">Livre:</label>
        <select id="livre_id" name="livre_id" required>
            <option value="">Sélectionnez un livre</option>
            @foreach($livres as $livre)
                <option value="{{ $livre->id }}">{{ $livre->titre }}</option>
            @endforeach
        </select>
        <br>
        <button type="submit">Ajouter</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Étudiant</th>
                <th>Livre</th>
            </tr>
        </thead>
        <tbody>
            @foreach($emprunts as $emprunt)
                <tr>
                    <td>{{ $emprunt->etudiant->nom }} {{ $emprunt->etudiant->prenom }}</td>
                    <td>{{ $emprunt->livre->titre }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>