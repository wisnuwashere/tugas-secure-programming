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

            <p><strong>Username:</strong> JohnDoe</p>
            <p><strong>Email:</strong> whatever@gmail.com</p>
            <p><strong>Member Since:</strong> January 2023</p>
            <p><strong>Bio:</strong> Just a cat lover sharing my thoughts and creations with the world!</p>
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
