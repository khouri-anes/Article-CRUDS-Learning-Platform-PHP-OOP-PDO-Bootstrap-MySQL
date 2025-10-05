<?php
require_once 'config.php';
require_once 'article.php';


$database = new Database();
$db = $database->connect();


$article = new Article($db);


$searchResult = null;
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    $searchId = $_GET['search'];
    if (!empty($searchId)) {
        $searchResult = $article->getById($searchId);
    }
}


if (!$searchResult) {
    $articles = $article->getAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Articles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-center">Gestion des Articles</h1>

      
        <div class="d-flex justify-content-between my-4">
            <a href="add_article.php" class="btn btn-success">
                <i class="fa fa-plus"></i> Ajouter un Article
            </a>
        </div>

      
        <form method="GET" action="" class="mb-4">
            <div class="input-group">
                <input 
                    type="text" 
                    name="search" 
                    class="form-control" 
                    placeholder="Rechercher un article par ID" 
                    value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-search"></i> Rechercher
                </button>
            </div>
        </form>

        <h2>Liste des Articles</h2>
        <?php if ($searchResult): ?>
            
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Libellé</th>
                        <th>Prix</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= htmlspecialchars($searchResult['id']) ?></td>
                        <td><?= htmlspecialchars($searchResult['libelle']) ?></td>
                        <td><?= htmlspecialchars($searchResult['prix']) ?> DA</td>
                        <td><?= htmlspecialchars($searchResult['description']) ?></td>
                        <td>
                            <button 
                                class="btn btn-warning btn-sm edit-btn" 
                                data-id="<?= $searchResult['id'] ?>" 
                                data-libelle="<?= htmlspecialchars($searchResult['libelle']) ?>" 
                                data-prix="<?= htmlspecialchars($searchResult['prix']) ?>" 
                                data-description="<?= htmlspecialchars($searchResult['description']) ?>"
                                data-bs-toggle="modal" 
                                data-bs-target="#editModal">
                                <i class="fa fa-edit"></i> Modifier
                            </button>
                            <a href="delete_article.php?id=<?= $searchResult['id'] ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">
                                <i class="fa fa-trash"></i> Supprimer
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        <?php elseif ($articles->rowCount() > 0): ?>

            <table class="table table-bordered ">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Libellé</th>
                        <th>Prix</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $articles->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['libelle']) ?></td>
                            <td><?= htmlspecialchars($row['prix']) ?> DA</td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td>
                                <button 
                                    class="btn btn-warning btn-sm edit-btn" 
                                    data-id="<?= $row['id'] ?>" 
                                    data-libelle="<?= htmlspecialchars($row['libelle']) ?>" 
                                    data-prix="<?= htmlspecialchars($row['prix']) ?>" 
                                    data-description="<?= htmlspecialchars($row['description']) ?>"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editModal">
                                    <i class="fa fa-edit"></i> Modifier
                                </button>
                                <a href="delete_article.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">
                                    <i class="fa fa-trash"></i> Supprimer
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center text-muted">Aucun article disponible.</p>
        <?php endif; ?>
    </div>


    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="edit_article.php">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Modifier un Article</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit-id">
                        <div class="mb-3">
                            <label for="edit-libelle" class="form-label">Libellé</label>
                            <input type="text" class="form-control" id="edit-libelle" name="libelle" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-prix" class="form-label">Prix</label>
                            <input type="number" step="0.01" class="form-control" id="edit-prix" name="prix" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit-description" name="description" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const editButtons = document.querySelectorAll('.edit-btn');
            editButtons.forEach(button => {
                button.addEventListener('click', () => {
                    document.getElementById('edit-id').value = button.getAttribute('data-id');
                    document.getElementById('edit-libelle').value = button.getAttribute('data-libelle');
                    document.getElementById('edit-prix').value = button.getAttribute('data-prix');
                    document.getElementById('edit-description').value = button.getAttribute('data-description');
                });
            });
        });
    </script>
</body>
</html>
