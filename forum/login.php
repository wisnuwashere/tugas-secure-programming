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
          <input type="text" id="username" name="username" required>
        </div>

        <div class="form-group">

        </div>

        <div class="form-register">
          <label for="password">Password:</label>
          <input type="password" id="password" name="password" required>
        </div>

        <button type="submit">Login</button>
      </form>
    </section>

  </main>

  <!--footer-->
  <?php include 'includes/footer.php'; ?>

</body>
</html>
