<?php
session_start();

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

if (isset($_POST['logout'])) {
  session_destroy();
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="dashboard-style.css">
</head>
<body>

  <nav class="navbar">
    <span>Dashboard</span>
    <form method="POST">
      <button type="submit" name="logout" class="btn-logout">Logout</button>
    </form>
  </nav>

  <div class="content">
    <h2>Selamat datang, <?= htmlspecialchars($_SESSION['admin']) ?>!</h2>
    <p>Kamu berhasil login</p>
  </div>
</body>
</html>