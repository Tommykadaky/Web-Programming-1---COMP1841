<div style="padding: 40px; color: white;">
    <h2 style="color: #f5c518; margin-bottom: 30px; font-size: 1.8rem;">Select a Movie to View Reviews</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 30px;">
        <?php foreach ($films as $film): ?>
            <div style="width: 100%;">
                <a href="index.php?action=details&id=<?= $film['id'] ?>" style="text-decoration: none; color: inherit;">                  
                    <div style="position: relative; border-radius: 12px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.4);">
                        <img src="image/<?= htmlspecialchars($film['poster'] ?? 'default.jpg', ENT_QUOTES) ?>" 
                             style="width: 100%; height: 300px; object-fit: cover; display: block;">                      
                    </div>
                    <div style="margin-top: 15px;">
                        <h4 style="margin: 0; font-size: 1.1rem; color: #fff; font-weight: 600;">
                            <?= htmlspecialchars($film['movie'], ENT_QUOTES) ?>
                        </h4>
                        <p style="margin: 5px 0 0 0; color: #888; font-size: 0.9rem;">
                            Movie Collection
                        </p>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>