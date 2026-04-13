<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="login-style.css"/>
</head>
<body> 
  <form action="check-login.php" method="POST">
    <label>Username: <input type="text" name="username"></label><br><br>
    <label>Password: <input type="password" name="password"></label><br><br>
    <?php if (isset($_GET['error'])): ?>
      <p style="color:red; margin-bottom: 20px;">Username atau password salah.</p>
    <?php endif; ?>
    <input type="submit" value="Login">
  </form>
</body>
</html>