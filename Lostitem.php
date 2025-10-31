<?php
session_start();
require_once 'connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['item'] ?? '';
    $location = $_POST['location'] ?? '';
    $date = $_POST['date'] ?? '';
    $description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? 'Other';

    // Validate inputs
    if (empty($title) || empty($location) || empty($date) || empty($description)) {
        $error = 'Please fill in all required fields.';
    } else {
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
                $uploadPath = $uploadDir . $image;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    // File uploaded successfully
                } else {
                    $error = 'Failed to upload image.';
                }
            } else {
                $error = 'Invalid file type. Only JPG, JPEG, PNG and GIF files are allowed.';
            }
        }

        if (empty($error)) {
            try {
                $sql = "INSERT INTO items (user_id, title, category, location, date, description, image, status) 
                        VALUES (:user_id, :title, :category, :location, :date, :description, :image, 'lost')";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'user_id' => $_SESSION['user_id'],
                    'title' => $title,
                    'category' => $category,
                    'location' => $location,
                    'date' => $date,
                    'description' => $description,
                    'image' => $image
                ]);

                $success = 'Item reported successfully!';
                // Redirect to gallery after success
                header('Location: items-gallery.php?type=lost&success=1');
                exit();
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Lost Item - I Found</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="Lostitem.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <header class="topbar">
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
            <a href="Lostitem.php" class="active">Report Lost</a>
            <a href="items-gallery.php?type=found">Found</a>
            <a href="Founditem.php">Report Found</a>
            <a href="dashboard.php">Profile</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php" class="btn log">Log Out</a>
            <?php else: ?>
                <a href="login.php" class="btn log">Login</a>
            <?php endif; ?>
        </nav>
    </header>
        <div class="container">
        <header>
            <h1>Report Lost Item</h1>
            <p>Please provide details about your lost item</p>
        </header>
        
        <div class="form-container">
            <form id="lostItemForm" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="item">Item Name:</label>
                    <input type="text" id="item" name="item" required>
                </div>

                <div class="form-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category" required>
                        <option value="">Select a category</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Clothing">Clothing</option>
                        <option value="Documents">Documents</option>
                        <option value="Accessories">Accessories</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="location">Location Lost:</label>
                    <input type="text" id="location" name="location" required>
                </div>
                
                <div class="form-group">
                    <label for="date">Date Lost:</label>
                    <input type="date" id="date" name="date" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Item Description:</label>
                    <textarea id="description" name="description" required
                              placeholder="Please provide detailed description including color, brand, identifying marks, etc."></textarea>
                </div>
                
                <div class="form-group">
                    <label>Upload Photo:</label>
                    <div class="upload-section">
                        <div class="upload-preview" id="uploadPreview">
                            <p><i class="fas fa-cloud-upload-alt"></i></p>
                            <p>Drag and drop or click to upload</p>
                        </div>
                        <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this);">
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
            function previewImage(input) {
                const preview = document.getElementById('uploadPreview');
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                    }
                    
                    reader.readAsDataURL(input.files[0]);
                }
            }

            // Add drag and drop functionality
            const dropZone = document.getElementById('uploadPreview');
            const fileInput = document.getElementById('image');

            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, unhighlight, false);
            });

            function highlight(e) {
                dropZone.classList.add('highlight');
            }

            function unhighlight(e) {
                dropZone.classList.remove('highlight');
            }

            dropZone.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;

                fileInput.files = files;
                previewImage(fileInput);
            }
        </script>
    </body>
</html>