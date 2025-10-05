<?php
require_once 'config.php';
require_once 'article.php';


$database = new Database();
$db = $database->connect();


$article = new Article($db);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $libelle = $_POST['libelle'];
    $prix = $_POST['prix'];
    $description = $_POST['description'];

    if ($article->update($id, $libelle, $prix, $description)) {
        header("Location: index.php?success=Article modifié avec succès");
        exit;
    } else {
        header("Location: index.php?error=Erreur lors de la modification de l'article");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
