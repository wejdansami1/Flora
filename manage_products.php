<?php
// Include admin header (with authentication check)
include 'includes/admin_header.php';

// Initialize variables
$edit_mode = false;
$product_id = 0;
$name = '';
$description = '';
$price = '';
$stock = '';
$category_id = '';
$picture = '';
$care_instructions = '';

// Get all categories for dropdown
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_query);
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add or update product
    if (isset($_POST['save_product'])) {
        // Get form data
        $name = sanitize($conn, $_POST['name']);
        $description = sanitize($conn, $_POST['description']);
        $price = (float)$_POST['price'];
        $stock = (int)$_POST['stock'];
        $category_id = (int)$_POST['category_id'];
        $picture = sanitize($conn, $_POST['picture']); // Firebase image URL
        $care_instructions = sanitize($conn, $_POST['care_instructions']);
        
        // Validate inputs
        if (empty($name) || empty($description) || empty($picture) || $price <= 0 || $stock < 0 || $category_id <= 0) {
            setFlashMessage('danger', 'Please fill in all required fields correctly.');
        } else {
            // Check if updating or adding
            if (isset($_POST['product_id']) && $_POST['product_id'] > 0) {
                // Update existing product
                $product_id = (int)$_POST['product_id'];
                $sql = "UPDATE products SET 
                        name = ?, 
                        description = ?, 
                        price = ?, 
                        stock = ?, 
                        category_id = ?, 
                        picture = ?, 
                        care_instructions = ? 
                        WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssdiissi", $name, $description, $price, $stock, $category_id, $picture, $care_instructions, $product_id);
                
                if ($stmt->execute()) {
                    setFlashMessage('success', 'Product updated successfully!');
                    // Reset form
                    $edit_mode = false;
                    $product_id = 0;
                    $name = '';
                    $description = '';
                    $price = '';
                    $stock = '';
                    $category_id = '';
                    $picture = '';
                    $care_instructions = '';
                } else {
                    setFlashMessage('danger', 'Error updating product: ' . $conn->error);
                }
            } else {
                // Add new product
                $sql = "INSERT INTO products (name, description, price, stock, category_id, picture, care_instructions) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssdiiss", $name, $description, $price, $stock, $category_id, $picture, $care_instructions);
                
                if ($stmt->execute()) {
                    setFlashMessage('success', 'Product added successfully!');
                    // Reset form
                    $name = '';
                    $description = '';
                    $price = '';
                    $stock = '';
                    $category_id = '';
                    $picture = '';
                    $care_instructions = '';
                } else {
                    setFlashMessage('danger', 'Error adding product: ' . $conn->error);
                }
            }
            
            // Redirect to refresh the page and prevent form resubmission
            header('Location: manage_products.php');
            exit();
        }
    }
    
    // Delete product
    if (isset($_POST['delete_product'])) {
        $product_id = (int)$_POST['product_id'];
        
        // Check if product is used in any orders
        $check_sql = "SELECT COUNT(*) as count FROM order_items WHERE product_id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $product_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        $order_count = $check_result->fetch_assoc()['count'];
        
        if ($order_count > 0) {
            setFlashMessage('warning', 'Cannot delete product as it is associated with orders. Consider updating the stock to 0 instead.');
        } else {
            // Delete the product
            $sql = "DELETE FROM products WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $product_id);
            
            if ($stmt->execute()) {
                setFlashMessage('success', 'Product deleted successfully!');
            } else {
                setFlashMessage('danger', 'Error deleting product: ' . $conn->error);
            }
        }
        
        // Redirect to refresh the page
        header('Location: manage_products.php');
        exit();
    }
}

// Check if edit mode
if (isset($_GET['edit']) && !empty($_GET['edit'])) {
    $edit_mode = true;
    $product_id = (int)$_GET['edit'];
    
    // Get product details
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $name = $product['name'];
        $description = $product['description'];
        $price = $product['price'];
        $stock = $product['stock'];
        $category_id = $product['category_id'];
        $picture = $product['picture'];
        $care_instructions = $product['care_instructions'];
    } else {
        setFlashMessage('danger', 'Product not found.');
        header('Location: manage_products.php');
        exit();
    }
}

// Get all products for listing
$search_term = isset($_GET['search']) ? $_GET['search'] : '';
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$products_sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";

// Add search condition if provided
if (!empty($search_term)) {
    $search_term = '%' . $search_term . '%';
    $products_sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
}

// Add category filter if provided
if ($category_filter > 0) {
    $products_sql .= " AND p.category_id = ?";
}

$products_sql .= " ORDER BY p.id DESC";

$stmt = $conn->prepare($products_sql);

// Bind parameters based on filters
if (!empty($search_term) && $category_filter > 0) {
    $stmt->bind_param("ssi", $search_term, $search_term, $category_filter);
} else if (!empty($search_term)) {
    $stmt->bind_param("ss", $search_term, $search_term);
} else if ($category_filter > 0) {
    $stmt->bind_param("i", $category_filter);
}

