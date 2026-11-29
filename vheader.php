<?php
require_once __DIR__ . '/connect.php';
ensure_session();
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>FreshDairy — Dairy Products Store</title>
      <meta name="description" content="Fresh dairy products, milk, butter, cheese, ghee, ice cream, and milkshakes online.">
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <link rel="stylesheet" href="css/style.css">
      <link rel="stylesheet" href="css/responsive.css">
      <link rel="icon" href="images/l3.png" type="image/png">
   </head>
   <body class="main-layout">
      <header class="site-header">
         <div class="container">
            <nav class="navbar navbar-expand-lg navbar-dark site-navbar">
               <a class="navbar-brand brand-lockup" href="index.php">
                  <span class="brand-logo-wrap"><img src="images/l3.png" alt="FreshDairy Logo"></span>
                  <span class="brand-title">
                     <strong>FreshDairy</strong>
                     <span>Quality Dairy Store</span>
                  </span>
               </a>
               <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#visitorNavbar" aria-controls="visitorNavbar" aria-expanded="false" aria-label="Toggle navigation">
                  <i class="fa fa-bars" aria-hidden="true"></i>
               </button>
               <div class="collapse navbar-collapse" id="visitorNavbar">
                  <ul class="navbar-nav mx-lg-auto">
                     <li class="nav-item <?php echo is_nav_active(['index.php']); ?>">
                        <a class="nav-link" href="index.php">Home</a>
                     </li>
                     <li class="nav-item <?php echo is_nav_active(['v_about.php']); ?>">
                        <a class="nav-link" href="v_about.php">About</a>
                     </li>
                     <?php $navCats = fetch_active_categories($cn, 'name'); $activeNavPc = isset($_GET['pc_id']) ? (int)$_GET['pc_id'] : 0; ?>
                     <li class="nav-item dropdown <?php echo is_nav_active(['v_view_category.php', 'v_view_brand.php', 'v_view_product.php', 'v_view_product_detail.php']); ?>">
                        <a class="nav-link dropdown-toggle" href="#" id="visitorProductsMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                           Dairy Products
                        </a>
                        <div class="dropdown-menu nav-dropdown-scroll" aria-labelledby="visitorProductsMenu">
                           <a class="dropdown-item <?php echo (basename($_SERVER['PHP_SELF'] ?? '') === 'v_view_product.php' && $activeNavPc <= 0) ? 'active' : ''; ?>" href="v_view_product.php">All Products</a>
                           <a class="dropdown-item <?php echo is_nav_active(['v_view_category.php']); ?>" href="v_view_category.php">All Categories</a>
                           <a class="dropdown-item <?php echo is_nav_active(['v_view_brand.php']); ?>" href="v_view_brand.php">All Brands</a>
                           <?php if (!empty($navCats)): ?>
                              <div class="dropdown-divider"></div>
                              <h6 class="dropdown-header">Browse by Category</h6>
                              <?php foreach ($navCats as $nc): ?>
                                 <a class="dropdown-item d-flex justify-content-between align-items-center <?php echo ($activeNavPc === (int)$nc['pc_id']) ? 'active' : ''; ?>" href="v_view_product.php?pc_id=<?php echo (int)$nc['pc_id']; ?>">
                                    <span><?php echo e($nc['pc_name']); ?></span>
                                    <span class="nav-cat-count"><?php echo (int)$nc['product_count']; ?></span>
                                 </a>
                              <?php endforeach; ?>
                           <?php endif; ?>
                        </div>
                     </li>
                     <li class="nav-item <?php echo is_nav_active(['v_contact.php']); ?>">
                        <a class="nav-link" href="v_contact.php">Contact Us</a>
                     </li>
                  </ul>
                  <div class="nav-actions">
                     <a class="nav-pill-btn nav-pill-outline" href="user_master.php">Register</a>
                     <a class="nav-pill-btn nav-pill-primary" href="login.php">Login</a>
                  </div>
               </div>
            </nav>
         </div>
      </header>
      <main class="site-main">
