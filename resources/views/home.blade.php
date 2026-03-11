<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
</head>
<body>
    <h1>Accueil</h1>
    <h2>Bienvenu {{ auth()->user()->name }}</h2>

    <button><a href="/auteurs">Ajouter auteur</a></button>
    <button><a href="/etudiants">Ajouter Etudiant</a></button>
    <button><a href="/livres">Ajouter livre</a></button>
    <button><a href="/emprunts">Ajouter emprunt</a></button>
    <br>

    <button><a href="/?msg=Vous avez été déconnecté avec succès.">Se déconnecter</a></button>

</body>
</html>