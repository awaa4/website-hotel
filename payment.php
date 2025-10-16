<?php
session_start();
include 'includes/config.php';
if(!isset($_GET['booking_id'])){ header('Location: index.php'); exit; }
$booking_id = intval($_GET['booking_id']);
$stmt = $conn->prepare("SELECT b.*, r.name AS room_name, u.name AS user_name FROM bookings b JOIN rooms r ON b.room_id=r.id JOIN users u ON b.user_id=u.id WHERE b.id=?");
$stmt->bind_param('i',$booking_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
if(!$book) { header('Location: index.php'); exit; }
if($_SERVER['REQUEST_METHOD']=='POST'){
  // Simulate payment success
  $stmt = $conn->prepare("UPDATE bookings SET status='paid' WHERE id=?");
  $stmt->bind_param('i',$booking_id);
  $stmt->execute();
  header('Location: dashboard/transactions.php');
  exit;
}
include 'includes/header.php';
?>
<main class="container form-wrap">
  <h2>Payment</h2>
  <p>Booking by: <?php echo htmlspecialchars($book['user_name']); ?></p>
  <p>Room: <?php echo htmlspecialchars($book['room_name']); ?></p>
  <p>Total: Rp <?php echo number_format($book['total'],0,',','.'); ?></p>
  <form method="post">
    <p>Metode pembayaran (demo):</p>
    <button class="btn">Pay Now (Demo)</button>
  </form>
</main>
<?php include 'includes/footer.php'; ?>