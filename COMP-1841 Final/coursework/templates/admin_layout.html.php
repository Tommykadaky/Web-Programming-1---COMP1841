<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="/COMP1841/coursework/admin.css">
</head>
<body>
    <div class="admin-container">
        <header>
            <h1>Admin Area Review Movies</h1>
            <nav>
                <ul>
                    <li><a href="../index.php">Home Site</a></li>
                    <li><a href="review.php">Manage Reviews</a></li>
                    <li><a href="addfilm.php">Add Film</a></li>
                    <li><a href="managecontact.php">Manage Contacts</a></li>
                    <li><a href="manageuser.php">Manage Users</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <?= $output ?>
        </main>

        <footer style="margin-top: 50px; color: #64748b;">
            &copy; GWN 2026
        </footer>
    </div>
</body>
</html>