<?php
$page_title = 'Add Product';
require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// Fetch categories for the dropdown
$cats = $pdo->query("SELECT * FROM categories")->fetchAll();

// --- HANDLE FORM SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $cat_id = $_POST['category_id'];

    // --- IMAGE UPLOAD LOGIC ---
    $target_dir = "../public/images/";
    
    // Create a unique name so images don't overwrite each other (e.g., product_163404.jpg)
    $file_ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $new_file_name = "product_" . time() . "." . $file_ext;
    $target_file = $target_dir . $new_file_name;
    $db_image_path = "public/images/" . $new_file_name; // Path to save in DB

    // Validate file type
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($file_ext, $allowed)) {
        $error = "Invalid image format. Only JPG, PNG, WEBP allowed.";
    } else {
        // Move the file from temporary storage to our folder
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            
            // Insert into Database
            try {
                $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, stock_quantity, image_url) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$cat_id, $name, $desc, $price, $stock, $db_image_path]);
                
                echo "<script>alert('Product Added Successfully!'); window.location.href='admin_products.php';</script>";
            } catch (PDOException $e) {
                $error = "Database Error: " . $e->getMessage();
            }

        } else {
            $error = "Failed to upload image.";
        }
    }
}
?>

<div class="admin-card" style="max-width: 600px; margin: 0 auto;">
    <h2>Add New Product</h2>
    
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" required style="width:100%; padding:8px;">
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category_id" required style="width:100%; padding:8px;">
                <?php foreach ($cats as $c): ?>
                    <option value="<?php echo $c['category_id']; ?>"><?php echo $c['name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" required style="width:100%; padding:8px;"></textarea>
        </div>

        <div style="display:flex; gap:15px;">
            <div class="form-group" style="flex:1;">
                <label>Price (₹)</label>
                <input type="number" name="price" step="0.01" required style="width:100%; padding:8px;">
            </div>
            <div class="form-group" style="flex:1;">
                <label>Stock Quantity</label>
                <input type="number" name="stock" required style="width:100%; padding:8px;">
            </div>
        </div>

        <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="image" required accept="image/*" style="width:100%;">
        </div>

        <button type="submit" class="btn" style="width:100%; margin-top:10px;">Save Product</button>
    </form>
</div>

<?php require_once 'admin_footer.php'; ?>