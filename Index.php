<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost and Found</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="brand">
                <img src="main logo.png" alt="I Found logo" class="logo">
                <div class="brand-text">
                    <h1>I Found</h1>
                    <p>Locate. Report. Resolve.</p>
                </div>
            </div>
            <nav class="main-nav">
                <a class="active" href="Index.php">Home</a>
                <a href="items-gallery.php?type=lost">Lost</a>
                <a href="Lostitem.php">Report Lost</a>
                <a href="items-gallery.php?type=found">Found</a>
                <a href="Founditem.php">Report Found</a>
                <?php if ($isLoggedIn): ?>
                    <div class="profile-menu">
                        <a href="dashboard.php" class="profile-link">
                            <i class="fas fa-user-circle"></i>
                            <?php echo htmlspecialchars($_SESSION['Fullname']); ?>
                        </a>
                        <a href="logout.php" class="btn-logout">Log Out</a>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn-login">Log In</a>
                    <a href="register.php" class="btn-signup">Sign Up</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
<main>
    <div class="main-content">
      <div class="headline">
        <h1>
          Find &<br>
          Recover<br>
          <span class="accent">With Ease</span>
        </h1>
        <p class="subtext">Experience effortless recovery with our dedicated lost and found service.</p>
      </div>
      <div class="main-actions">
        <a class="btn-lost" href="Lostitem.php">Lost</a>
        <a class="btn-found" href="Founditem.php">Found</a>
        <div class="gallery-thumbs">
          <img src="lost cellimg.webp" alt="Gallery 1">
          <img src="wallet img.jpeg" alt="Gallery 2">
          <img src="childlostimg.jpg" alt="Gallery 3">
        </div>
      </div>
    </div>
  </main>
     <footer>
  <div class="footer-section">
    <h3>Site</h3>
    <a href="items-gallery.php?type=lost">Lost</a>
    <a href="Lostitem.php">Report Lost</a>
    <a href="items-gallery.php?type=found">Found</a>
    <a href="Founditem.php">Report Found</a>
  </div>
  <div class="footer-section">
    <h3>Help</h3>
    <a href="/support">Customer Support</a>
    <a href="/terms">Terms & Conditions</a>
    <a href="/privacy">Privacy Policy</a>
  </div>
  <div class="footer-section">
    <h3>Links</h3>
    <a href="https://linkedin.com">LinkedIn</a>
    <a href="https://facebook.com">Facebook</a>
    <a href="https://youtube.com">YouTube</a>
    <a href="/about">About Us</a>
  </div>
  <div class="footer-section">
    <h3>Contact</h3>
    <p>Tel: +91 9359600433</p>
    <p>Email: <a href="shreerangkarle08@gmail.com">shreerangkarle08@gmail.com</a></p>
  </div>
</footer>
</body>
</html>