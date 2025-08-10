<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include '../config.php';
?>
<h2>All Bookings</h2>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Venue</th><th>Date</th><th>Time</th></tr>
<?php
$result = $conn->query("SELECT b.*, v.name AS venue_name FROM bookings b JOIN venues v ON b.venue_id = v.id");
while ($row = $result->fetch_assoc()) {
  echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['email']}</td><td>{$row['venue_name']}</td><td>{$row['date']}</td><td>{$row['time']}</td></tr>";
}
?>
</table>
<a href="logout.php">Logout</a>
