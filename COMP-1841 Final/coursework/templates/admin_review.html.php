<div class="admin-container">
    <div class="admin-header">
        <h2 class="admin-title">🎬 Movie Management</h2>
        <a href="addfilm.php" class="btn-primary">+ Add New Movie</a>
    </div>
    <div class="movie-grid">
        <?php foreach ($films as $film): ?>
            <a href="moviedetail.php?id=<?= $film['id'] ?>" class="movie-card-item">
                <img src="../image/<?= $film['poster'] ?>" class="movie-poster-img">
                <h4 class="movie-name"><?= htmlspecialchars($film['movie']) ?></h4>
                <p class="date-text">Click to manage reviews</p>
            </a>
        <?php endforeach; ?>
    </div>
</div>