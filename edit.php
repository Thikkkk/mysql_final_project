<?php 
include 'db.php'; 

$type = $_GET['type'] ?? '';
$id = intval($_GET['id'] ?? 0);

if ($type == 'category') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
        mysqli_query($conn, "UPDATE category SET category_name='$category_name' WHERE category_id=$id");
        header("Location: category.php");
        exit();
    }
    $res = mysqli_query($conn, "SELECT * FROM category WHERE category_id = $id");
    $data = mysqli_fetch_assoc($res);

} elseif ($type == 'product') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
        $category_id = intval($_POST['category_id']);
        $price = floatval($_POST['price']);
        $stock = intval($_POST['stock']);

        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
            $target_dir = "uploads/";
            $target_file = $target_dir . time() . "_" . basename($_FILES["product_image"]["name"]);
            if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                mysqli_query($conn, "UPDATE product SET category_id=$category_id, product_name='$product_name', price=$price, stock=$stock, image_path='$target_file' WHERE product_id=$id");
            }
        } else {
            mysqli_query($conn, "UPDATE product SET category_id=$category_id, product_name='$product_name', price=$price, stock=$stock WHERE product_id=$id");
        }
        header("Location: category.php");
        exit();
    }
    $res = mysqli_query($conn, "SELECT * FROM product WHERE product_id = $id");
    $data = mysqli_fetch_assoc($res);
    $categories = mysqli_query($conn, "SELECT * FROM category");
} else {
    header("Location: category.php");
    exit();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <div class="card shadow-sm mx-auto mt-4" style="max-width: 600px;">
            <div class="card-header bg-light py-3">
                <h5 class="card-title mb-0 text-warning">Edit <?php echo ucfirst($type); ?></h5>
            </div>
            <div class="card-body p-4">
                <form action="edit.php?type=<?php echo $type; ?>&id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
                    
                    <?php if ($type == 'category'): ?>
                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="category_name" class="form-control" value="<?php echo htmlspecialchars($data['category_name']); ?>" required>
                        </div>
                    <?php else: ?>
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="product_name" class="form-control" value="<?php echo htmlspecialchars($data['product_name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $data['price']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">In Stock</label>
                            <input type="number" name="stock" class="form-control" value="<?php echo $data['stock']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select" required>
                                <?php while($row = mysqli_fetch_assoc($categories)): ?>
                                    <option value="<?php echo $row['category_id']; ?>" <?php echo ($row['category_id'] == $data['category_id']) ? 'selected' : ''; ?>>
                                        <?php echo $row['category_name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Change Image (Leave blank to keep current)</label>
                            <input type="file" name="product_image" class="form-control">
                        </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <a href="category.php" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>