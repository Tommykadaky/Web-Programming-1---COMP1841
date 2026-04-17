<div class="admin-container">
    <div style="max-width: 500px; margin: 50px auto; background: #1e293b; padding: 30px; border-radius: 10px; border: 1px solid #334155;">
        <h2 style="color: #f6c41d; margin-bottom: 25px;">Edit User Profile</h2>
        <form action="" method="post">
            <input type="hidden" name="id" value="<?= $user['id'] ?>">
            <div style="margin-bottom: 20px;">
                <label style="color: #ccc; display: block; margin-bottom: 8px;">Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name'], ENT_QUOTES) ?>" required
                       style="width: 100%; padding: 10px; background: #0f172a; border: 1px solid #444; color: white; border-radius: 5px;">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="color: #ccc; display: block; margin-bottom: 8px;">Email Address</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email'], ENT_QUOTES) ?>" required
                       style="width: 100%; padding: 10px; background: #0f172a; border: 1px solid #444; color: white; border-radius: 5px;">
            </div>
            <div style="margin-bottom: 25px;">
                <label style="color: #ccc; display: block; margin-bottom: 8px;">New Password</label>
                <input type="password" name="new_password" placeholder="Leave blank to keep current password"
                       style="width: 100%; padding: 10px; background: #0f172a; border: 1px solid #444; color: white; border-radius: 5px; border-left: 3px solid #f6c41d;">
                <small style="color: #64748b; font-size: 0.8rem; margin-top: 5px; display: block;">Only fill this if you want to change the user's password.</small>
            </div>
            <div style="display: flex; gap: 10px;">
                <input type="submit" name="submit" value="Save Changes" class="btn-primary" style="flex: 2; padding: 12px; cursor: pointer;">
                <a href="manageuser.php" style="flex: 1; text-align: center; background: #444; color: white; padding: 12px; border-radius: 5px; text-decoration: none;">Cancel</a>
            </div>
        </form>
    </div>
</div>