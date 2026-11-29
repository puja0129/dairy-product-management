<?php
require_once __DIR__ . '/connect.php';
$currentUser = require_user($cn);
$user_id = (int)$currentUser['user_id'];
$cartItemQty = get_user_cart_count($cn, $user_id);
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>FreshDairy — Customer Portal</title>
      <meta name="description" content="Shop fresh dairy products online.">
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <link rel="stylesheet" href="css/style.css">
      <link rel="stylesheet" href="css/responsive.css">
      <link rel="icon" href="images/l3.png" type="image/png">
   </head>
   <body class="main-layout">
      <header class="site-header">
         <div class="container">
            <nav class="navbar navbar-expand-lg navbar-dark site-navbar">
               <a class="navbar-brand brand-lockup" href="r_home.php">
                  <span class="brand-logo-wrap"><img src="images/l3.png" alt="FreshDairy Logo"></span>
                  <span class="brand-title">
                     <strong>FreshDairy</strong>
                     <span>Customer Store</span>
                  </span>
               </a>
               <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#customerNavbar" aria-controls="customerNavbar" aria-expanded="false" aria-label="Toggle navigation">
                  <i class="fa fa-bars" aria-hidden="true"></i>
               </button>
               <div class="collapse navbar-collapse" id="customerNavbar">
                  <ul class="navbar-nav mx-lg-auto">
                     <li class="nav-item <?php echo is_nav_active(['r_home.php']); ?>">
                        <a class="nav-link" href="r_home.php">Home</a>
                     </li>
                     <li class="nav-item <?php echo is_nav_active(['r_about.php']); ?>">
                        <a class="nav-link" href="r_about.php">About</a>
                     </li>
                     <?php $navCats = fetch_active_categories($cn, 'name'); $activeNavPc = isset($_GET['pc_id']) ? (int)$_GET['pc_id'] : 0; ?>
                     <li class="nav-item dropdown <?php echo is_nav_active(['r_view_category.php', 'r_view_brand.php', 'r_view_product.php', 'r_view_product_detail.php']); ?>">
                        <a class="nav-link dropdown-toggle" href="#" id="customerProductsMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                           Dairy Products
                        </a>
                        <div class="dropdown-menu nav-dropdown-scroll" aria-labelledby="customerProductsMenu">
                           <a class="dropdown-item <?php echo (basename($_SERVER['PHP_SELF'] ?? '') === 'r_view_product.php' && $activeNavPc <= 0) ? 'active' : ''; ?>" href="r_view_product.php">All Products</a>
                           <a class="dropdown-item <?php echo is_nav_active(['r_view_category.php']); ?>" href="r_view_category.php">All Categories</a>
                           <a class="dropdown-item <?php echo is_nav_active(['r_view_brand.php']); ?>" href="r_view_brand.php">All Brands</a>
                           <?php if (!empty($navCats)): ?>
                              <div class="dropdown-divider"></div>
                              <h6 class="dropdown-header">Browse by Category</h6>
                              <?php foreach ($navCats as $nc): ?>
                                 <a class="dropdown-item d-flex justify-content-between align-items-center <?php echo ($activeNavPc === (int)$nc['pc_id']) ? 'active' : ''; ?>" href="r_view_product.php?pc_id=<?php echo (int)$nc['pc_id']; ?>">
                                    <span><?php echo e($nc['pc_name']); ?></span>
                                    <span class="nav-cat-count"><?php echo (int)$nc['product_count']; ?></span>
                                 </a>
                              <?php endforeach; ?>
                           <?php endif; ?>
                        </div>
                     </li>
                     <li class="nav-item <?php echo is_nav_active(['cart_view.php', 'payment.php']); ?>">
                        <a class="nav-link" href="cart_view.php">
                           My Cart <span class="nav-cart-badge"><?php echo $cartItemQty; ?></span>
                        </a>
                     </li>
                     <li class="nav-item <?php echo is_nav_active(['my_orders.php']); ?>">
                        <a class="nav-link" href="my_orders.php">My Orders</a>
                     </li>
                     <li class="nav-item <?php echo is_nav_active(['Feedback_master.php']); ?>">
                        <a class="nav-link" href="Feedback_master.php">Feedback</a>
                     </li>
                     <li class="nav-item <?php echo is_nav_active(['r_contact.php']); ?>">
                        <a class="nav-link" href="r_contact.php">Contact Us</a>
                     </li>
                  </ul>
                  <div class="nav-actions">
                     <span class="nav-user-chip"><i class="fa fa-user-circle" aria-hidden="true"></i> <?php echo e($currentUser['user_name']); ?></span>
                     <a class="nav-pill-btn nav-pill-outline" href="logout.php"><i class="fa fa-sign-out" aria-hidden="true"></i> Logout</a>
                  </div>
               </div>
            </nav>
         </div>
      </header>
      <main class="site-main">
