<div class="edit-form-box">
    <h2 class="admin-title">✏️ Edit Review</h2>
    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $review['id'] ?>">        
        <label class="date-text" style="display:block; margin-top:20px;">Review Content:</label>
        <textarea name="information" class="form-control" style="height: 150px;"><?= htmlspecialchars($review['information']) ?></textarea>     
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
            <div>
                <label class="date-text">Assign User:</label>
                <select name="userid" class="form-control">
                    <?php foreach ($users as $user): ?>
                        <option value="<?= $user['id'] ?>" <?= ($user['id'] == $review['userid']) ? 'selected' : '' ?>><?= $user['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="date-text">Movie:</label>
                <select name="filmid" class="form-control">
                    <?php foreach ($films as $film): ?>
                        <option value="<?= $film['id'] ?>" <?= ($film['id'] == $review['filmid']) ? 'selected' : '' ?>><?= $film['movie'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div style="margin-top: 30px;">
            <input type="submit" value="Save Changes" class="btn-primary">
            <a href="review.php" style="color: #64748b; margin-left: 15px; text-decoration: none;">Cancel</a>
        </div>
    </form>
</div>