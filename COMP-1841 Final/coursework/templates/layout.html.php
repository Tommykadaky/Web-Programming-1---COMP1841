<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" href="jokess.css">
        <title><?=$title?></title>
    </head>
    <body>
        <header><h1>Review Movies</h1></header>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="review.php">Reviews</a></li>
                <li><a href="addreview.php">Add a new Review</a></li>
                <li><a href="admin/review.php">Admin</a></li>
            </ul>
        </nav>
        <main>
            <?=$output?>
        </main>
        <footer>&copy; GWN 2026</footer>
        <a href="contact.php" class="contact-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
        </a>   
    </body>
</html>