<?php
require_once 'config.php';
require_once 'article.php';


$database = new Database();
$db = $database->connect();


$article = new Article($db);


if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($article->delete($id)) {
        header("Location: index.php?success=Article supprimé avec succès");
        exit;
    } else {
        header("Location: index.php?error=Erreur lors de la suppression de l'article");
        exit;
    }
} else {
    header("Location: index.php?error=ID invalide");
    exit;
}
?>
