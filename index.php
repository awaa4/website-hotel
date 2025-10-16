<?php
session_start();
include 'includes/config.php';
include 'includes/header.php';
?>
<main class="container">
  <section class="hero">
    <img src="images/hero.jpg" alt="Hero" class="hero-img">
    <div class="hero-text">
      <h1>Welcome to Royella Hotel</h1>
      <p>Comfortable stays, easy bookings.</p>
      <a href="rooms.php" class="btn">View Rooms</a>
    </div>
  </section>

  <section class="features">
    <h2>Our Rooms</h2>
    <div class="grid">
      <?php
      $res = $conn->query("SELECT * FROM rooms LIMIT 3");
      while($r = $res->fetch_assoc()){
        echo '<div class="card">
                <img src="images/'.$r['image'].'" alt="'.$r['name'].'">
                <h3>'.$r['name'].'</h3>
                <p>'.$r['description'].'</p>
                <p class="price">Rp '.number_format($r['price'],0,',','.').'/night</p>
                <a href="rooms.php" class="btn small">Book Now</a>
              </div>';
      }
      ?>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>