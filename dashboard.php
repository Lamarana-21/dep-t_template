<?php
// dashboard.php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1>
    <p>Vous êtes connecté.</p>
    <a href="logout.php" class="btn btn-danger">Se déconnecter</a>
  </div>
</body>
</html>
