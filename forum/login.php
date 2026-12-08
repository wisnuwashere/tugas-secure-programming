<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/function.php';
redirect_if_logged_in($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nyanko Login</title>
</head>
<body>

  <?php include 'includes/header.php'; ?>

  <!--login Section-->
  <main>
    
    <section class="login-container">
      <h2>Login</h2>
      <form action="actions/doLogin.php" method="POST">
        <div class="form-register">
          <label for="username">Username:</label>
          <input type="text" id="username" name="username" maxlength="50" required>
        </div>

        <div class="form-group">

        </div>

        <div class="form-register">
          <label for="password">Password:</label>
          <input type="password" id="password" name="password" required>
        </div>

        <div class="form-register">
          <label for="remember_me">
            <input type="checkbox" id="remember_me" name="remember_me"> Remember Me
          </label>
        </div>

        <button type="submit">Login</button>
        <a href="register.php">Register</a>

        <?php if (isset($_SESSION['Login_error'])): ?>
          <div class="error-message"><?php echo e($_SESSION['Login_error']); unset($_SESSION['Login_error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error_message'])): ?>
          <div class="error-message"><?php echo e($_SESSION['error_message']); unset($_SESSION['error_message']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success_message'])): ?>
          <div class="success-message"><?php echo e($_SESSION['success_message']); unset($_SESSION['success_message']); ?></div>
        <?php endif; ?>
      </form>
    </section>

  </main>

  <!--footer-->
  <?php include 'includes/footer.php'; ?>

</body>
</html>
