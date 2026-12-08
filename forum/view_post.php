<?php
require_once __DIR__ . '/includes/auth.php';
$currentUser = require_login($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Post - Nyanko Club</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  
  <?php include 'includes/header.php'; ?>

  <main>

    <article class="post">
      <?php include 'includes/components/post.php'; ?>
    </article>

    <section class="comment-section">

      <h3>Comment Section</h3>

      <!-- Comment Box (Hardcoded Form) -->
      <div class="comment-box">
        <form action="#" method="POST">
          <textarea name="comment" rows="3" placeholder="Write a comment..." required></textarea>
          <button type="submit">Post Comment</button>
        </form>
      </div>

      <!-- Comments List (Hardcoded Component) -->
      <div class="comment-list">
        <?php include 'includes/components/comment.php'; ?>
      </div>

    </section>

  </main>

  <?php include 'includes/footer.php'; ?>

</body>
</html>
