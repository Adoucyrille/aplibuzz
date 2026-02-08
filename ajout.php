<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Buzz</title>
    <link rel="stylesheet" href="buzz.css">
</head>
<body>

<h1>Publier un Buzz</h1>

<form action="traitement.php"
      method="post"
      enctype="multipart/form-data">

    <label>Titre :</label><br>
    <input type="text"
           name="titre"
           placeholder="Titre"
           required
           maxlength="150"><br><br>

    <label>Image :</label><br>
    <input type="file"
           name="image"
           accept="image/*"
           required><br><br>

    <label>Description :</label><br>
    <textarea name="description"
              maxlength="250"
              placeholder="Description (250 caractères max)"
              required></textarea><br><br>

    <label>Lien source :</label><br>
    <input type="url"
           name="lien"
           placeholder="https://exemple.com"
           required><br><br>

    <button type="submit">Publier</button>

    <a href="index.php">← Retour</a>

</form>

</body>
</html>
