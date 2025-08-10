<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Venues</title><link rel="stylesheet" href="styles.css"></head>
<body>
  <h2>Available Venues</h2>
  <div class="venues">
    <?php
    $result = $conn->query("SELECT * FROM venues");
    while ($row = $result->fetch_assoc()) {
      echo "<div class='venue-card'>
              <img src='{$row['image']}' />
              <h3>{$row['name']}</h3>
              <p>{$row['description']}</p>
              <a href='booking.php?venue_id={$row['id']}' class='btn'>Book Now</a>
            </div>";
    }
    ?>
  </div>
</body>
</html>
