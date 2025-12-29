<?php
// Connexion à la base de données
$host = 'localhost';
$dbname = 'car_rental';
$username = 'root';
$password = '';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base: " . $e->getMessage());
}

// Messages
$message = '';
$messageType = '';

// Ajouter un utilisateur
if (isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Vérifier si l'email existe déjà
    $check = $db->prepare("SELECT COUNT(*) FROM user WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetchColumn() > 0) {
        $messageType = "danger";
    } else {
        $stmt = $db->prepare("INSERT INTO user (fullname, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $role]);
        $messageType = "success";
    }
}

// Modifier un utilisateur
if (isset($_POST['edit_user'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $newPassword = $_POST['password'];

    // Vérifier si l'email existe pour un autre utilisateur
    $check = $db->prepare("SELECT COUNT(*) FROM user WHERE email = ? AND id != ?");
    $check->execute([$email, $id]);
    if ($check->fetchColumn() > 0) {
        $messageType = "danger";
    } else {
        if (!empty($newPassword)) {
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE user SET fullname=?, email=?, role=?, password=? WHERE id=?");
            $stmt->execute([$username, $email, $role, $passwordHash, $id]);
        } else {
            $stmt = $db->prepare("UPDATE user SET username=?, email=?, role=? WHERE id=?");
            $stmt->execute([$username, $email, $role, $id]);
        }
        $messageType = "success";
    }
}

// Supprimer un utilisateur
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $db->prepare("DELETE FROM user WHERE id=?");
    $stmt->execute([$id]);
    $messageType = "success";
}

// Récupérer tous les utilisateurs
$users = $db->query("SELECT * FROM user")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
 <link rel="stylesheet" href="../footer.css">
</head>
<body class="p-4">


<div id="message-container" style="position: fixed; top: 20px; right: 20px; z-index: 1050;"></div>

<div class="container">
    <h2 class="mb-4">Gestion des utilisateurs</h2>

    <?php if($message): ?>
        <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">Ajouter un utilisateur</button>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['id']) ?></td>
                <td><?= htmlspecialchars($user['fullname']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['role']) ?></td>
                <td>
                    <button class="btn btn-sm btn-warning edit-btn"
                        data-id="<?= $user['id'] ?>"
                        data-username="<?= htmlspecialchars($user['fullname']) ?>"
                        data-email="<?= htmlspecialchars($user['email']) ?>"
                        data-role="<?= $user['role'] ?>"
                        data-bs-toggle="modal" data-bs-target="#editUserModal">
                        Modifier
                    </button>
                    <a href="?delete=<?= $user['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Ajouter -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Ajouter un utilisateur</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="text" name="username" class="form-control mb-2" placeholder="Nom d'utilisateur" required>
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Mot de passe" required>
            <select name="role" class="form-select mb-2">
                <option value="user">Utilisateur</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div class="modal-footer">
          <button type="submit" name="add_user" class="btn btn-primary">Ajouter</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Modifier -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Modifier l'utilisateur</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id" id="edit-id">
            <input type="text" name="username" id="edit-username" class="form-control mb-2" placeholder="Nom d'utilisateur" required>
            <input type="email" name="email" id="edit-email" class="form-control mb-2" placeholder="Email" required>
            <input type="password" name="password" id="edit-password" class="form-control mb-2" placeholder="Nouveau mot de passe (laisser vide pour conserver)">
            <select name="role" id="edit-role" class="form-select mb-2">
                <option value="user">Utilisateur</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div class="modal-footer">
          <button type="submit" name="edit_user" class="btn btn-warning">Modifier</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="../script.js"></script>

<?php include "../footer.php"; ?>
</body>
</html>
