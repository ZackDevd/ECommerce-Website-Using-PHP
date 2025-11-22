<?php
$page_title = 'Manage Products';
require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// Fetch products with their category names
$sql = "SELECT products.*, categories.name as category_name 
        FROM products 
        JOIN categories ON products.category_id = categories.category_id 
        ORDER BY products.product_id DESC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll();
?>

<div class="admin-card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Products</h2>
        <a href="admin_add_product.php" class="btn-small"> + Add New Product</a>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td>
                        <img src="../<?php echo htmlspecialchars($p['image_url']); ?>" style="width:50px; height:50px; object-fit:cover; border-radius:4px; border:1px solid #ddd;">
                    </td>
                    <td><?php echo htmlspecialchars($p['name']); ?></td>
                    <td><?php echo htmlspecialchars($p['category_name']); ?></td>
                    <td>₹<?php echo htmlspecialchars($p['price']); ?></td>
                    <td>
                        <?php if($p['stock_quantity'] < 5): ?>
                            <span style="color:red; font-weight:bold;"><?php echo $p['stock_quantity']; ?> (Low)</span>
                        <?php else: ?>
                            <?php echo $p['stock_quantity']; ?>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="admin_edit_product.php?id=<?php echo $p['product_id']; ?>" style="color:#1565C0; text-decoration:none; margin-right:10px;">Edit</a>
                        
                        <a href="admin_delete_product.php?id=<?php echo $p['product_id']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this product?');" 
                           style="color:#C62828; text-decoration:none;">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'admin_footer.php'; ?>