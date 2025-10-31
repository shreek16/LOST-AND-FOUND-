<?php
session_start();
require_once 'connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get filter values
$type = isset($_GET['type']) ? $_GET['type'] : 'lost';
$category = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Prepare the base query
$query = "SELECT i.*, u.Fullname as owner_name 
          FROM items i 
          LEFT JOIN users u ON i.user_id = u.id 
          WHERE i.status = :type";
$params = ['type' => $type];

// Add category filter if selected
if (!empty($category)) {
    $query .= " AND i.category = :category";
    $params['category'] = $category;
}

// Add search filter if entered
if (!empty($search)) {
    $query .= " AND (i.title LIKE :search OR i.description LIKE :search OR i.location LIKE :search)";
    $params['search'] = "%$search%";
}

$query .= " ORDER BY i.date DESC";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching items: " . $e->getMessage());
}

// Get categories for filter
$categories = ['Electronics', 'Clothing', 'Documents', 'Accessories', 'Other'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ucfirst($type); ?> Items Gallery - I Found</title>
    <link rel="stylesheet" href="Lostitem.css">
    <link rel="stylesheet" href="gallery-style.css">
    <!-- Font Awesome for icons -->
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
            <a href="items-gallery.php?type=lost" <?php echo $type === 'lost' ? 'class="active"' : ''; ?>>Lost</a>
            <a href="Lostitem.php">Report Lost</a>
            <a href="items-gallery.php?type=found" <?php echo $type === 'found' ? 'class="active"' : ''; ?>>Found</a>
            <a href="Founditem.php">Report Found</a>
            <a href="dashboard.php">Profile</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php" class="btn log">Log Out</a>
            <?php else: ?>
                <a href="login.php" class="btn log">Login</a>
                <a href="register.php" class="btn sign">Sign Up</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="gallery-container">
        <div class="gallery-header">
            <h1><?php echo ucfirst($type); ?> Items Gallery</h1>
            <p>Browse through our collection of <?php echo $type; ?> items</p>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <form action="" method="GET" class="filter-form">
                <input type="hidden" name="type" value="<?php echo $type; ?>">
                
                <div class="filter-group">
                    <select name="category" class="filter-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo strtolower($cat); ?>" 
                                    <?php echo strtolower($cat) === $category ? 'selected' : ''; ?>>
                                <?php echo $cat; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <input type="text" name="search" placeholder="Search items..." 
                           value="<?php echo htmlspecialchars($search); ?>" class="filter-search">
                           
                    <button type="submit" class="filter-button">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Items Grid -->
        <div class="items-grid">
            <?php if (empty($items)): ?>
                <div class="no-items">
                    <i class="fas fa-search"></i>
                    <h2>No Items Found</h2>
                    <p>No <?php echo $type; ?> items match your search criteria.</p>
                </div>
            <?php else: ?>
                <?php foreach ($items as $item): ?>
                    <div class="item-card">
                        <div class="item-image">
                            <?php if (!empty($item['image']) && file_exists('uploads/' . $item['image'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($item['title']); ?>">
                            <?php else: ?>
                                <div class="no-image">
                                    <i class="fas fa-image"></i>
                                    <p>No Image Available</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="item-info">
                            <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p class="item-category">
                                <i class="fas fa-tag"></i>
                                <?php echo ucfirst(htmlspecialchars($item['category'])); ?>
                            </p>
                            <p class="item-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <?php echo htmlspecialchars($item['location']); ?>
                            </p>
                            <p class="item-date">
                                <i class="fas fa-calendar-alt"></i>
                                <?php echo date('M d, Y', strtotime($item['date'])); ?>
                            </p>
                            <div class="item-actions">
                                <a href="item-details.php?id=<?php echo $item['id']; ?>" class="btn-details">
                                    View Details
                                </a>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <button class="btn-contact" onclick="contactOwner(<?php echo $item['id']; ?>)">
                                        Contact
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function contactOwner(itemId) {
            // Implement contact functionality
            window.location.href = `contact.php?item_id=${itemId}`;
        }

        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>