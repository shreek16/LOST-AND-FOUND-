<?php
session_start();
require_once 'connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Determine which type of items to show
$type = $_GET['type'] ?? 'lost'; // Default to lost items if no type specified
$pageTitle = ucfirst($type) . ' Items Gallery';

// Fetch items from database
try {
    $stmt = $pdo->prepare('SELECT i.*, u.name as owner_name FROM items i 
                          LEFT JOIN users u ON i.user_id = u.id 
                          WHERE i.status = ? 
                          ORDER BY i.date DESC');
    $stmt->execute([$type]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching items: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - I Found</title>
    <link rel="stylesheet" href="Lostitem.css">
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
            <a href="gallery.php?type=lost" <?php echo $type === 'lost' ? 'class="active"' : ''; ?>>Lost</a>
            <a href="report-item.php?type=lost">Report Lost</a>
            <a href="gallery.php?type=found" <?php echo $type === 'found' ? 'class="active"' : ''; ?>>Found</a>
            <a href="report-item.php?type=found">Report Found</a>
            <a href="dashboard.php">Profile</a>
            <a href="logout.php" class="btn log">Log Out</a>
        </nav>
    </header>

    <main class="gallery-container">
        <h1 class="gallery-title"><?php echo $pageTitle; ?></h1>
        
        <div class="filters">
            <select id="categoryFilter" class="filter-select">
                <option value="">All Categories</option>
                <option value="electronics">Electronics</option>
                <option value="clothing">Clothing</option>
                <option value="accessories">Accessories</option>
                <option value="documents">Documents</option>
                <option value="other">Other</option>
            </select>
            <input type="date" id="dateFilter" class="filter-date">
            <input type="text" id="searchFilter" class="filter-search" placeholder="Search items...">
        </div>

        <div class="gallery-grid">
            <?php if (empty($items)): ?>
                <div class="no-items">
                    <p>No <?php echo $type; ?> items reported yet.</p>
                </div>
            <?php else: ?>
                <?php foreach ($items as $item): ?>
                    <div class="gallery-item" data-category="<?php echo escape($item['category']); ?>">
                        <div class="item-image">
                            <?php if ($item['image']): ?>
                                <img src="uploads/<?php echo escape($item['image']); ?>" alt="<?php echo escape($item['title']); ?>">
                            <?php else: ?>
                                <div class="no-image">No Image Available</div>
                            <?php endif; ?>
                        </div>
                        <div class="item-details">
                            <h3><?php echo escape($item['title']); ?></h3>
                            <p class="item-category"><?php echo ucfirst(escape($item['category'])); ?></p>
                            <p class="item-location">Location: <?php echo escape($item['location']); ?></p>
                            <p class="item-date">Date: <?php echo date('M d, Y', strtotime($item['date'])); ?></p>
                            <p class="item-reporter">Reported by: <?php echo escape($item['owner_name']); ?></p>
                            <a href="item-details.php?id=<?php echo $item['id']; ?>" class="btn view-details">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Filter functionality
        const items = document.querySelectorAll('.gallery-item');
        const categoryFilter = document.getElementById('categoryFilter');
        const dateFilter = document.getElementById('dateFilter');
        const searchFilter = document.getElementById('searchFilter');

        function filterItems() {
            const category = categoryFilter.value.toLowerCase();
            const date = dateFilter.value;
            const search = searchFilter.value.toLowerCase();

            items.forEach(item => {
                const itemCategory = item.dataset.category.toLowerCase();
                const itemDate = item.querySelector('.item-date').textContent.split(': ')[1];
                const itemText = item.textContent.toLowerCase();

                const matchCategory = !category || itemCategory === category;
                const matchDate = !date || itemDate.includes(date);
                const matchSearch = !search || itemText.includes(search);

                item.style.display = matchCategory && matchDate && matchSearch ? 'block' : 'none';
            });
        }

        categoryFilter.addEventListener('change', filterItems);
        dateFilter.addEventListener('change', filterItems);
        searchFilter.addEventListener('input', filterItems);
    </script>
</body>
</html>