<?php
// Include header
include 'includes/header.php';

// Get category filter if exists
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$category_name = "All Flowers";

// Get products based on filter
if ($category_id) {
    $products = getProductsByCategory($conn, $category_id);
    
    // Get category name
    $category_query = "SELECT name FROM categories WHERE id = ?";
    $stmt = $conn->prepare($category_query);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $category = $result->fetch_assoc();
        $category_name = $category['name'];
    }
} else {
    $products = getAllProducts($conn);
}

// Get all categories for filter
$categories = getAllCategories($conn);
?>

<!-- Products Header -->
<div class="container mt-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h1><?php echo $category_name; ?></h1>
            <p class="text-muted">Showing <?php echo count($products); ?> products</p>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-md-end">
                <div class="dropdown me-3">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        Filter by Category
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="categoryDropdown">
                        <li><a class="dropdown-item" href="products.php">All Flowers</a></li>
                        <?php foreach ($categories as $category): ?>
                        <li><a class="dropdown-item" href="products.php?category=<?php echo $category['id']; ?>"><?php echo $category['name']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="sortDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        Sort by
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="sortDropdown">
                        <li><a class="dropdown-item" href="#">Price: Low to High</a></li>
                        <li><a class="dropdown-item" href="#">Price: High to Low</a></li>
                        <li><a class="dropdown-item" href="#">Newest First</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Products Grid -->
    <div class="row">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $product): ?>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card product-card h-100">
                    <img src="<?php echo $product['picture']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $product['name']; ?></h5>
                        <p class="card-text text-muted"><?php echo substr($product['description'], 0, 80) . '...'; ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="product-price"><?php echo formatPrice($product['price']); ?></span>
                            <a href="product_details.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-success">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="py-5">
                    <i class="fas fa-leaf fa-4x text-muted mb-4"></i>
                    <h3>No products found</h3>
                    <p class="text-muted">We couldn't find any flowers matching your criteria.</p>
                    <a href="products.php" class="btn btn-outline-success mt-3">View All Flowers</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Include footer
include 'includes/footer.php';
?>