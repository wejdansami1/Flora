<?php
// Include header
include 'includes/header.php';

// Redirect to cart if empty
if (getCartItemsCount() == 0) {
    setFlashMessage('warning', 'Your cart is empty. Please add some items before checking out.');
    header('Location: cart.php');
    exit();
}

// Check if user is logged in, if not redirect to login page with return URL
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    setFlashMessage('info', 'Please sign in to continue with checkout.');
    header('Location: auth.php');
    exit();
}

// Get user info for pre-filling the form
$user_id = $_SESSION['user_id'];
$user_sql = "SELECT * FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

// Pre-populate form fields if user exists
$customer_name = $user ? $user['first_name'] . ' ' . $user['last_name'] : '';
$email = $user ? $user['email'] : '';
$phone = $user ? $user['phone'] : '';
$address = $user ? $user['address'] : '';

// Get cart items and total
$cart_items = getCartItems($conn);
$cart_total = getCartTotal($conn);
$shipping = $cart_total >= 50 ? 0 : 10;
$total = $cart_total + $shipping;

// Initialize error variables for form validation
$errors = [];

// Handle checkout form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form inputs
    $customer_name = sanitize($conn, $_POST['customer_name']);
    $email = sanitize($conn, $_POST['email']);
    $phone = sanitize($conn, $_POST['phone']);
    $address = sanitize($conn, $_POST['address']);
    $city = sanitize($conn, $_POST['city']);
    $zip = sanitize($conn, $_POST['zip']);
    
    // Validate customer name
    if (empty($customer_name)) {
        $errors['customer_name'] = 'Please enter your full name.';
    }
    
    // Validate email
    if (empty($email)) {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    
    // Validate phone (basic format: numbers, possibly with dashes, parentheses, spaces)
    if (empty($phone)) {
        $errors['phone'] = 'Please enter your phone number.';
    } elseif (!preg_match('/^[0-9()\-\s+]{7,20}$/', $phone)) {
        $errors['phone'] = 'Please enter a valid phone number.';
    }
    
    // Validate address
    if (empty($address)) {
        $errors['address'] = 'Please enter your street address.';
    }
    
    // Validate city
    if (empty($city)) {
        $errors['city'] = 'Please enter your city.';
    }
    
    // Validate ZIP code (accepts 5-digit US format or alphanumeric postal codes for international)
    if (empty($zip)) {
        $errors['zip'] = 'Please enter your ZIP/postal code.';
    } elseif (!preg_match('/^[0-9A-Z]{3,10}$/i', str_replace(' ', '', $zip))) {
        $errors['zip'] = 'Please enter a valid ZIP/postal code.';
    }
    
    // If no validation errors, process the order
    if (empty($errors)) {
        // Combine address
        $delivery_address = $address . ', ' . $city . ', ' . $zip;
        
        // Begin transaction
        $conn->begin_transaction();
        
        try {
            // Insert order
            $sql = "INSERT INTO orders (customer_name, email, phone, delivery_address, total_price, user_id) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssdi", $customer_name, $email, $phone, $delivery_address, $total, $user_id);
            $stmt->execute();
            
            // Get order ID
            $order_id = $conn->insert_id;
            
            // Insert order items
            $sql = "INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            
            // Update stock for each item
            $update_stock_sql = "UPDATE products SET stock = stock - ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_stock_sql);
            
            foreach ($cart_items as $item) {
                // Insert order item
                $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
                $stmt->execute();
                
                // Update stock
                $update_stmt->bind_param("ii", $item['quantity'], $item['id']);
                $update_stmt->execute();
            }
            
            // Commit transaction
            $conn->commit();
            
            // Set cookie for returning customer
            setcookie('customer_id', $email, time() + (86400 * 30), "/", "", false, true); // 30 days, HTTP only
            
            // Empty cart
            emptyCart();
            
            // Redirect to success page with order number
            setFlashMessage('success', 'Your order has been placed successfully! Order #' . $order_id);
            header('Location: index.php');
            exit();
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            setFlashMessage('danger', 'An error occurred while processing your order: ' . $e->getMessage());
        }
    } else {
        // If there are validation errors, show a general error message
        setFlashMessage('danger', 'Please correct the errors in the form and try again.');
    }
}
?>

<!-- Checkout Section -->
<div class="container mt-5">
    <h1 class="mb-4">Checkout</h1>
    
    <div class="row">
        <!-- Checkout Form -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">Delivery Information</h5>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <!-- Personal Information -->
                            <div class="col-12">
                                <h6>Personal Information</h6>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="customer_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control <?php echo isset($errors['customer_name']) ? 'is-invalid' : ''; ?>" id="customer_name" name="customer_name" value="<?php echo $customer_name; ?>" required>
                                <?php if (isset($errors['customer_name'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['customer_name']; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="invalid-feedback">
                                        Please enter your name.
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" value="<?php echo $email; ?>" required>
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['email']; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="invalid-feedback">
                                        Please enter a valid email address.
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" id="phone" name="phone" value="<?php echo $phone; ?>" required pattern="[0-9()\-\s+]{7,20}">
                                <?php if (isset($errors['phone'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['phone']; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="invalid-feedback">
                                        Please enter a valid phone number.
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Delivery Address -->
                            <div class="col-12 mt-4">
                                <h6>Delivery Address</h6>
                            </div>
                            
                            <div class="col-12">
                                <label for="address" class="form-label">Street Address</label>
                                <input type="text" class="form-control <?php echo isset($errors['address']) ? 'is-invalid' : ''; ?>" id="address" name="address" value="<?php echo $address; ?>" required>
                                <?php if (isset($errors['address'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['address']; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="invalid-feedback">
                                        Please enter your street address.
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control <?php echo isset($errors['city']) ? 'is-invalid' : ''; ?>" id="city" name="city" required>
                                <?php if (isset($errors['city'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['city']; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="invalid-feedback">
                                        Please enter your city.
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="zip" class="form-label">ZIP Code</label>
                                <input type="text" class="form-control <?php echo isset($errors['zip']) ? 'is-invalid' : ''; ?>" id="zip" name="zip" required pattern="[0-9A-Za-z\s]{3,10}">
                                <?php if (isset($errors['zip'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['zip']; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="invalid-feedback">
                                        Please enter a valid ZIP code.
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Special Instructions -->
                            <div class="col-12 mt-3">
                                <label for="special_instructions" class="form-label">Special Instructions (Optional)</label>
                                <textarea class="form-control" id="special_instructions" name="special_instructions" rows="3"></textarea>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-success btn-lg w-100">
                                    Complete Purchase
                                </button>
                                <p class="text-muted text-center mt-2 small">
                                    By completing your purchase, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card cart-summary sticky-top" style="top: 80px;">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <!-- Cart Items Summary -->
                    <div class="mb-3">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span><?php echo $item['name']; ?></span>
                                <small class="text-muted d-block">Qty: <?php echo $item['quantity']; ?></small>
                            </div>
                            <span><?php echo formatPrice($item['subtotal']); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <hr>
                    
                    <!-- Totals -->
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span><?php echo formatPrice($cart_total); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <span>
                            <?php 
                            echo $shipping == 0 ? 'Free' : formatPrice($shipping);
                            ?>
                        </span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3 fw-bold">
                        <span>Total:</span>
                        <span class="text-success"><?php echo formatPrice($total); ?></span>
                    </div>
                    
                    <div class="d-grid gap-2 mt-3">
                        <a href="cart.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Cart
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
include 'includes/footer.php';
?>