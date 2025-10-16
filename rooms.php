<?php
session_start();
include 'includes/config.php';
include 'includes/header.php';
$res = $conn->query("SELECT * FROM rooms");
?>
<main class="container">
  <h2>Available Rooms</h2>
  <div class="grid">
  <?php while($r = $res->fetch_assoc()){ ?>
    <div class="card">
      <img src="images/<?php echo $r['image']; ?>" alt="room">
      <h3><?php echo $r['name']; ?></h3>
      <p><?php echo $r['description']; ?></p>
      <p class="price">Rp <?php echo number_format($r['price'],0,',','.'); ?>/night</p>
      <a href="booking.php?room_id=<?php echo $r['id']; ?>" class="btn small">Book</a>
    </div>
  <?php } ?>
  </div>
</main>
<?php include 'includes/footer.php'; ?>