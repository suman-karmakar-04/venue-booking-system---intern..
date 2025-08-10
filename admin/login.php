<?php
session_start();
include '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = $_POST['username'];
  $pass = md5($_POST['password']);
  $result = $conn->query("SELECT * FROM admin WHERE username='$user' AND password='$pass'");
  if ($result->num_rows > 0) {
    $_SESSION['admin'] = $user;
    header("Location: dashboard.php");
  } else {
    echo "Invalid credentials";
  }
}
?>
<form method="POST">
  <input name="username" placeholder="Username">
  <input name="password" placeholder="Password" type="password">
  <button>Login</button>
</form>
