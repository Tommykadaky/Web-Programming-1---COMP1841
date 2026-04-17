<div class="admin-container" style="display: flex; gap: 40px;">
    <div style="flex: 0 0 350px;">
        <img src="../image/<?= $film['poster'] ?>" style="width: 100%; border-radius: 15px;">
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <a href="editfilm.php?id=<?= $film['id'] ?>" class="btn-outline-edit" style="flex:1; text-align:center;">Edit Movie</a>           
            <form action="deletefilm.php" method="post" style="flex:1;">
                <input type="hidden" name="id" value="<?= $film['id'] ?>">
                <input type="submit" value="Delete Movie" class="btn-outline-delete" onclick="return confirm('Are you sure you want to delete this movie?')">
            </form>
        </div>
    </div>
    <div style="flex: 1;">
        <h1 class="admin-title"><?= htmlspecialchars($film['movie']) ?></h1>
        <p class="main-text" style="color: #94a3b8;"><?= htmlspecialchars($film['description']) ?></p>
        <hr style="border: 0.5px solid #334155; margin: 30px 0;">     
        <h3 class="admin-title" style="font-size: 1.5rem;">User Reviews</h3>
        <?php foreach ($reviews as $rev): ?>
            <div class="review-card">
                <div style="display: flex; gap: 15px; align-items: center;">
                    <div class="user-info">
                        <span class="user-name"><?= htmlspecialchars($rev['name'] ?? 'User') ?></span>
                        <p class="main-text"><?= htmlspecialchars($rev['information']) ?></p>
                        <span class="date-text">📅 <?= $rev['date'] ?></span>
                    </div>
                </div>
                <div style="display: flex; gap: 15px; align-items: center;">
                    <a href="editreview.php?id=<?= $rev['id'] ?>" class="btn-edit-small">Edit</a>     
                    <form action="deletereview.php" method="post" style="margin:0;">
                        <input type="hidden" name="id" value="<?= $rev['id'] ?>">
                        <input type="submit" value="Delete" class="btn-delete-small" onclick="return confirm('Are you sure you want to delete this review?')">
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>