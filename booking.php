<?php include 'config.php'; ?>
<?php
$venue_id = $_GET['venue_id'] ?? 1;
$result = $conn->query("SELECT * FROM venues WHERE id = $venue_id");
$venue = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Book Venue</title><link rel="stylesheet" href="styles.css"></head>
<body>
  <h2>Booking for: <?php echo $venue['name']; ?></h2>
  <form action="process_booking.php" method="POST">
    <input type="hidden" name="venue_id" value="<?php echo $venue_id; ?>">
    <label>Your Name: <input type="text" name="name" required></label>
    <label>Email: <input type="email" name="email" required></label>
    <label>Date: <input type="date" name="date" required></label>
    <label>Time: <input type="time" name="time" required></label>
    <button type="submit">Book Now</button>
  </form>
</body>
</html>
