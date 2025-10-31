<?php
$pageTitle = 'Report Item';
$currentPage = 'report';
require_once 'includes/header.php';
requireLogin();

$type = $_GET['type'] ?? 'lost';
if (!in_array($type, ['lost', 'found'])) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $category = $_POST['category'] ?? '';
    $location = $_POST['location'] ?? '';
    $date = $_POST['date'] ?? '';
    $description = $_POST['description'] ?? '';
    $image = $_FILES['image'] ?? null;
    
    $errors = [];
    
    // Validation
    if (empty($title)) $errors[] = 'Title is required';
    if (empty($category)) $errors[] = 'Category is required';
    if (empty($location)) $errors[] = 'Location is required';
    if (empty($date)) $errors[] = 'Date is required';
    if (empty($description)) $errors[] = 'Description is required';
    
    // Image handling
    $imageName = null;
    if ($image && $image['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($image['type'], $allowedTypes)) {
            $errors[] = 'Invalid image type. Please upload JPG, PNG or GIF';
        } else {
            $imageName = uniqid() . '_' . basename($image['name']);
            $uploadPath = __DIR__ . '/uploads/' . $imageName;
            
            if (!move_uploaded_file($image['tmp_name'], $uploadPath)) {
                $errors[] = 'Failed to upload image';
            }
        }
    }
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare('INSERT INTO items (user_id, title, category, location, date, description, image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $_SESSION['user_id'],
                $title,
                $category,
                $location,
                $date,
                $description,
                $imageName,
                $type
            ]);
            
            setFlashMessage('success', 'Item reported successfully!');
            header('Location: dashboard.php');
            exit();
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
            // Delete uploaded image if database insert failed
            if ($imageName && file_exists(__DIR__ . '/uploads/' . $imageName)) {
                unlink(__DIR__ . '/uploads/' . $imageName);
            }
        }
    }
}
?>

<div class="report-container">
    <div class="report-header">
        <h1>Report <?php echo ucfirst($type); ?> Item</h1>
        <p>Please provide as much detail as possible to help with identification.</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo escape($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="report-form">
        <div class="form-group">
            <label for="title">Item Title*</label>
            <input type="text" id="title" name="title" class="form-control" 
                   value="<?php echo isset($_POST['title']) ? escape($_POST['title']) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="category">Category*</label>
            <select id="category" name="category" class="form-control" required>
                <option value="">Select a category</option>
                <option value="electronics">Electronics</option>
                <option value="clothing">Clothing</option>
                <option value="accessories">Accessories</option>
                <option value="documents">Documents</option>
                <option value="other">Other</option>
            </select>
        </div>

        <div class="form-group">
            <label for="location">Location*</label>
            <input type="text" id="location" name="location" class="form-control" 
                   value="<?php echo isset($_POST['location']) ? escape($_POST['location']) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="date">Date*</label>
            <input type="date" id="date" name="date" class="form-control" 
                   value="<?php echo isset($_POST['date']) ? escape($_POST['date']) : date('Y-m-d'); ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description*</label>
            <textarea id="description" name="description" class="form-control" rows="5" required
                      placeholder="Provide detailed description including color, brand, distinguishing marks, etc."
            ><?php echo isset($_POST['description']) ? escape($_POST['description']) : ''; ?></textarea>
        </div>

        <div class="form-group">
            <label for="image">Image</label>
            <div class="image-upload">
                <input type="file" id="image" name="image" accept="image/*" class="form-control-file">
                <div id="image-preview" class="image-preview">
                    <p>No image selected</p>
                </div>
            </div>
            <small>Maximum file size: 5MB. Allowed formats: JPG, PNG, GIF</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Submit Report</button>
            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
// Image preview functionality
document.getElementById('image').addEventListener('change', function(e) {
    const preview = document.getElementById('image-preview');
    const file = e.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
        }
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '<p>No image selected</p>';
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>