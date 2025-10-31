<?php
session_start();
require_once 'connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['item'];
    $location = $_POST['location'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $status = 'found';
    $user_id = $_SESSION['user_id'];
    
    // Handle file upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($fileExtension, $allowedExtensions)) {
            $image = uniqid() . '.' . $fileExtension;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image);
        }
    }

    try {
        $stmt = $pdo->prepare('INSERT INTO items (title, location, date, description, image, status, user_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$title, $location, $date, $description, $image, $status, $user_id]);
        
        // Redirect to dashboard after successful submission
        header('Location: dashboard.php?success=1');
        exit();
    } catch (PDOException $e) {
        $error = "Error: Unable to submit the form. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Found Item - I Found</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="Lostitem.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
                <a href="Founditem.php" class="active">Report Found</a>
                <a href="dashboard.php">Profile</a>
                <a href="logout.php" class="btn-logout">Log Out</a>
            </nav>
        </div>
    </header>
        <div class="container">
        <header>
            <h1>Report Found Item</h1>
            <p>Please provide details about your found item</p>
        </header>
        
        <div class="form-container">
            <form id="foundItemForm" method="POST" enctype="multipart/form-data">
                <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="item">Item Name:</label>
                    <input type="text" id="item" name="item" required placeholder="What did you find?">
                </div>
                
                <div class="form-group">
                    <label for="location">Location Found:</label>
                    <input type="text" id="location" name="location" required placeholder="Where did you find it?">
                </div>
                
                <div class="form-group">
                    <label for="date">Date Found:</label>
                    <input type="date" id="date" name="date" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Item Description:</label>
                    <textarea id="description" name="description" required placeholder="Please provide detailed description of the item..."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image">Upload Photo:</label>
                    <div class="upload-section">
                        <div class="upload-preview" id="uploadPreview">
                            <img id="previewImage" style="display: none; max-width: 100%; max-height: 200px;">
                            <p id="previewText">Image preview will appear here</p>
                        </div>
                        <input type="file" id="image" name="image" accept="image/*" onchange="previewFile()">
                    </div>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-submit">Submit Report</button>
                </div>
            </form>
        </div>
    </div>
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Site</h3>
                <a href="items-gallery.php?type=lost">Lost</a>
                <a href="Lostitem.php">Report Lost</a>
                <a href="items-gallery.php?type=found">Found</a>
                <a href="Founditem.php">Report Found</a>
            </div>
            <div class="footer-section">
                <h3>Help</h3>
                <a href="support.php">Customer Support</a>
                <a href="terms.php">Terms & Conditions</a>
                <a href="privacy.php">Privacy Policy</a>
            </div>
            <div class="footer-section">
                <h3>Links</h3>
                <a href="https://linkedin.com" target="_blank">LinkedIn</a>
                <a href="https://facebook.com" target="_blank">Facebook</a>
                <a href="https://youtube.com" target="_blank">YouTube</a>
                <a href="about.php">About Us</a>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <p>Tel: +91 9359600433</p>
                <p>Email: <a href="mailto:shreerangkarle08@gmail.com">shreerangkarle08@gmail.com</a></p>
            </div>
        </div>
    </footer>

    <script>
    function previewFile() {
        const preview = document.getElementById('previewImage');
        const previewText = document.getElementById('previewText');
        const file = document.querySelector('input[type=file]').files[0];
        const reader = new FileReader();

        reader.onloadend = function () {
            preview.src = reader.result;
            preview.style.display = 'block';
            previewText.style.display = 'none';
        }

        if (file) {
            reader.readAsDataURL(file);
        } else {
            preview.src = '';
            preview.style.display = 'none';
            previewText.style.display = 'block';
        }
    }
    </script>
</body>
</html>