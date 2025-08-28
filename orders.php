<?php
// Include header
include 'includes/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Store current page URL to redirect back after login
    $_SESSION['redirect_after_login'] = 'orders.php';
    setFlashMessage('warning', 'Please log in to view your orders.');
    header('Location: auth.php');
    exit();
}

// Get user ID
$user_id = $_SESSION['user_id'];

// Get order details if an order ID is provided
$order_details = false;
$order_items = [];
$order = null;

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $order_id = (int)$_GET['id'];
    
    // Get order information
    $order_sql = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
    $order_stmt = $conn->prepare($order_sql);
    $order_stmt->bind_param("ii", $order_id, $user_id);
    $order_stmt->execute();
    $order_result = $order_stmt->get_result();
    
    if ($order_result->num_rows > 0) {
        $order = $order_result->fetch_assoc();
        $order_details = true;
        
        // Get order items
        $items_sql = "SELECT oi.*, p.name, p.picture 
                     FROM order_items oi 
                     JOIN products p ON oi.product_id = p.id 
                     WHERE oi.order_id = ?";
        $items_stmt = $conn->prepare($items_sql);
        $items_stmt->bind_param("i", $order_id);
        $items_stmt->execute();
        $items_result = $items_stmt->get_result();
        
        while ($item = $items_result->fetch_assoc()) {
            $order_items[] = $item;
        }
    } else {
        setFlashMessage('danger', 'Order not found or you do not have permission to view it.');
        header('Location: orders.php');
        exit();
    }
}

// Get all orders for the user
$orders_sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC";
$orders_stmt = $conn->prepare($orders_sql);
$orders_stmt->bind_param("i", $user_id);
$orders_stmt->execute();
$orders_result = $orders_stmt->get_result();
$orders = [];

while ($row = $orders_result->fetch_assoc()) {
    $orders[] = $row;
}
?>

<!-- Orders Section -->
<div class="container my-5">
    <?php if ($order_details && $order): ?>
        <!-- Order Details View -->
        <div class="mb-4">
            <a href="orders.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to All Orders
            </a>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">Order #<?php echo $order['id']; ?></h5>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="badge bg-<?php 
                            if ($order['status'] == 'Completed') echo 'success';
                            else if ($order['status'] == 'Processing') echo 'primary';
                            else echo 'secondary';
                        ?>"><?php echo $order['status']; ?></span>
                        <small class="text-muted ms-2"><?php echo date('F j, Y, g:i a', strtotime($order['order_date'])); ?></small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Shipping Information</h6>
                        <p class="mb-0"><?php echo $order['customer_name']; ?></p>
                        <p class="mb-0"><?php echo $order['delivery_address']; ?></p>
                        <p class="mb-0"><?php echo $order['phone']; ?></p>
                        <p><?php echo $order['email']; ?></p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6>Order Summary</h6>
                        <p class="mb-0"><strong>Order Date:</strong> <?php echo date('F j, Y', strtotime($order['order_date'])); ?></p>
                        <p class="mb-0"><strong>Order Status:</strong> <?php echo $order['status']; ?></p>
                        <p><strong>Total:</strong> <?php echo formatPrice($order['total_price']); ?></p>
                    </div>
                </div>
                
                <h6 class="border-bottom pb-2 mb-3">Order Items</h6>
                
                <?php if (count($order_items) > 0): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo $item['picture']; ?>" alt="<?php echo $item['name']; ?>" class="img-thumbnail me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                        <div>
                                            <h6 class="mb-0"><?php echo $item['name']; ?></h6>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo formatPrice($item['unit_price']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td class="text-end"><?php echo formatPrice($item['unit_price'] * $item['quantity']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td class="text-end"><strong><?php echo formatPrice($order['total_price']); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No items found for this order.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <!-- Orders List View -->
        <h1 class="mb-4">My Orders</h1>
        
        <div class="card shadow-sm">
            <div class="card-body">
                <?php if (count($orders) > 0): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo $order['id']; ?></td>
                                <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        if ($order['status'] == 'Completed') echo 'success';
                                        else if ($order['status'] == 'Processing') echo 'primary';
                                        else echo 'secondary';
                                    ?>"><?php echo $order['status']; ?></span>
                                </td>
                                <td><?php echo formatPrice($order['total_price']); ?></td>
                                <td>
                                    <a href="orders.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        Details
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-4">
                    <div class="mb-3">
                        <i class="fas fa-shopping-bag fa-3x text-muted"></i>
                    </div>
                    <h5>No orders found</h5>
                    <p class="text-muted">You haven't placed any orders yet.</p>
                    <a href="products.php" class="btn btn-outline-success mt-2">Start Shopping</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
// Include footer
include 'includes/footer.php';
?>