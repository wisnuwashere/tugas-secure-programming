<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/function.php';
$currentUser = require_login($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nyanko Profile</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Main Content -->
    <main>

        <!-- Profile Section -->
        <section class="profile-container">

            <h2>User Profile</h2>

            <img src="assets/profile-pic.jpg"
                 alt="Profile Picture"
                 class="profile-pic">

        </section>


        <!-- Profile Information -->
        <section class="profile-info">

            <h3>Profile Information</h3>

            <p><strong>Username:</strong> <?php echo e($currentUser['username']); ?></p>
            <p><strong>Email:</strong> <?php echo e($currentUser['email']); ?></p>
            <p><strong>Member Since:</strong> <?php echo e(date('F Y', strtotime($currentUser['created_at']))); ?></p>
            <p><strong>Bio:</strong> <?php echo e($currentUser['bio'] ?: 'No bio yet.'); ?></p>
            <p><strong>Rank:</strong> Member</p>

        </section>


        <!-- Profile Actions -->
        <section class="profile-actions">

            <button class="edit-profile">Edit Profile</button>
            <button class="change-password">Change Password</button>
            <button class="delete-account">Delete Account</button>

        </section>


        <!-- User Post List -->
        <section class="user-post-list">

            <h3>Total Post: 2</h3>

            <article class="user-post">

                <?php include 'includes/components/post.php'; ?>

            </article>

        </section>

    </main>


    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

</body>
</html>
