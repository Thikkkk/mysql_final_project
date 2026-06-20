<?php
$current_page = basename($_SERVER['SCRIPT_NAME']);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap Sidebar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="style.css">
  </head>
  <body>

    <aside class="sidebar">
        <header class="sidebar-header">
            <span class="brand-name">CAT Market</span>
        </header>
        
        <ul class="menu-list">
            <li class="menu-item">
                <a href="index.php" class="menu-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                    <span class="material-symbols-rounded">dashboard</span>
                    <span class="menu-label">Home Page</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="category.php" class="menu-link <?php echo ($current_page == 'category.php' || $current_page == 'edit.php') ? 'active' : ''; ?>">
                    <span class="material-symbols-rounded">category</span>
                    <span class="menu-label">Add Category</span>
                </a>
            </li>
        </ul>

    </aside>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>