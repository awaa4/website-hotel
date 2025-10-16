<?php
session_start();
include 'includes/config.php';
if(!isset($_GET['room_id'])){ header('Location: rooms.php'); exit; }
$room_id = intval($_GET['room_id']);
$stmt = $conn->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->bind_param('i',$room_id);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();
if(!$room){ header('Location: rooms.php'); exit; }
if($_SERVER['REQUEST_METHOD']=='POST'){
  if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
  $user = $_SESSION['user_id'];
  $checkin = $_POST['checkin']; $checkout = $_POST['checkout'];
  $nights = (strtotime($checkout)-strtotime($checkin))/86400;
  $total = $nights * $room['price'];
  $stmt = $conn->prepare("INSERT INTO bookings (user_id, room_id, checkin, checkout, nights, total, status) VALUES (?,?,?,?,?,?, 'pending')");
  $stmt->bind_param('iiisid',$user,$room_id,$checkin,$checkout,$nights,$total);
  if($stmt->execute()){
    $booking_id = $stmt->insert_id;
    header('Location: payment.php?booking_id='.$booking_id);
    exit;
  } else $error = "Gagal membuat booking.";
}
include 'includes/header.php';
?>
<main class="container form-wrap">
  <h2>Booking - <?php echo htmlspecialchars($room['name']); ?></h2>
  <?php if(!empty($error)) echo '<p class="error">'.$error.'</p>'; ?>
  <form method="post">
    <label>Check-in</label><input type="date" name="checkin" required>
    <label>Check-out</label><input type="date" name="checkout" required>
    <p>Price per night: Rp <?php echo number_format($room['price'],0,',','.'); ?></p>
    <button class="btn">Proceed to Payment</button>
  </form>
</main>
<?php include 'includes/footer.php'; ?>