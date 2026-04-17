<div class="edit-form-box" style="max-width: 600px; margin: 50px auto;">
    <h2 class="admin-title" style="text-align:center;">Add Your Review</h2>
    <form action="addreview.php" method="post" enctype="multipart/form-data">
        <label class="date-text">Who are you?</label>
        <select name="userid" class="form-control" required>
            <?php foreach ($users as $user): ?>
                <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <label class="date-text" style="display:block; margin-top:20px;">Select Movie:</label>
        <?php if (isset($film) && $film): ?>
            <input type="text" class="form-control" value="<?= htmlspecialchars($film['movie']) ?>" disabled>
            <input type="hidden" name="filmid" value="<?= $film['id'] ?>">
        <?php else: ?>
            <select name="filmid" class="form-control" required>
                <option value="">-- Please choose a movie --</option>
                <?php foreach ($films as $f): ?>
                    <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['movie']) ?></option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
        <label class="date-text" style="display:block; margin-top:20px;">Your Thoughts:</label>
        <textarea name="information" required class="form-control" style="height: 120px;" placeholder="What do you think?"></textarea>
        <label class="date-text" style="display:block; margin-top:20px;">Photo (Optional):</label>
        <input type="file" name="poster" class="form-control" style="padding: 8px;">
        <div style="margin-top: 30px;">
            <input type="submit" name="submit" value="Submit Review" class="btn-primary" style="width: 100%;">
        </div>
    </form>
</div>