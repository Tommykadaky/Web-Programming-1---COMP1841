<div class="movie-page" style="color: white; padding: 20px;">
    <div style="display: flex; gap: 40px; margin-bottom: 50px; align-items: flex-start;">
        <div class="poster-left">
            <img src="image/<?= htmlspecialchars($film['poster'] ?? 'default.jpg', ENT_QUOTES) ?>" 
                 style="width: 300px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
        </div>
        <div class="info-right" style="flex: 1;">
            <h1 style="color: #f5c518; font-size: 3rem; margin: 0 0 20px 0;">
                <?= htmlspecialchars($film['movie'] ?? 'Unknown Movie', ENT_QUOTES) ?>
            </h1>
            <div style="font-size: 1.1rem; line-height: 1.8; color: #ccc; margin-bottom: 30px;">
                <h4 style="color: #f5c518; margin-bottom: 10px;">Quick Summary</h4>
                <?= nl2br(htmlspecialchars($film['description'] ?? 'No summary yet.', ENT_QUOTES)) ?>
            </div>
            <a href="addreview.php?id=<?= $film['id'] ?>" 
               style="background: #f5c518; color: black; padding: 15px 35px; border-radius: 8px; text-decoration: none; font-weight: bold; display: inline-block; font-size: 1.1rem; box-shadow: 0 4px 15px rgba(245, 197, 24, 0.3); transition: 0.3s;">
               + Write My Review
            </a>
        </div>
    </div>
    <hr style="border: 0; border-top: 1px solid #333; margin: 40px 0;">
    <h2 style="color: #f5c518; margin-bottom: 25px;">User Reviews</h2>
    <div class="review-list">
        <?php if (empty($all_reviews)): ?>
            <p style="color: #666; font-style: italic;">No reviews yet. Be the first to share your thoughts!</p>
        <?php else: ?>
            <?php foreach ($all_reviews as $c): ?>
                <div style="background: rgba(255,255,255,0.03); padding: 25px; border-radius: 12px; margin-bottom: 20px; border-left: 4px solid #f5c518;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <strong style="color: #f5c518; font-size: 1.1rem;">👤 <?= htmlspecialchars($c['username'] ?? 'Anonymous', ENT_QUOTES) ?></strong>
                        <span style="color: #666; font-size: 0.85rem;">📅 <?= $c['date'] ?></span>
                    </div>
                    <p style="margin: 0 0 15px 0; line-height: 1.7; font-size: 1rem; color: #eee;">
                        <?= nl2br(htmlspecialchars($c['information'], ENT_QUOTES)) ?>
                    </p>
                    <?php if (!empty($c['poster'])): ?>
                        <div style="margin-top: 15px;">
                            <img src="image/<?= htmlspecialchars($c['poster'], ENT_QUOTES) ?>" 
                                 style="max-width: 300px; border-radius: 10px; border: 1px solid #444; display: block; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>