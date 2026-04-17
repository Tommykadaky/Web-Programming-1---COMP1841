<div class="admin-container">
    <h2 class="admin-title">User Management</h2>
    <div style="background: #1e293b; padding: 20px; border-radius: 10px; margin-bottom: 30px; border: 1px solid #334155;">
        <h3 style="color: #f6c41d; margin-bottom: 15px; font-size: 1.1rem;">+ Add New Customer</h3>
        <form action="manageuser.php" method="post" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end;">          
            <div style="flex: 1; min-width: 150px;">
                <label style="display:block; color:#ccc; font-size: 0.8rem; margin-bottom: 5px;">Full Name</label>
                <input type="text" name="name" required placeholder="User name" 
                       style="width:100%; padding: 8px; background:#0f172a; border:1px solid #444; color:white; border-radius:4px;">
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label style="display:block; color:#ccc; font-size: 0.8rem; margin-bottom: 5px;">Email</label>
                <input type="email" name="email" required placeholder="Email address"
                       style="width:100%; padding: 8px; background:#0f172a; border:1px solid #444; color:white; border-radius:4px;">
            </div>

            <div style="flex: 1; min-width: 150px;">
                <label style="display:block; color:#ccc; font-size: 0.8rem; margin-bottom: 5px;">Password</label>
                <input type="password" name="password" required placeholder="Password"
                       style="width:100%; padding: 8px; background:#0f172a; border:1px solid #444; color:white; border-radius:4px;">
            </div>

            <input type="hidden" name="role" value="User">

            <button type="submit" name="add_user" class="btn-primary" style="padding: 9px 20px; font-weight: bold;">Create</button>
        </form>   
        <?php if (isset($error_msg)): ?>
            <p style="color: #ff4444; margin-top: 10px; font-size: 0.9rem;"><?= $error_msg ?></p>
        <?php endif; ?>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th style="width: 80px;">ID</th>
                <th>Customer Details</th>
                <th style="width: 150px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td>#<?= $user['id'] ?></td>
                <td>
                    <strong style="color: #f6c41d;"><?= htmlspecialchars($user['name'], ENT_QUOTES) ?></strong><br>
                    <small style="color: #94a3b8;"><?= htmlspecialchars($user['email'], ENT_QUOTES) ?></small>
                </td>
                <td>
                    <div style="display: flex; gap: 8px;">
                        <a href="edituser.php?id=<?= $user['id'] ?>" class="btn-primary" 
                           style="padding: 5px 12px; font-size: 0.8rem; text-decoration: none; background: #3b82f6;">Edit</a>
                        
                        <form action="manageuser.php" method="post" onsubmit="return confirm('Delete this user?')" style="margin:0;">
                            <input type="hidden" name="delete_id" value="<?= $user['id'] ?>">
                            <input type="submit" value="Delete" class="btn-outline-delete" style="padding: 5px 12px; font-size: 0.8rem;">
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($users)): ?>
                <tr><td colspan="3" style="text-align: center; padding: 20px;">No users found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>