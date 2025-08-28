<?php
// Include header
include 'includes/header.php';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update quantity
    if (isset($_POST['update_quantity'])) {
        $product_id = (int)$_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        updateCartItemQuantity($product_id, $quantity);
        setFlashMessage('success', 'Cart updated successfully.');
        header('Location: cart.php');
        exit();
    }
    
    // Remove item
    if (isset($_POST['remove_item'])) {
        $product_id = (int)$_POST['product_id'];
        removeCartItem($product_id);
        setFlashMessage('success', 'Item removed from cart.');
        header('Location: cart.php');
        exit();
    }
    
    // Empty cart
    if (isset($_POST['empty_cart'])) {
        emptyCart();
        setFlashMessage('success', 'Your cart has been emptied.');
        header('Location: cart.php');
        exit();
    }
}

// Get cart items
$cart_items = getCartItems($conn);
$cart_total = getCartTotal($conn);
?>

<!-- Cart Section -->
<div class="container mt-5 cart-container">
    <h1 class="mb-4">Your Shopping Cart</h1>
    
    <?php if (count($cart_items) > 0): ?>
    
    <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <?php foreach ($cart_items as $item): ?>
            <div class="card mb-3 cart-item">
                <div class="row g-0">
                    <div class="col-md-3">
                        <img src="<?php echo $item['picture']; ?>" class="img-fluid rounded-start cart-item-image" alt="<?php echo $item['name']; ?>">
                    </div>
                    <div class="col-md-9">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5 class="card-title"><?php echo $item['name']; ?></h5>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" name="remove_item" class="btn btn-sm text-danger" data-bs-toggle="tooltip" title="Remove item">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                            <p class="card-text"><small class="text-muted"><?php echo $item['category_name']; ?></small></p>
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <span class="fw-bold"><?php echo formatPrice($item['price']); ?> each</span>
                                </div>
                                <div class="col-md-4">
                                    <form method="POST" class="d-flex align-items-center">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <div class="input-group input-group-sm">
                                            <button type="button" class="btn btn-outline-secondary quantity-decrement">-</button>
                                            <input type="number" name="quantity" class="form-control quantity-input text-center" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" required>
                                            <button type="button" class="btn btn-outline-secondary quantity-increment">+</button>
                                        </div>
                                        <button type="submit" name="update_quantity" class="btn btn-sm btn-outline-success ms-2">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-4 text-end">
                                    <span class="fw-bold" id="subtotal-<?php echo $item['id']; ?>"><?php echo formatPrice($item['subtotal']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <div class="d-flex justify-content-between mt-4">
                <a href="products.php" class="btn btn-outline-success">
                    <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                </a>
                <form method="POST">
                    <button type="submit" name="empty_cart" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to empty your cart?');">
                        <i class="fas fa-trash me-2"></i> Empty Cart
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Cart Summary -->
        <div class="col-lg-4">
            <div class="card cart-summary sticky-top" style="top: 80px;">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span id="cart-subtotal"><?php echo formatPrice($cart_total); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <span>
                            <?php 
                            $shipping = $cart_total >= 50 ? 0 : 10;
                            echo $shipping == 0 ? 'Free' : formatPrice($shipping);
                            ?>
                        </span>
                    </div>
                    <?php if ($cart_total < 50): ?>
                    <div class="alert alert-info small mt-2">
                        <i class="fas fa-info-circle me-1"></i> Add <?php echo formatPrice(50 - $cart_total); ?> more to qualify for free shipping!
                    </div>
                    <?php endif; ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-3 fw-bold">
                        <span>Total:</span>
                        <span class="text-success" id="cart-total"><?php echo formatPrice($cart_total + $shipping); ?></span>
                    </div>
                    <a href="checkout.php" class="btn btn-success w-100">
                        Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <?php else: ?>
    <!-- Empty Cart -->
    <div class="text-center py-5">
        <div class="py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
            <h3>Your cart is empty</h3>
            <p class="text-muted">Looks like you haven't added any flowers to your cart yet.</p>
            <a href="products.php" class="btn btn-success mt-3">Shop Now</a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php
// Include footer
include 'includes/footer.php';
?>