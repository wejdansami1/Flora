<?php
// Include admin header (with authentication check)
include 'includes/admin_header.php';

// Get statistics
// Count total products
$products_query = "SELECT COUNT(*) as total FROM products";
$products_result = $conn->query($products_query);
$products_count = $products_result->fetch_assoc()['total'];

// Count total orders
$orders_query = "SELECT COUNT(*) as total FROM orders";
$orders_result = $conn->query($orders_query);
$orders_count = $orders_result->fetch_assoc()['total'];

// Calculate total revenue
$revenue_query = "SELECT SUM(total_price) as total FROM orders";
$revenue_result = $conn->query($revenue_query);
$total_revenue = $revenue_result->fetch_assoc()['total'];

// Get low stock products (less than 10 items)
$low_stock_query = "SELECT * FROM products WHERE stock < 10 ORDER BY stock ASC LIMIT 5";
$low_stock_result = $conn->query($low_stock_query);
$low_stock_products = [];
while ($row = $low_stock_result->fetch_assoc()) {
    $low_stock_products[] = $row;
}

// Get latest orders
$latest_orders_query = "SELECT * FROM orders ORDER BY order_date DESC LIMIT 5";
$latest_orders_result = $conn->query($latest_orders_query);
$latest_orders = [];
while ($row = $latest_orders_result->fetch_assoc()) {
    $latest_orders[] = $row;
}
?>

<!-- Page content -->
<div class="container-fluid py-4">
    <h1 class="mb-4">Dashboard</h1>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Products</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $products_count; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-leaf fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Orders</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $orders_count; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-bag fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo formatPrice($total_revenue ?: 0); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Low Stock Products -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Low Stock Products</h6>
                </div>
                <div class="card-body">
                    <?php if (count($low_stock_products) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Product</th>
                                    <th>Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($low_stock_products as $product): ?>
                                <tr>
                                    <td><?php echo $product['id']; ?></td>
                                    <td><?php echo $product['name']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo ($product['stock'] == 0) ? 'danger' : 'warning'; ?>">
                                            <?php echo $product['stock']; ?> left
                                        </span>
                                    </td>
                                    <td>
                                        <a href="manage_products.php?edit=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i> Update
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="text-center text-muted py-3">No low stock products found.</p>
                    <?php endif; ?>
                    <div class="text-center mt-3">
                        <a href="manage_products.php" class="btn btn-outline-success">Manage All Products</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Latest Orders -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Latest Orders</h6>
                </div>
                <div class="card-body">
                    <?php if (count($latest_orders) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($latest_orders as $order): ?>
                                <tr>
                                    <td><?php echo $order['id']; ?></td>
                                    <td><?php echo $order['customer_name']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                    <td><?php echo formatPrice($order['total_price']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            if ($order['status'] == 'Completed') echo 'success';
                                            else if ($order['status'] == 'Processing') echo 'primary';
                                            else echo 'secondary';
                                        ?>">
                                            <?php echo $order['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="text-center text-muted py-3">No orders found.</p>
                    <?php endif; ?>
                    <div class="text-center mt-3">
                        <a href="../orders.php" class="btn btn-outline-success">View All Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include admin footer
include '../includes/footer.php';
?>