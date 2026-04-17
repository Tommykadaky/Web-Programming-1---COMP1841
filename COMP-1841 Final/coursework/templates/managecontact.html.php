<div class="admin-container">
    <h2 class="admin-title">Customer Inquiries</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th style="width: 150px;">Customer</th>
                <th>Message & Reply</th>
                <th style="width: 100px;">Status</th>
                <th style="width: 160px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contact): ?>
            <tr>
                <td>
                    <strong style="color: #f6c41d;"><?= htmlspecialchars($contact['name']) ?></strong><br>
                    <small style="opacity:0.6;"><?= htmlspecialchars($contact['email']) ?></small>
                </td>
                <td>
                    <div style="margin-bottom: 8px;">"<?= nl2br(htmlspecialchars($contact['message'])) ?>"</div>
                    
                    <?php if (isset($_GET['reply_id']) && $_GET['reply_id'] == $contact['id']): ?>
                        <form action="replycontact.php" method="post" style="margin-top: 10px; background: rgba(245,197,24,0.1); padding: 10px; border-radius: 5px;">
                            <input type="hidden" name="id" value="<?= $contact['id'] ?>">
                            <textarea name="admin_reply" required style="width: 100%; height: 70px; background: #0f172a; color: white; border: 1px solid #f5c518; padding: 8px;"><?= $contact['admin_reply'] ?></textarea>
                            <div style="margin-top: 5px;">
                                <input type="submit" name="submit" value="Save" class="btn-primary" style="padding: 4px 12px; font-size: 0.8rem;">
                                <a href="managecontact.php" style="color: #ccc; font-size: 0.8rem; margin-left: 10px; text-decoration: none;">Cancel</a>
                            </div>
                        </form>
                    <?php elseif ($contact['admin_reply']): ?>
                        <div style="font-size: 0.85rem; color: #f5c518; padding-top: 5px; border-top: 1px dashed #444;">
                            <strong>Admin:</strong> <?= htmlspecialchars($contact['admin_reply']) ?>
                        </div>
                    <?php endif; ?>
                </td>
                <td>
                    <span style="color: <?= ($contact['status'] == 'Pending') ? '#ff4444' : '#00C851' ?>; font-weight:bold;">
                        <?= htmlspecialchars($contact['status']) ?>
                    </span>
                </td>
                <td>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <a href="managecontact.php?reply_id=<?= $contact['id'] ?>" 
                           style="background: #f5c518; color: black; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 0.8rem;">
                           Reply
                        </a>
                        <form action="managecontact.php" method="post" onsubmit="return confirm('Delete?')" style="margin:0;">
                            <input type="hidden" name="delete_id" value="<?= $contact['id'] ?>">
                            <input type="submit" value="Delete" class="btn-outline-delete" style="padding: 5px 10px; font-size: 0.8rem;">
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>