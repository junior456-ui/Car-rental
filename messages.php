<?php
require 'config.php';
session_start();
$_SESSION['user_id'] = 1;
$user_id = $_SESSION['user_id'];

$success = "";
$error = "";


$pageTitle = "📬 Feedback des Clients";


$pdo = new PDO("mysql:host=localhost;dbname=car_rental;charset=utf8", "root", "");

// --- Pagination ---
$limit = 10; // 10 messages par page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$start = ($page - 1) * $limit;

// Total des messages
$total = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$pages = ceil($total / $limit);

// Récupération messages
$sql = $pdo->prepare("SELECT * FROM messages ORDER BY created_at DESC LIMIT $start, $limit");
$sql->execute();
$messages = $sql->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="messages.css">
    <script defer src="messages.js"></script>
    <title>Messages des Clients</title>
</head>
<?php include "header.php"; ?>
<body>
<div class="container">

    <div class="top-buttons">
        <button onclick="exportPDF()">📄 Exporter PDF</button>
        <button onclick="exportExcel()">📊 Exporter Excel</button>
    </div>
    <input type="text" id="search" placeholder="🔍 Rechercher un nom, numéro, adresse...">

    <table id="messagesTable">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th>Message</th>
                <th>Date & Heure</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($messages as $msg): ?>
            <tr>
                <td><?= htmlspecialchars($msg['client_name']) ?></td>
                <td><?= htmlspecialchars($msg['phone']) ?></td>
                <td><?= htmlspecialchars($msg['address']) ?></td>
                <td><?= nl2br(htmlspecialchars(substr($msg['message'],0,40))) ?>...</td>
                <td><?= $msg['created_at'] ?></td>
                <td>
                    <button class="btn-view" onclick='viewMessage(<?= json_encode($msg) ?>)'>👁 Voir</button>
                    <a class="btn-reply" href="mailto:<?= $msg['address'] ?>">📧 Répondre</a>
                    <a class="btn-delete" href="messages_delete.php?id=<?= $msg['id'] ?>" onclick="return confirm('Supprimer ce message ?')">🗑 Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="pagination">
        <?php for($i=1; $i <= $pages; $i++): ?>
            <a class="<?= ($i == $page ? 'active' : '') ?>" href="?page=<?= $i ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
</div>


<!-- MODAL POUR VOIR MESSAGE -->
<div id="modal" class="modal">
    <div class="modal-content">
        <span onclick="closeModal()" class="close">&times;</span>
        <h2>Message du client</h2>
        <p><strong>Nom :</strong> <span id="m_name"></span></p>
        <p><strong>Téléphone :</strong> <span id="m_phone"></span></p>
        <p><strong>Adresse :</strong> <span id="m_address"></span></p>
        <p><strong>Date :</strong> <span id="m_date"></span></p>
        <p><strong>Message :</strong></p>
        <div id="m_message" class="msg-box"></div>
    </div>
</div>

</body>
</html>
