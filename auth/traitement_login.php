<?php
session_start();
require "../config/db.php";

//  Récupérer les données du formulaire
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

//  Vérifier que les champs ne sont pas vides
if($username === '' || $password === '') {
    $_SESSION['error'] = "Veuillez remplir tous les champs.";
    header("Location: login.php");
    exit;
}

try {
    //  Préparer et exécuter la requête
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->execute([$username, sha1($password)]);
    $user = $stmt->fetch();

    //  Vérifier si l'utilisateur existe
    if($user) {
        // Créer la session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Rediriger vers le dashboard
        header("Location: ../dashboard.php");
        exit;
    } else {
        // Login ou mot de passe incorrect
        $_SESSION['error'] = "Nom d'utilisateur ou mot de passe incorrect.";
        header("Location: login.php");
        exit;
    }
} catch(PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

