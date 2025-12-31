<?php
session_start();
require "../config/db.php";

// Vérifier si l'utilisateur est connecté et admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Ajouter un nouvel utilisateur
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    if($username !== '' && $password !== '') {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, SHA1(?), ?)");
        $stmt->execute([$username, $password, $role]);
        header("Location: users.php");
        exit;
    }
}

// Modifier un utilisateur
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    $user_id = $_POST['user_id'];
    $username = trim($_POST['username']);
    $role = $_POST['role'];

    if(!empty($_POST['password'])) {
        $stmt = $pdo->prepare("UPDATE users SET username=?, password=SHA1(?), role=? WHERE id=?");
        $stmt->execute([$username, $_POST['password'], $role, $user_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username=?, role=? WHERE id=?");
        $stmt->execute([$username, $role, $user_id]);
    }
    header("Location: users.php");
    exit;
}

// Supprimer un utilisateur
if(isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    // Empêcher l'admin de se supprimer lui-même
    if($user_id != $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$user_id]);
    }
    header("Location: users.php");
    exit;
}

// Récupérer l'utilisateur à modifier si besoin
$edit_user = null;
if(isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit_user = $stmt->fetch();
}

// Récupérer tous les utilisateurs
$stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-primary mb-4">Gestion des utilisateurs</h2>
    <p><a href="../dashboard.php" class="btn btn-secondary">Retour au Dashboard</a></p>

    <!-- Formulaire ajout / modification -->
    <div class="card mb-4 shadow-sm border-primary" style="background-color: #f8f9fa;">
        <div class="card-body">
            <h5 class="card-title text-primary fw-bold"><?php echo $edit_user ? 'Modifier l’utilisateur' : 'Ajouter un utilisateur'; ?></h5>
            <form method="POST">
                <input type="hidden" name="user_id" value="<?php echo $edit_user['id'] ?? ''; ?>">
                
                <div class="mb-3">
                    <label class="form-label text-secondary">Nom d’utilisateur</label>
                    <input type="text" name="username" class="form-control border-info" required 
                        value="<?php echo htmlspecialchars($edit_user['username'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary">Mot de passe <?php echo $edit_user ? '(laisser vide si inchangé)' : ''; ?></label>
                    <input type="password" name="password" class="form-control border-info" <?php echo $edit_user ? '' : 'required'; ?>>
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary">Rôle</label>
                    <select name="role" class="form-select border-info">
                        <option value="admin" <?php if(isset($edit_user) && $edit_user['role']=='admin') echo 'selected'; ?>>Admin</option>
                        <option value="user" <?php if(isset($edit_user) && $edit_user['role']=='user') echo 'selected'; ?>>Utilisateur</option>
                    </select>
                </div>

                <?php if($edit_user): ?>
                    <button type="submit" name="edit_user" class="btn btn-success me-2">Confirmer la modification</button>
                    <a href="users.php" class="btn btn-secondary">Annuler</a>
                <?php else: ?>
                    <button type="submit" name="add_user" class="btn btn-primary">Ajouter</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Liste des utilisateurs -->
    <table class="table table-bordered table-striped bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom d’utilisateur</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $user): ?>
            <tr class="<?php echo $user['role']=='admin' ? 'table-warning' : ''; ?>">
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo $user['role']; ?></td>
                <td>
                    <a href="?edit=<?php echo $user['id']; ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <?php if($user['id'] != $_SESSION['user_id']): ?>
                        <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
