<?php
require 'config.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // Récupérer la photo
    $stmt = $pdo->prepare("SELECT photo FROM employes WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $emp = $stmt->fetch();

    if ($emp) {
        unlink('uploads/' . $emp['photo']);

        $delete = $pdo->prepare("DELETE FROM employes WHERE id = :id");
        $delete->execute([':id' => $id]);
    }

    header("Location: index.php");
    exit;
}
