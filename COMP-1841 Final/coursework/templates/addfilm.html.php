<div class="edit-form-box">
    <h2 class="admin-title">🎬 Add New Movie</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <label class="date-text">Movie Title:</label>
        <input type="text" name="movie" class="form-control" placeholder="Enter movie title..." required>
        <label class="date-text" style="display:block; margin-top:20px;">Movie Poster:</label>
        <input type="file" name="posterFile" class="form-control" style="padding: 8px;" required>
        <small class="date-text" style="opacity: 0.7;">Please select a poster image (jpg, png).</small>
        <label class="date-text" style="display:block; margin-top:20px;">Description:</label>
        <textarea name="description" class="form-control" style="height: 150px;" placeholder="What is this movie about?"></textarea>
        <div style="margin-top: 30px; display: flex; gap: 20px;">
            <input type="submit" name="submit" value="Add Movie" class="btn-primary">
            <a href="review.php" class="btn-outline-edit" style="text-decoration: none;">Cancel</a>
        </div>
    </form>
</div>