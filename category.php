<?php 
include 'db.php'; 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);

    $query = "INSERT INTO category (category_name) VALUES ('$category_name')";
    if (mysqli_query($conn, $query)) {
        header("Location: category.php");
        exit();
    }
}
$categories = mysqli_query($conn, "SELECT * FROM category");
$products = mysqli_query($conn, "SELECT product.*, category.category_name FROM product JOIN category ON product.category_id = category.category_id");
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Market management - Categories & Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <div class="card shadow-sm mx-auto mb-5" style="max-width: 600px;">
            <div class="card-header bg-light py-3">
                <h5 class="card-title mb-0 text-primary">Add Category</h5>
            </div>
            <div class="card-body p-4">
                <form action="category.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="category_name" class="form-control" required>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Submit Category</button>
                        <a href="product.php" class="btn btn-outline-secondary">Go to Add Product</a>
                    </div>
                </form>
            </div>
        </div>

        <hr class="my-5">

        <h3 class="mb-4 text-secondary">Market Management</h3>

        <div class="card shadow-sm mb-5">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Categories List</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Category ID</th>
                            <th>Category Name</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($categories) == 0): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">No categories available.</td></tr>
                        <?php else: ?>
                            <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                            <tr>
                                <td>#<?php echo $cat['category_id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($cat['category_name']); ?></strong></td>
                                <td class="text-end text-nowrap">
                                    <a href="edit.php?type=category&id=<?php echo $cat['category_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="delete.php?type=category&id=<?php echo $cat['category_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Warning: Deleting this category will remove all linked products!');">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Products List</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($products) == 0): ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">No products available.</td></tr>
                        <?php else: ?>
                            <?php while($prod = mysqli_fetch_assoc($products)): ?>
                            <tr>
                                <td>
                                    <img src="<?php echo !empty($prod['image_path']) ? $prod['image_path'] : 'https://placehold.co/50x50'; ?>" style="width:50px; height:50px; object-fit:cover; border-radius:5px;">
                                </td>
                                <td><strong><?php echo htmlspecialchars($prod['product_name']); ?></strong></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($prod['category_name']); ?></span></td>
                                <td>$<?php echo number_format($prod['price'], 2); ?></td>
                                <td><?php echo $prod['stock']; ?> pcs</td>
                                <td class="text-end text-nowrap">
                                    <a href="edit.php?type=product&id=<?php echo $prod['product_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="delete.php?type=product&id=<?php echo $prod['product_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product entry?');">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>