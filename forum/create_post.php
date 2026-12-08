<?php
require_once __DIR__ . '/includes/auth.php';
$currentUser = require_login($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Post - Nyanko Club</title>
</head>
<body>

  <?php include 'includes/header.php'; ?>

  <!-- Create Post Form -->
  <section class="create-post">
    <h2> Create a Post</h2>

    <form action="create_post.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
           <label for="post-title">Title:</label>
              <input type="text" id="post-title" name="post-title" required>
        </div>

        <div class="form-input">
            <label for="message">Message:</label>
                <textarea name="message"
                    id="message"
                    rows="6"
                    required></textarea>
        </div>

        <div class="form-input">
            <label for="image">Image:</label>
            <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/gif">
        </div>

        <div class="form-input">
            <button type="submit">Post</button>
        </div>

      </form>

  </section>

  <?php include 'includes/footer.php'; ?>

</body>
</html>
