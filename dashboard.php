<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

require "config/db.php";

// STATISTIQUES (ADMIN UNIQUEMENT)
if ($_SESSION['role'] === 'admin') {

    // Nombre total d'utilisateurs
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $totalUsers = $stmt->fetchColumn();

    // Nombre total de tâches
    $stmt = $pdo->query("SELECT COUNT(*) FROM tasks");
    $totalTasks = $stmt->fetchColumn();

    // Tâches en cours
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE status = ?");
    $stmt->execute(['en cours']);
    $tasksEnCours = $stmt->fetchColumn();

    // Tâches terminées
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE status = ?");
    $stmt->execute(['terminée']);
    $tasksTerminees = $stmt->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <!-- TITRE -->
    <div class="mb-4 text-center">
        <h2 class="fw-bold">
            👋 Bonjour <?php echo htmlspecialchars($_SESSION['username']); ?>
        </h2>
        <p class="text-muted">
            Connecté en tant que <strong><?php echo htmlspecialchars($_SESSION['role']); ?></strong>
        </p>
    </div>

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <!-- ======================
             DASHBOARD ADMIN
        ======================= -->

        <div class="row mb-4">

            <div class="col-md-3">
                <div class="card text-white bg-primary shadow">
                    <div class="card-body text-center">
                        <h5 class="card-title">👥 Utilisateurs</h5>
                        <h2><?php echo $totalUsers; ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white bg-dark shadow">
                    <div class="card-body text-center">
                        <h5 class="card-title">📝 Tâches</h5>
                        <h2><?php echo $totalTasks; ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white bg-warning shadow">
                    <div class="card-body text-center">
                        <h5 class="card-title">⏳ En cours</h5>
                        <h2><?php echo $tasksEnCours; ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white bg-success shadow">
                    <div class="card-body text-center">
                        <h5 class="card-title">✅ Terminées</h5>
                        <h2><?php echo $tasksTerminees; ?></h2>
                    </div>
                </div>
            </div>

        </div>

        <!-- ACTIONS ADMIN -->
        <div class="text-center mt-4">
            <a href="admin/users.php" class="btn btn-primary btn-lg me-2">
                👥 Gestion des utilisateurs
            </a>
            <a href="tasks/tasks.php" class="btn btn-secondary btn-lg me-2">
                📝 Gestion des tâches
            </a>
            <a href="auth/logout.php" class="btn btn-danger btn-lg">
                🚪 Déconnexion
            </a>
        </div>

    <?php else: ?>
        <!-- ======================
             DASHBOARD UTILISATEUR
        ======================= -->

        <div class="card shadow text-center">
            <div class="card-body">
                <h4 class="mb-3">📋 Mes tâches</h4>
                <p class="text-muted">
                    Gérez uniquement vos propres tâches.
                </p>
                <a href="tasks/tasks.php" class="btn btn-success btn-lg">
                    ➕ Voir / gérer mes tâches
                </a>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="auth/logout.php" class="btn btn-danger">
                🚪 Déconnexion
            </a>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
