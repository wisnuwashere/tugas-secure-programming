<?php
require_once __DIR__ . '/../../includes/function.php';
$user = current_user($pdo);
?>

<aside class="post-user">
    <img src="avatar.png" alt="User avatar">
    <h3 class="post-username"><?php echo htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h3>

    <span class="user-rank">Member</span>

    <div class="user-stats">
        <span>Total Posts: <?php echo htmlspecialchars((string) getUserPostCount($pdo, (int) ($user['id'] ?? 0)), ENT_QUOTES, 'UTF-8') ?></span><br>
        <span>Date Joined: <?php echo htmlspecialchars($user['created_at'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
    </div>
</aside>

<div class="user-post-header">
    <h3>My First Post!</h3>
</div>

<div class="user-post-content">
    <img
        src="assets/cat_art.png"
        alt="Cat artwork"
        class="user-post-image"
    >

    <p>
        Hello everyone! I'm excited to join NYANKO CLUB
        and share my love for cats and art...
    </p>
</div>

<footer class="user-post-footer">
    <span>Likes: 24</span>
    <span>Comments: 12</span>
    <span>Posted on: 2026-10-15</span>

    <a href="view_post.php?id=1" class="view-post">View Post</a>
</footer>

<div class="post-op">
    <button class="like-button">Like</button>
    <button class="comment-button">Comment</button>
    <button class="reply-button">Reply</button>
</div>