$stmt->execute();
$products_result = $stmt->get_result();
$products = [];
while ($row = $products_result->fetch_assoc()) {
    $products[] = $row;
}

$total_products = count($products);
?>

<!-- Page content -->
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?php echo $edit_mode ? 'Edit Product' : 'Manage Products'; ?></h1>
        
        <?php if (!$edit_mode): ?>
        <button class="btn btn-success" type="button" data-bs-toggle="collapse" data-bs-target="#addProductForm" aria-expanded="false" aria-controls="addProductForm">
            <i class="fas fa-plus me-2"></i> Add New Product
        </button>
        <?php endif; ?>
    </div>
    
    <!-- Add/Edit Product Form -->
    <div class="<?php echo $edit_mode ? '' : 'collapse'; ?>" id="addProductForm">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success"><?php echo $edit_mode ? 'Edit Product' : 'Add New Product'; ?></h6>
            </div>
            <div class="card-body">
                <form method="POST" class="needs-validation" novalidate>
                    <?php if ($edit_mode): ?>
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <?php endif; ?>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo $name; ?>" required>
                            <div class="invalid-feedback">
                                Please enter a product name.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="category_id" class="form-label">Category</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" <?php echo ($category_id == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo $category['name']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">
                                Please select a category.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="price" class="form-label">Price ($)</label>
                            <input type="number" class="form-control" id="price" name="price" value="<?php echo $price; ?>" step="0.01" min="0.01" required>
                            <div class="invalid-feedback">
                                Please enter a valid price.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="stock" class="form-label">Stock Quantity</label>
                            <input type="number" class="form-control" id="stock" name="stock" value="<?php echo $stock; ?>" min="0" required>
                            <div class="invalid-feedback">
                                Please enter a valid stock quantity.
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label for="picture" class="form-label">Image URL (Firebase)</label>
                            <input type="url" class="form-control" id="picture" name="picture" value="<?php echo $picture; ?>" required>
                            <div class="invalid-feedback">
                                Please enter a valid image URL.
                            </div>
                            <small class="text-muted">Enter the Firebase storage URL for the product image</small>
                        </div>
                        
                        <div class="col-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required><?php echo $description; ?></textarea>
                            <div class="invalid-feedback">
                                Please enter a product description.
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label for="care_instructions" class="form-label">Care Instructions</label>
                            <textarea class="form-control" id="care_instructions" name="care_instructions" rows="3"><?php echo $care_instructions; ?></textarea>
                        </div>
                        
                        <div class="col-12 mt-4">
                            <button type="submit" name="save_product" class="btn btn-success">
                                <i class="fas fa-save me-2"></i> <?php echo $edit_mode ? 'Update Product' : 'Add Product'; ?>
                            </button>
                            
                            <?php if ($edit_mode): ?>
                            <a href="manage_products.php" class="btn btn-outline-secondary ms-2">
                                <i class="fas fa-times me-2"></i> Cancel
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php if (!$edit_mode): ?>
    <!-- Search and Filter -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" placeholder="Search products..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <button class="btn btn-outline-success" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <select class="form-select" name="category" onchange="this.form.submit()">
                        <option value="0">All Categories</option>
                        <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" <?php echo ($category_filter == $category['id']) ? 'selected' : ''; ?>>
                            <?php echo $category['name']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <?php if (isset($_GET['search']) || isset($_GET['category'])): ?>
                    <a href="manage_products.php" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-sync-alt me-2"></i> Reset
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Products List -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">Products (<?php echo $total_products; ?>)</h6>
        </div>
        <div class="card-body">
            <?php if ($total_products > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="80">ID</th>
                            <th width="80">Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td>
                                <img src="<?php echo $product['picture']; ?>" alt="<?php echo $product['name']; ?>" class="img-thumbnail" width="50">
                            </td>
                            <td><?php echo $product['name']; ?></td>
                            <td><?php echo $product['category_name']; ?></td>
                            <td><?php echo formatPrice($product['price']); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    if ($product['stock'] == 0) echo 'danger';
                                    else if ($product['stock'] < 10) echo 'warning';
                                    else echo 'success';
                                ?>">
                                    <?php echo $product['stock']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="manage_products.php?edit=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" name="delete_product" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    
                                    <a href="../product_details.php?id=<?php echo $product['id']; ?>" target="_blank" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-4">
                <p class="text-muted">No products found.</p>
                <?php if (!empty($search_term) || $category_filter > 0): ?>
                <a href="manage_products.php" class="btn btn-outline-success mt-2">
                    <i class="fas fa-sync-alt me-2"></i> Clear Filters
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get the button and form elements
    const addButton = document.querySelector('[data-bs-toggle="collapse"]');
    const productForm = document.getElementById('addProductForm');
    
    // Add click event listener to the button
    if (addButton && productForm) {
        addButton.addEventListener('click', function() {
            // Toggle the collapse class
            productForm.classList.toggle('show');
        });
    }
});
</script>

<?php
// Include admin footer
include '../includes/footer.php';
?>