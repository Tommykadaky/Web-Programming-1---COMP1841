<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunction.php';

$title = 'Admin - Manage Messages';
$sql = 'SELECT * FROM contact ORDER BY created_at DESC';
$contacts = $pdo->query($sql)->fetchAll();
ob_start();
?>

<link rel="stylesheet" href="admin.css">
<div class="admin-wrapper">
    <div class="admin-header">
        <h2>Customer Inquiries</h2>
        <p>You have <?= count($contacts) ?> messages in total.</p>
    </div>
    <table class="admin-data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>User Info</th>
                <th>Message Content</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contact): ?>
            <tr>
                <td><?= date('d/m/Y H:i', strtotime($contact['created_at'])) ?></td>
                <td>
                    <strong><?= htmlspecialchars($contact['name']) ?></strong><br>
                    <span class="email-text"><?= htmlspecialchars($contact['email']) ?></span>
                </td>
                <td>
                    <div class="msg-body">
                        <?= nl2br(htmlspecialchars($contact['message'])) ?>
                    </div>
                </td>
                <td>
                    <span class="badge <?= strtolower($contact['status']) ?>">
                        <?= $contact['status'] ?>
                    </span>
                </td>
                <td>
                    <a href="feedback.php?id=<?= $contact['id'] ?>" class="btn-action reply">Feedback</a>
                    <a href="delete_contact.php?id=<?= $contact['id'] ?>" class="btn-action delete" onclick="return confirm('Delete this message?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
$output = ob_get_clean();
include '../templates/layout.html.php';