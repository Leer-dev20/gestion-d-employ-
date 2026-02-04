<?php
$dbh = new PDO('mysql:host=localhost;dbname=entreprise', 'root', '');
$dbh->prepare("insert into employes (nom, email, salaire, photo) values (:nom, :email, :salaire, :photo)");
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $salaire = $_POST['salaire'];

    // Gestion upload photo
    $photo = $_FILES['photo'];
    $allowed = ['image/jpeg', 'image/jpg', 'image/png'];

    if ($photo['error'] === 0) {

        if (!in_array($photo['type'], $allowed)) {
            die("Format non autorisé");
        }

        if ($photo['size'] > 2 * 1024 * 1024) {
            die("Fichier trop volumineux (2Mo max)");
        }

        $extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
        $photoName = uniqid() . '.' . $extension;
        $destination = 'uploads/' . $photoName;

        if (move_uploaded_file($photo['tmp_name'], $destination)) {

            $sql = "INSERT INTO employes (nom, email, salaire, photo)
                    VALUES (:nom, :email, :salaire, :photo)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':salaire' => $salaire,
                ':photo' => $photoName
            ]);

            header("Location: index.php");
            exit;
        }
    }
}
