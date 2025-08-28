<?php
// Include header
include 'includes/header.php';

// Check if product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    setFlashMessage('danger', 'Invalid product ID.');
    header('Location: products.php');
    exit();
}

// Get product details
$product_id = (int)$_GET['id'];
$product = getProductById($conn, $product_id);

// Check if product exists
if (!$product) {
    setFlashMessage('danger', 'Product not found.');
    header('Location: products.php');
    exit();
}

// Handle add to cart action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = (int)$_POST['quantity'];
    
    // Validate quantity
    if ($quantity <= 0) {
        setFlashMessage('danger', 'Please enter a valid quantity.');
    } else if ($quantity > $product['stock']) {
        setFlashMessage('danger', 'Sorry, we only have ' . $product['stock'] . ' units in stock.');
    } else {
        // Add to cart
        addToCart($product_id, $quantity);
        setFlashMessage('success', $product['name'] . ' has been added to your cart.');
        
        // Redirect to prevent form resubmission
        header('Location: product_details.php?id=' . $product_id);
        exit();
    }
}

// Get related products (same category, excluding current product)
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.id
        WHERE p.category_id = ? AND p.id != ?
        ORDER BY RAND()
        LIMIT 4";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $product['category_id'], $product_id);
$stmt->execute();
$result = $stmt->get_result();
$related_products = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $related_products[] = $row;
    }
}
?>

<!-- Product Details -->
<div class="container mt-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="products.php">Shop</a></li>
            <li class="breadcrumb-item"><a href="products.php?category=<?php echo $product['category_id']; ?>"><?php echo $product['category_name']; ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo $product['name']; ?></li>
        </ol>
    </nav>
    
    <div class="row mt-4">
        <!-- Product Image -->
        <div class="col-md-6 mb-4">
            <img src="<?php echo $product['picture']; ?>" alt="<?php echo $product['name']; ?>" class="img-fluid rounded product-detail-image">
        </div>
        
        <!-- Product Information -->
        <div class="col-md-6">
            <h1 class="product-title"><?php echo $product['name']; ?></h1>
            <div class="product-detail-price mb-4"><?php echo formatPrice($product['price']); ?></div>
            
            <div class="product-description mb-4">
                <p><?php echo $product['description']; ?></p>
            </div>
            
            <?php if (!empty($product['care_instructions'])): ?>
            <div class="care-instructions mb-4">
                <h5>Care Instructions <i class="fas fa-info-circle help-icon" data-bs-toggle="tooltip" title="How to make your flowers last longer"></i></h5>
                <p><?php echo $product['care_instructions']; ?></p>
            </div>
            <?php endif; ?>
            
            <div class="stock-info mb-4">
                <?php if ($product['stock'] > 0): ?>
                <span class="badge bg-success">In Stock</span>
                <span class="text-muted ms-2"><?php echo $product['stock']; ?> available</span>
                <?php else: ?>
                <span class="badge bg-danger">Out of Stock</span>
                <?php endif; ?>
            </div>
            
            <?php if ($product['stock'] > 0): ?>
            <form action="" method="POST" class="mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-auto">
                        <label for="quantity" class="form-label">Quantity:</label>
                    </div>
                    <div class="col-auto">
                        <div class="input-group">
                            <button type="button" class="btn btn-outline-secondary quantity-decrement">-</button>
                            <input type="number" id="quantity" name="quantity" class="form-control quantity-input text-center" value="1" min="1" max="<?php echo $product['stock']; ?>" required>
                            <button type="button" class="btn btn-outline-secondary quantity-increment">+</button>
                        </div>
                    </div>
                    <div class="col">
                        <button type="submit" name="add_to_cart" class="btn btn-success">
                            <i class="fas fa-cart-plus me-2"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </form>
            <?php endif; ?>
            
            <div class="additional-info">
                <p><i class="fas fa-truck text-success me-2"></i> Free delivery on orders over $50</p>
                <p><i class="fas fa-leaf text-success me-2"></i> Freshness guaranteed for at least 7 days</p>
            </div>
        </div>
    </div>
    
    <!-- Help Modal -->
    <div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="helpModalLabel">Flower Care Tips</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>How to Make Your Flowers Last Longer:</h6>
                    <ul>
                        <li>Change the water every 2-3 days</li>
                        <li>Trim the stems at an angle every time you change the water</li>
                        <li>Keep flowers away from direct sunlight and heat sources</li>
                        <li>Remove any leaves that would be below the water line</li>
                        <li>Add flower food to the water if provided</li>
                    </ul>
                    
                    <h6>Delivery Information:</h6>
                    <p>We deliver within 24 hours in the local area. For special occasions, we recommend ordering at least 2 days in advance to ensure availability.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    <?php if (count($related_products) > 0): ?>
    <section class="mt-5">
        <h3 class="mb-4">You May Also Like</h3>
        <div class="row">
            <?php foreach ($related_products as $related_product): ?>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card product-card h-100">
                    <img src="<?php echo $related_product['picture']; ?>" class="card-img-top" alt="<?php echo $related_product['name']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $related_product['name']; ?></h5>
                        <p class="card-text text-muted"><?php echo substr($related_product['description'], 0, 80) . '...'; ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="product-price"><?php echo formatPrice($related_product['price']); ?></span>
                            <a href="product_details.php?id=<?php echo $related_product['id']; ?>" class="btn btn-sm btn-outline-success">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</div>

<?php
// Include footer
include 'includes/footer.php';
?>