<?php
session_start();
require_once 'connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user's items
$stmt = $pdo->prepare('SELECT * FROM items WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$items = $stmt->fetchAll();

// Count items by status
$lostCount = $foundCount = $resolvedCount = 0;
foreach ($items as $item) {
    if ($item['status'] === 'lost') $lostCount++;
    elseif ($item['status'] === 'found') $foundCount++;
    elseif ($item['status'] === 'resolved') $resolvedCount++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - I Found</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="footer.css">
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
                <a href="Index.php">Home</a>
                <a href="items-gallery.php?type=lost">Lost</a>
                <a href="Lostitem.php">Report Lost</a>
                <a href="items-gallery.php?type=found">Found</a>
                <a href="Founditem.php">Report Found</a>
                <a href="dashboard.php" class="active">Profile</a>
                <a href="logout.php" class="btn-logout">Log Out</a>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="dashboard-content">
            <div class="welcome-section">
                <div class="headline">
                    <h1>Welcome Back,<br>
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['Fullname']); ?></span><br>
                    <span class="accent">Your Dashboard</span></h1>
                    <p class="subtext">Manage your lost and found items effortlessly</p>
                </div>

                <div class="stats-overview">
                    <div class="stat-box lost">
                        <span class="stat-number"><?php echo $lostCount; ?></span>
                        <span class="stat-label">Lost Items</span>
                    </div>
                    <div class="stat-box found">
                        <span class="stat-number"><?php echo $foundCount; ?></span>
                        <span class="stat-label">Found Items</span>
                    </div>
                    <div class="stat-box resolved">
                        <span class="stat-number"><?php echo $resolvedCount; ?></span>
                        <span class="stat-label">Resolved</span>
                    </div>
                </div>

                <div class="main-actions">
                    <a href="Lostitem.php" class="btn-lost">Report Lost Item</a>
                    <a href="Founditem.php" class="btn-found">Report Found Item</a>
                </div>
            </div>

        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Site Links</h3>
                <div class="footer-links">
                    <a href="items-gallery.php?type=lost">Lost Items</a>
                    <a href="Lostitem.php">Report Lost</a>
                    <a href="items-gallery.php?type=found">Found Items</a>
                    <a href="Founditem.php">Report Found</a>
                    <a href="dashboard.php">Dashboard</a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Help & Support</h3>
                <div class="footer-links">
                    <a href="support.php">Customer Support</a>
                    <a href="faq.php">FAQs</a>
                    <a href="terms.php">Terms & Conditions</a>
                    <a href="privacy.php">Privacy Policy</a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Connect With Us</h3>
                <div class="footer-links">
                    <a href="https://linkedin.com" target="_blank">LinkedIn</a>
                    <a href="https://facebook.com" target="_blank">Facebook</a>
                    <a href="https://youtube.com" target="_blank">YouTube</a>
                    <a href="about.php">About Us</a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Contact Info</h3>
                <div class="footer-contact">
                    <p><i class="fas fa-phone"></i> +91 9359600433</p>
                    <p><i class="fas fa-envelope"></i> <a href="mailto:shreerangkarle08@gmail.com">shreerangkarle08@gmail.com</a></p>
                    <p><i class="fas fa-map-marker-alt"></i> Mumbai, Maharashtra</p>
                </div>
            </div>
        </div>
    </footer>

    </script>
</body>
</html>
