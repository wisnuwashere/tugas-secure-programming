<?php require_once __DIR__ . '/function.php'; ?>
<header class="header">
    <nav>
      <ul class="nav">
        <?php if (isset($_SESSION['user_id'])): ?>
          <li><a href="index.php">Home</a></li>
          <li><a href="profile.php">User</a></li>
          <li><a href="logout.php">Log Out</a></li>
        <?php else: ?>
          <li><a href="index.php">Home</a></li>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>

    <div class="logo-container">
      <h1 class="logo">NYANKO CLUB</h1>
      <p class="sub-logo">The Ultimate Unhinged Experience</p>
    </div>

    <aside class="sidebar">
        <p>
            Welcome to NYANKO CLUB, the ultimate unhinged experience!<br>
            Here, you can share your thoughts, ideas, and creations
            with a community of like-minded individuals.
        </p>
    </aside>
  </header>
