<?php
require_once "configuration.php";

/* Vérifier envoi formulaire */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Accès non autorisé");
}

/* Récupération données */
$titre = htmlspecialchars($_POST['titre']);
$desc  = htmlspecialchars($_POST['description']);
$lien  = htmlspecialchars($_POST['lien']);

/* Vérifier image */
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {
    die("Erreur lors de l'envoi de l'image");
}

$img = $_FILES['image'];
$nomImg = time() . "_" . basename($img['name']);

/* Vérifier extension */
$ext = strtolower(pathinfo($nomImg, PATHINFO_EXTENSION));

$autorise = ['jpg','jpeg','png','gif','webp'];

if (!in_array($ext, $autorise)) {
    die("Format non autorisé");
}

/* Vérifier taille (2MB max) */
if ($img['size'] > 2 * 1024 * 1024) {
    die("Image trop lourde (max 2MB)");
}

/* Créer dossier si absent */
if (!is_dir("image")) {
    mkdir("image", 0777, true);
}

/* Upload */
if (!move_uploaded_file(
    $img['tmp_name'],
    "image/" . $nomImg
)) {
    die("Échec upload");
}

/* Insertion DB */
$sql = "INSERT INTO buzz (titre, image, description, lien)
        VALUES (?, ?, ?, ?)";

$req = $db->prepare($sql);

$req->execute([
    $titre,
    $nomImg,
    $desc,
    $lien
]);

/* Redirection */
header("Location: index.php");
exit;
