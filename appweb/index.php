<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'config.php';
$employes = $pdo->query("SELECT * FROM employes")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des employés</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <h1 class="text-center mb-4 fw-bold">👨‍💼 Gestion des employés</h1>

    <!-- FORMULAIRE -->
    <div class="card shadow mb-5">
        <div class="card-header bg-primary text-white">
            Ajouter un employé
        </div>

        <div class="card-body">
            <form action="ajouter.php" method="POST" enctype="multipart/form-data" class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Salaire (MAD)</label>
                    <input type="number" name="salaire" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Photo</label>
                    <input type="file" name="photo" class="form-control" required>
                </div>

                <div class="col-12 text-end">
                    <button class="btn btn-success px-4">
                        ➕ Ajouter
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            Liste des employés
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-secondary">
                    <tr>
                        <th>Photo</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Salaire</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($employes as $emp): ?>
                        <tr>
                            <td>
                                <img src="uploads/<?= $emp['photo']; ?>"
                                     class="rounded-circle"
                                     width="60"
                                     height="60">
                            </td>

                            <td><?= $emp['nom']; ?></td>
                            <td><?= $emp['email']; ?></td>
                            <td><?= number_format($emp['salaire'], 2); ?> MAD</td>

                            <td>
                                <a href="supprimer.php?id=<?= $emp['id']; ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Supprimer cet employé ?')">
                                   🗑 Supprimer
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($employes) === 0): ?>
                        <tr>
                            <td colspan="5" class="text-muted">
                                Aucun employé enregistré
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
