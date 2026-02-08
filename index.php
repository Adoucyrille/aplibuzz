<?php
require_once "configuration.php";

/* Vérifier connexion */
if (!isset($db)) {
    die("Erreur connexion base");
}

/* Requête */
$req = $db->query("SELECT * FROM buzz ORDER BY date_pub DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Buzz en Côte d'ivoire</title>
    <link rel="stylesheet" href="buzz.css">
</head>
<body>

<nav>
    <Ul>
        <li><a href="ajout.php">Ajouter un buzz</a> </li>
        <li><a href="propos.php">À propos</a></li>
    </Ul>
    
</nav>

<h1> Buzz du Moment</h1>


<div class="container">

<?php if ($req->rowCount() == 0): ?>

    <p>Aucun buzz pour le moment.</p>

<?php else: ?>

<?php while($b = $req->fetch(PDO::FETCH_ASSOC)): ?>

<div class="card">

    <h4><?= htmlspecialchars($b['titre']) ?></h4>

    <img src="image/<?= htmlspecialchars($b['image']) ?>" alt="Image buzz">

    <p><?= htmlspecialchars($b['description']) ?></p>

    <a href="<?= htmlspecialchars($b['lien']) ?>" target="_blank">
        Voir la source
    </a>

</div>

<?php endwhile; ?>

<?php endif; ?>

</div>

</body>
</html>
