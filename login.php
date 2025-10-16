<?php
session_start();
include 'includes/config.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $email = $_POST['email'];
  $pass = $_POST['password'];
  $stmt = $conn->prepare("SELECT id, name, password, is_admin FROM users WHERE email = ?");
  $stmt->bind_param('s',$email);
  $stmt->execute();
  $res = $stmt->get_result()->fetch_assoc();
  if($res && password_verify($pass, $res['password'])){
    $_SESSION['user_id'] = $res['id'];
    $_SESSION['user_name'] = $res['name'];
    $_SESSION['is_admin'] = $res['is_admin'];
    header('Location: index.php');
    exit;
  } else {
    $error = "Email or password salah.";
  }
}
include 'includes/header.php';
?>
<main class="container form-wrap">
  <h2>Login</h2>
  <?php if(!empty($error)) echo '<p class="error">'.$error.'</p>'; ?>
  <form method="post">
    <label>Email</label><input type="email" name="email" required>
    <label>Password</label><input type="password" name="password" required>
    <button class="btn">Login</button>
  </form>
  <p>Belum punya akun? <a href="register.php">Register</a></p>
</main>
<?php include 'includes/footer.php'; ?>