<div class="edit-form-box">
    <h2 class="admin-title">✏️ Edit Movie: <?= htmlspecialchars($film['movie']) ?></h2>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $film['id'] ?>">
        <input type="hidden" name="old_poster" value="<?= $film['poster'] ?>">
        <label class="date-text">Movie Title:</label>
        <input type="text" name="movie" class="form-control" value="<?= htmlspecialchars($film['movie']) ?>" required>
        <label class="date-text" style="display:block; margin-top:20px;">Choose New Poster (Optional):</label>
        <input type="file" name="posterFile" class="form-control" style="padding: 8px;">
        <p class="date-text" style="font-size: 0.8rem; opacity: 0.7;">Current file: <?= $film['poster'] ?></p>
        <label class="date-text" style="display:block; margin-top:20px;">Description:</label>
        <textarea name="description" class="form-control" style="height: 150px;"><?= htmlspecialchars($film['description']) ?></textarea>
        <div style="margin-top: 30px; display: flex; gap: 20px;">
            <input type="submit" name="submit" value="Update Movie" class="btn-primary">
            <a href="review.php" class="btn-outline-edit" style="text-decoration: none;">Cancel</a>
        </div>
    </form>
</div>