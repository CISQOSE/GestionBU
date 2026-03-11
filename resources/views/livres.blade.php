<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livre</title>
</head>
<body>
    <h1>Formulaire d'ajout de livre</h1>
    <form action="/livres" method="POST">
        @csrf
        <label for="titre">Titre:</label>
        <input type="text" id="titre" name="titre" required>
        <br>
        <label for="auteur_id">Auteur:</label>
        <select id="auteur_id" name="auteur_id" required>
            <option value="">Sélectionnez un auteur</option>
            @foreach($auteurs as $auteur)
                <option value="{{ $auteur->id }}">{{ $auteur->nom }} {{ $auteur->prenom }}</option>
            @endforeach
        </select>
        <br>
        <button type="submit">Ajouter</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Auteur</th>
            </tr>
        </thead>
        <tbody>
            @foreach($livres as $livre)
                <tr>
                    <td>{{ $livre->titre }}</td>
                    <td>{{ $livre->auteur->nom }} {{ $livre->auteur->prenom }}</td>
                </tr>
            @endforeach
        </tbody>
</body>
</html>