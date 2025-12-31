<?php
session_start();
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

require "../config/db.php"; 

// Vérifier si l'utilisateur est connecté
if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ajouter une nouvelle tâche 
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_task'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $user_id = $_SESSION['user_id'];

    if($title !== '') {
        $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $title, $description]);
        header("Location: tasks.php");
        exit;
    }
}

// Supprimer une tâche
if(isset($_GET['delete'])) {
    $task_id = $_GET['delete'];

    if($_SESSION['role'] === 'admin') {
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$task_id]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
        $stmt->execute([$task_id, $_SESSION['user_id']]);
    }
    header("Location: tasks.php");
    exit;
}

// Modifier une tâche
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_task'])) {
    $task_id = $_POST['task_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    if($_SESSION['role'] === 'admin') {
        $stmt = $pdo->prepare("UPDATE tasks SET title=?, description=?, status=? WHERE id=?");
        $stmt->execute([$title, $description, $status, $task_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE tasks SET title=?, description=?, status=? WHERE id=? AND user_id=?");
        $stmt->execute([$title, $description, $status, $task_id, $_SESSION['user_id']]);
    }
    header("Location: tasks.php");
    exit;
}

// Récupérer la tâche à modifier si nécessaire
$edit_task = null;
if(isset($_GET['edit'])) {
    $task_id = $_GET['edit'];
    if($_SESSION['role'] === 'admin') {
        $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id=?");
        $stmt->execute([$task_id]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id=? AND user_id=?");
        $stmt->execute([$task_id, $_SESSION['user_id']]);
    }
    $edit_task = $stmt->fetch();
}

// Récupération des tâches (recherche + filtre)

if($_SESSION['role'] === 'admin') {

    $sql = "
        SELECT t.*, u.username
        FROM tasks t
        JOIN users u ON t.user_id = u.id
        WHERE 1
    ";

    $params = [];

    // Recherche
    if($search !== '') {
        $sql .= " AND (t.title LIKE ? OR t.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    // Filtrage par statut
    if($status !== '') {
        $sql .= " AND t.status = ?";
        $params[] = $status;
    }

    $sql .= " ORDER BY t.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

} else {

    $sql = "
        SELECT t.*, u.username
        FROM tasks t
        JOIN users u ON t.user_id = u.id
        WHERE t.user_id = ?
    ";

    $params = [$_SESSION['user_id']];

    // Recherche
    if($search !== '') {
        $sql .= " AND (t.title LIKE ? OR t.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    // Filtrage par statut
    if($status !== '') {
        $sql .= " AND t.status = ?";
        $params[] = $status;
    }

    $sql .= " ORDER BY t.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
}

$tasks = $stmt->fetchAll();


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tâches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Bonjour <?php echo htmlspecialchars($_SESSION['username']); ?>, voici vos tâches</h2>
    <p><a href="../dashboard.php" class="btn btn-secondary mb-4">Retour au Dashboard</a></p>

    <!-- Formulaire ajout ou modification -->
    <div class="card mb-4 shadow-sm border-primary" style="background-color: #f8f9fa;">
        <div class="card-body">
            <h5 class="card-title text-primary fw-bold"><?php echo $edit_task ? 'Modifier la tâche' : 'Ajouter une tâche'; ?></h5>
            <form method="POST">
                <input type="hidden" name="task_id" value="<?php echo $edit_task['id'] ?? ''; ?>">

                <div class="mb-3">
                    <label class="form-label text-secondary">Titre de la tâche</label>
                    <input type="text" name="title" class="form-control border-info" placeholder="Titre de la tâche" required
                        value="<?php echo htmlspecialchars($edit_task['title'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary">Description</label>
                    <textarea name="description" class="form-control border-info" placeholder="Description" required><?php echo htmlspecialchars($edit_task['description'] ?? ''); ?></textarea>
                </div>

                <?php if($edit_task): ?>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Statut</label>
                        <select name="status" class="form-select border-info">
                            <option value="en cours" <?php if($edit_task['status']=='en cours') echo 'selected'; ?>>En cours</option>
                            <option value="terminée" <?php if($edit_task['status']=='terminée') echo 'selected'; ?>>Terminée</option>
                        </select>
                    </div>
                    <button type="submit" name="edit_task" class="btn btn-success me-2">Confirmer la modification</button>
                    <a href="tasks.php" class="btn btn-secondary">Annuler</a>
                <?php else: ?>
                    
                    <button type="submit" name="add_task" class="btn btn-primary">Ajouter</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
    <!-- // ajout formulaire de recherche ici -->
     <form method="GET" class="row mb-3">
    <div class="col-md-4">
        <input type="text"
               name="search"
               class="form-control"
               placeholder="Rechercher une tâche"
               value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
    </div>

    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">-- Tous les statuts --</option>
            <option value="en cours" <?php if(($_GET['status'] ?? '') == 'en cours') echo 'selected'; ?>>
                En cours
            </option>
            <option value="terminée" <?php if(($_GET['status'] ?? '') == 'terminée') echo 'selected'; ?>>
                Terminée
            </option>
        </select>
    </div>

    <div class="col-md-3">
        <button type="submit" class="btn btn-info">Filtrer</button>
        <a href="tasks.php" class="btn btn-secondary">Réinitialiser</a>
    </div>
    </form>

    
         
    <!-- Liste des tâches -->
    <table class="table table-bordered table-striped bg-white">
        <thead class="table-dark">
            <tr>
                <th>Titre</th>
                <th>Description</th>
                <th>Utilisateur</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($tasks as $task): 
                // Définir la couleur de la ligne selon le statut
                $rowClass = $task['status'] === 'terminée' ? 'table-success' : 'table-primary';
            ?>
            <tr class="<?php echo $rowClass; ?>">
                <td><?php echo htmlspecialchars($task['title']); ?></td>
                <td><?php echo htmlspecialchars($task['description']); ?></td>
                <td><?php echo htmlspecialchars($task['username']); ?></td>
                <td><?php echo $task['status']; ?></td>
                <td>
                    <a href="?edit=<?php echo $task['id']; ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="?delete=<?php echo $task['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette tâche ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>
</body>
</html>
