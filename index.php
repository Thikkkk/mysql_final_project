<?php include 'db.php'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Market management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <?php
        
        $category_query = mysqli_query($conn, "SELECT * FROM category");
        
        if (mysqli_num_rows($category_query) == 0) {
            echo "<div class='alert alert-info mt-4'>No categories or items found. Head over to the menu links to create some!</div>";
        }

        while ($cat = mysqli_fetch_assoc($category_query)) {
            $cat_id = $cat['category_id'];
            ?>
            <div class="card shadow-sm mx-auto my-4" style="max-width: 1200px;">
                <div class="card-header bg-light py-3 d-flex align-items-center gap-2">
                    <?php if(!empty($cat['image_path'])): ?>
                        <img src="<?php echo $cat['image_path']; ?>" style="height: 30px; width: 30px; object-fit: cover; border-radius: 50%;">
                    <?php endif; ?>
                    <h5 class="card-title mb-0 text-primary"><?php echo htmlspecialchars($cat['category_name']); ?></h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        
                        <?php
                        $product_query = mysqli_query($conn, "SELECT * FROM product WHERE category_id = $cat_id");
                        
                        if(mysqli_num_rows($product_query) == 0) {
                            echo "<div class='col-12 text-muted italic'>No active inventory listed in this category section yet.</div>";
                        }

                        while ($prod = mysqli_fetch_assoc($product_query)) {
                            ?>
                            <div class="col-md-3">
                                <div class="card h-100 shadow-sm">
                                    <img src="<?php echo !empty($prod['image_path']) ? $prod['image_path'] : 'https://placehold.co/300x200?text=No+Image'; ?>" 
                                         class="card-img-top" 
                                         style="height: 180px; object-fit: cover;" 
                                         alt="<?php echo htmlspecialchars($prod['product_name']); ?>">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title"><?php echo htmlspecialchars($prod['product_name']); ?></h5>
                                        <p class="card-text text-success fw-bold mb-1">$<?php echo number_format($prod['price'], 2); ?></p>
                                        <p class="card-text text-muted small">Stock quantity: <?php echo $prod['stock']; ?> pcs</p> 
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>

                    </div> 
                </div>
            </div>
            <?php
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>