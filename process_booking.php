<?php
include 'config.php';

$name = $_POST['name'];
$email = $_POST['email'];
$venue_id = $_POST['venue_id'];
$date = $_POST['date'];
$time = $_POST['time'];

$stmt = $conn->prepare("INSERT INTO bookings (name, email, venue_id, date, time) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssiss", $name, $email, $venue_id, $date, $time);
$stmt->execute();

header("Location: confirm.php");
?>
