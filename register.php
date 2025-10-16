<?php
session_start();
include 'includes/config.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $name = $_POST['name']; $email = $_POST['email']; $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $stmt = $conn->prepare("INSERT INTO users (name,email,password,is_admin) VALUES (?,?,?,0)");
  $stmt->bind_param('sss',$name,$email,$pass);
  if($stmt->execute()){
    header('Location: login.php');
    exit;
  } else $error = "Gagal mendaftar.";
}
include 'includes/header.php';
?>
<main class="container form-wrap">
  <h2>Register</h2>
  <?php if(!empty($error)) echo '<p class="error">'.$error.'</p>'; ?>
  <form method="post">
    <label>Nama</label><input name="name" required>
    <label>Email</label><input type="email" name="email" required>
    <label>Password</label><input type="password" name="password" required>
    <button class="btn">Register</button>
  </form>
</main>
<?php include 'includes/footer.php'; ?>