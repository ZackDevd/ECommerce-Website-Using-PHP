<?php
$page_title = 'Edit Product';
require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// 1. Check for ID
if (!isset($_GET['id'])) {
    header("Location: admin_products.php");
    exit;
}
$id = $_GET['id'];

// 2. Fetch Categories (for dropdown)
$cats = $pdo->query("SELECT * FROM categories")->fetchAll();

// 3. Fetch Current Product Data
$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "Product not found.";
    exit;
}

// --- HANDLE FORM SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $cat_id = $_POST['category_id'];
    
    // Default to keeping the old image
    $db_image_path = $product['image_url'];

    // --- CHECK IF A NEW IMAGE WAS UPLOADED ---
    // If the 'name' is not empty, it means the user selected a new file
    if (!empty($_FILES['image']['name'])) {
        
        $target_dir = "../public/images/";
        $file_ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $new_file_name = "product_" . time() . "." . $file_ext;
        $target_file = $target_dir . $new_file_name;
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($file_ext, $allowed)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                // Update the variable to the new path
                $db_image_path = "public/images/" . $new_file_name;
            } else {
                $error = "Failed to upload new image.";
            }
        } else {
            $error = "Invalid image format.";
        }
    }

    // --- UPDATE DATABASE ---
    if (!isset($error)) {
        try {
            $sql = "UPDATE products SET 
                    category_id = ?, 
                    name = ?, 
                    description = ?, 
                    price = ?, 
                    stock_quantity = ?, 
                    image_url = ? 
                    WHERE product_id = ?";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$cat_id, $name, $desc, $price, $stock, $db_image_path, $id]);
            
            echo "<script>alert('Product Updated Successfully!'); window.location.href='admin_products.php';</script>";
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<div class="admin-card" style="max-width: 600px; margin: 0 auto;">
    <h2>Edit Product: <?php echo htmlspecialchars($product['name']); ?></h2>
    
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required style="width:100%; padding:8px;">
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category_id" required style="width:100%; padding:8px;">
                <?php foreach ($cats as $c): ?>
                    <option value="<?php echo $c['category_id']; ?>" <?php if($c['category_id'] == $product['category_id']) echo 'selected'; ?>>
                        <?php echo $c['name']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" required style="width:100%; padding:8px;"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>

        <div style="display:flex; gap:15px;">
            <div class="form-group" style="flex:1;">
                <label>Price (₹)</label>
                <input type="number" name="price" step="0.01" value="<?php echo $product['price']; ?>" required style="width:100%; padding:8px;">
            </div>
            <div class="form-group" style="flex:1;">
                <label>Stock Quantity</label>
                <input type="number" name="stock" value="<?php echo $product['stock_quantity']; ?>" required style="width:100%; padding:8px;">
            </div>
        </div>

        <div class="form-group">
            <label>Current Image</label><br>
            <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" style="width:100px; border-radius:4px; border:1px solid #ccc; margin-bottom:10px;">
            
            <label>Change Image (Optional)</label>
            <input type="file" name="image" accept="image/*" style="width:100%;">
            <small style="color:#666;">Leave empty to keep the current image.</small>
        </div>

        <button type="submit" class="btn" style="width:100%; margin-top:10px;">Update Product</button>
    </form>
</div>

<?php require_once 'admin_footer.php'; ?>