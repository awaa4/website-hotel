<?php
if(session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Royella Hotel</title>
  <link rel="stylesheet" href="/hotel_website/style.css">
</head>
<body>
<header class="topbar">
  <div class="container nav">
    <a href="index.php" class="logo"><img src="images/logo.png" alt="logo">Royella</a>
    <nav>
      <a href="index.php">Home</a>
      <a href="rooms.php">Rooms</a>
      <?php if(empty($_SESSION['user_id'])){ echo '<a href="login.php">Login</a>'; } else { echo '<a href="dashboard/index.php">Dashboard</a> <span class="user">Hi, '.htmlspecialchars($_SESSION['user_name']).'</span> <a href="logout.php">Logout</a>'; } ?>
    </nav>
  </div>
</header>