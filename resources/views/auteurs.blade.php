<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auteur</title>
</head>
<body>
    <h1>Formulaire d'ajout d'auteur</h1>
    <form action="/auteurs" method="POST">
        @csrf
        <label for="nom">Nom:</label>
        <input type="text" id="nom" name="nom" required>
        <br>
        <label for="prenom">Prénom:</label>
        <input type="text" id="prenom" name="prenom" required>
        <br>
        <label for="pays">Pays:</label>
        <input type="text" id="pays" name="pays" required>
        <br>
        <button type="submit">Ajouter</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Pays</th>
            </tr>
        </thead>
        <tbody>
            @foreach($auteurs as $auteur)
                <tr>
                    <td>{{ $auteur->nom }}</td>
                    <td>{{ $auteur->prenom }}</td>
                    <td>{{ $auteur->pays }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>