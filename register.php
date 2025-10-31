<?php
 include "connect.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 $Fullname = mysqli_real_escape_string(mysql:$conn, string:$_POST['Fullname']);

  $Email = mysqli_real_escape_string(mysql:$conn, string:$_POST['Email']);
  $password = mysqli_real_escape_string(mysql:$conn, string:$_POST['password']);
  $checkemail = "SELECT * FROM users WHERE Email = '$Email'";
  $result = $conn->query($checkemail);
  if ($result->num_rows > 0) {
   echo "<script>alert('Email already exist!!!');
    window.location.href='index.php';
    </script>";
  } else {
    echo "create account now";
  }
  $hashedpassword = password_hash($password, PASSWORD_BCRYPT);
 $sql = "INSERT INTO users (Fullname, Email, password) VALUES ('$Fullname', '$Email', '$hashedpassword')";

  if ($conn->query($sql) === TRUE) {
    // Get the newly created user's ID
    $new_user_id = $conn->insert_id;
    // Start session and set session variables
    session_start();
    $_SESSION['user_id'] = $new_user_id;
    $_SESSION['Fullname'] = $Fullname;
    echo "<script>alert('Account Created Successfully');
    window.location.href='items-gallery.php?type=lost';
    </script>";
  } else {
     echo "<script>alert('Error: ".$conn->error."');
    window.history.back();
    </script>";
  }
} ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lost and Found</title>
  <link rel="stylesheet" href="registerstyle.css">
</head>

<body>

  <header class="topbar">
    <div class="brand"> <img src="main logo.png" alt="I Found logo" class="logo">
      <div class="brand-text">
        <h1>I Found</h1>
        <p>Locate. Report. Resolve.</p>
      </div>
    </div>
  </header>
  <main>
    <div class="container">
      <div class="welcome-section">
        <img src="welcomebackgroundimg.jpg" alt="Lost and Found">
        <div class="welcome-text">
          <strong>Welcome to Our Lost and Found Website!</strong><br>
          We’re excited to help you find and secure lost items. Easily report lost belongings, search for found items, and connect with finders. Our user-friendly platform aims to reunite you with your lost possessions quickly and efficiently.<br><br>
          Thank you for choosing our service. If you need assistance, feel free to contact us.<br><br>
          Happy searching and best of luck!
        </div>
      </div>
      <div class="login-section">
        <h2>Register</h2>
        <form action="register.php" method="POST">
          <div class="form-control">

            <label for="Fullname">Username</label>
            <input type="text" id="Fullname" name="Fullname" placeholder="Enter your Username" required>
          </div>
          <div class="form-control">
            <label for="Email">Email Id</label>
            <input type="text" id="Email" name="Email" placeholder="Enter your Email" required>
          </div>

          <div class="form-control">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="**********" required>
          </div>
          <div class="button-group">
            <button type="submit">Sign up</button>

          </div>
          <a href="#" class="forgot">Forgot Password?</a>
        </form>
      </div>
    </div>
  </main>
  <footer>

    <div class="footer-section">
      <h3>Help</h3>
      <a href="/support">Customer Support</a>
      <a href="/terms">Terms & Conditions</a>
      <a href="/privacy">Privacy Policy</a>
    </div>
    <div class="footer-section">
      <p>@Copyright 2025 Lost and Found <br>All Right Reserved </p>
    </div>
    <div class="footer-section">
      <h3>Links</h3>
      <a href="https://linkedin.com">LinkedIn</a>
      <a href="https://facebook.com">Facebook</a>
      <a href="https://youtube.com">YouTube</a>
      <a href="/about">About Us</a>
    </div>
  </footer>
</body>
</html>