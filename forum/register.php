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
  <title>Nyanko Register</title>
</head>
<body>
    
    <?php include 'includes/header.php'; ?>

    <!--register section-->

    <main>
      
      <form action="actions/doRegister.php" method="POST">
        
        <table>
            <tr>
                <td><label for="username">Username:<br></label></td>
                <td><input type="text" id="username" name="username" minlength="3" maxlength="50" required></td>
            </tr> 

            <tr>
                <td><label for="email">Email:</label></td>
                <td><input type="email" id="email" name="email" required></td>
            </tr>   

            <tr>
                <td><label for="password">Password:</label></td>
                <td><input type="password" id="password" name="password" required></td>
            </tr>   

            <tr>
                <td><label for="confirm-password">Confirm Password:</label></td>
                <td><input type="password" id="confirm-password" name="confirm-password" required></td>
            </tr>

            <tr>
                <td colspan="2">
                    <button type="submit">Register</button>
                    <a href="login.php">Login</a>
                </td>
            </tr>
        </table>   

        <?php if (isset($_SESSION['error_message'])): ?>
          <div id="error-message"><?php echo e($_SESSION['error_message']); unset($_SESSION['error_message']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success_message'])): ?>
          <div id="success-message"><?php echo e($_SESSION['success_message']); unset($_SESSION['success_message']); ?></div>
        <?php endif; ?>

      </form>

      <section>
        
        <h3>Password requirement:</h3>

        <ul>

            <li>Minimal 8 characters long</li>
            <li>At least one uppercase letter (A-Z).</li>
            <li>At least one lowercase letter (a-z).</li>
            <li>At least one number (0-9).</li>
            <li>Password must match the confirmation field</li>

        </ul>
      
      </section>

    </main>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
