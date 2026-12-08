<?php
require_once __DIR__ . '/includes/auth.php';
$currentUser = require_login($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to NYANKO CLUB</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <!-- Main Content -->
    <main>

        <!-- Posts Section -->
        <section class="post-container">

            <!-- Posts will be loaded here -->
            <article class="post" id="post-142">

                <!-- POST CONTENT -->
                <?php include 'includes/components/post.php'; ?>

            </article>

        </section>
    </main>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

</body>
</html>
