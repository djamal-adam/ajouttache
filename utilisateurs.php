<?php
session_start();
include 'db.php';

// Seulement pour admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
// AJOUTER UTILISATEUR
if (isset($_POST['ajouter'])) {
    $nom = $_POST['nom'];
    $password = sha1($_POST['password']);
    $role = $_POST['role'];
    
    $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, mot_de_passe, role) VALUES (?, ?, ?)");
    $stmt->execute([$nom, $password, $role]);
}

// SUPPRIMER UTILISATEUR
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    if ($id != $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id]);
    }
}

// RÉCUPÉRER UTILISATEURS
$utilisateurs = $pdo->query("SELECT * FROM utilisateurs")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Gestion des Utilisateurs</h2>
        
        <!-- Formulaire Ajout -->
        <div class="card mb-4">
            <div class="card-header">Ajouter un utilisateur</div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="nom" class="form-control" placeholder="Nom" required>
                    </div>
                    <div class="col-md-4">
                        <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
                    </div>
                    <div class="col-md-3">
                        <select name="role" class="form-control">
                            <option value="utilisateur">Utilisateur</option>
                            <option value="admin">Administrateur</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" name="ajouter" class="btn btn-success">+</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Liste -->
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Rôle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilisateurs as $u): ?>
                <tr>
                    <td><?php echo $u['id']; ?></td>
                    <td><?php echo htmlspecialchars($u['nom']); ?></td>
                    <td>
                        <?php if ($u['role'] == 'admin'): ?>
                            <span class="badge bg-danger">Admin</span>
                        <?php else: ?>
                            <span class="badge bg-primary">Utilisateur</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                            <a href="?supprimer=<?php echo $u['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Supprimer ?')">Supprimer</a>
                        <?php else: ?>
                            <span class="text-muted">(Vous)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <a href="index.php" class="btn btn-secondary">Retour aux tâches</a>
    </div>
</body>
</html>