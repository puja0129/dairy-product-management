<?php
require_once __DIR__ . '/connect.php';
require_admin();
$isAdminLayout = true;

$adminNavGroups = [
    'Overview' => [
        ['label' => 'Dashboard', 'href' => 'admin_home.php', 'icon' => 'fa-home', 'pages' => ['admin_home.php']],
    ],
    'Catalog & Inventory' => [
        ['label' => 'All Products', 'href' => 'product_master_view.php', 'icon' => 'fa-cubes', 'pages' => ['product_master_view.php', 'product_master_edit.php']],
        ['label' => 'Add Product', 'href' => 'Product_Master.php', 'icon' => 'fa-plus-circle', 'pages' => ['Product_Master.php']],
        ['label' => 'Categories', 'href' => 'product_category_view.php', 'icon' => 'fa-th-large', 'pages' => ['product_category_view.php', 'product_category_edit.php']],
        ['label' => 'Add Category', 'href' => 'product_Category.php', 'icon' => 'fa-folder-o', 'pages' => ['product_Category.php']],
        ['label' => 'Brands', 'href' => 'Product_Brand_view.php', 'icon' => 'fa-tags', 'pages' => ['Product_Brand_view.php', 'product_brand_edit.php']],
        ['label' => 'Add Brand', 'href' => 'Product_Brand.php', 'icon' => 'fa-bookmark-o', 'pages' => ['Product_Brand.php']],
    ],
    'Orders & Users' => [
        ['label' => 'Orders', 'href' => 'order_master_view.php', 'icon' => 'fa-shopping-bag', 'pages' => ['order_master_view.php']],
        ['label' => 'Users', 'href' => 'user_master_view.php', 'icon' => 'fa-users', 'pages' => ['user_master_view.php']],
        ['label' => 'Feedback', 'href' => 'feedback_master_view.php', 'icon' => 'fa-comments-o', 'pages' => ['feedback_master_view.php']],
    ],
];

$adminTitleMap = [
    'admin_home.php' => 'Dashboard Overview',
    'product_master_view.php' => 'Products & Expiry Management',
    'product_master.php' => 'Add New Product',
    'product_master_edit.php' => 'Edit Product Details',
    'product_category_view.php' => 'Category Management',
    'product_category.php' => 'Add Category',
    'product_category_edit.php' => 'Edit Category',
    'product_brand_view.php' => 'Brand Management',
    'product_brand.php' => 'Add Brand',
    'product_brand_edit.php' => 'Edit Brand',
    'order_master_view.php' => 'Customer Orders',
    'user_master_view.php' => 'Customer Accounts',
    'feedback_master_view.php' => 'Customer Feedback',
];
$currentAdminFile = strtolower(basename((string)($_SERVER['PHP_SELF'] ?? '')));
$currentAdminTitle = $adminTitleMap[$currentAdminFile] ?? 'Admin Console';
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>FreshDairy — Admin Panel</title>
      <meta name="description" content="Admin management panel for FreshDairy.">
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <link rel="stylesheet" href="css/style.css">
      <link rel="stylesheet" href="css/responsive.css">
      <link rel="icon" href="images/l3.png" type="image/png">
   </head>
   <body class="main-layout admin-body">
      <div class="admin-shell">
         <aside class="admin-sidebar" id="adminSidebar" aria-label="Admin sidebar navigation">
            <div class="admin-sidebar-header">
               <a class="brand-lockup" href="admin_home.php">
                  <span class="brand-logo-wrap"><img src="images/l3.png" alt="FreshDairy Logo"></span>
                  <span class="brand-title">
                     <strong>FreshDairy</strong>
                     <span>Admin Console</span>
                  </span>
               </a>
               <button type="button" class="admin-sidebar-close" id="adminSidebarClose" aria-label="Close sidebar">
                  <i class="fa fa-times" aria-hidden="true"></i>
               </button>
            </div>

            <nav class="admin-sidebar-nav" aria-label="Primary admin sections">
               <?php foreach ($adminNavGroups as $groupName => $items): ?>
                  <div class="admin-nav-group-label"><?php echo e($groupName); ?></div>
                  <ul class="admin-nav-list">
                     <?php foreach ($items as $item): ?>
                        <?php $activeCls = is_nav_active($item['pages']); ?>
                        <li>
                           <a class="admin-nav-link <?php echo $activeCls; ?>" href="<?php echo e($item['href']); ?>">
                              <i class="fa <?php echo e($item['icon']); ?>" aria-hidden="true"></i>
                              <span><?php echo e($item['label']); ?></span>
                           </a>
                        </li>
                     <?php endforeach; ?>
                  </ul>
               <?php endforeach; ?>
            </nav>

            <div class="admin-sidebar-footer">
               <a class="admin-nav-link" href="index.php">
                  <i class="fa fa-external-link" aria-hidden="true"></i>
                  <span>Storefront</span>
               </a>
               <a class="admin-nav-link" href="logout.php">
                  <i class="fa fa-sign-out" aria-hidden="true"></i>
                  <span>Logout</span>
               </a>
            </div>
         </aside>

         <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>

         <div class="admin-workspace">
            <header class="admin-topbar">
               <div class="admin-topbar-left">
                  <button type="button" class="admin-topbar-toggle" id="adminSidebarToggle" aria-label="Toggle admin sidebar" aria-controls="adminSidebar" aria-expanded="false">
                     <i class="fa fa-bars" aria-hidden="true"></i>
                  </button>
                  <span class="admin-topbar-title"><?php echo e($currentAdminTitle); ?></span>
                  <span class="admin-topbar-badge d-none d-md-inline-block">Dairy Management</span>
               </div>
               <div class="admin-topbar-actions">
                  <a href="Product_Master.php" class="btn-dairy btn-sm d-none d-sm-inline-flex"><i class="fa fa-plus" aria-hidden="true"></i> Add Product</a>
                  <span class="admin-user-pill"><i class="fa fa-shield" aria-hidden="true"></i> <?php echo e($_SESSION['username'] ?? 'Admin'); ?></span>
                  <a class="btn-dairy-outline btn-sm" href="logout.php"><i class="fa fa-sign-out" aria-hidden="true"></i> Logout</a>
               </div>
            </header>
            <main class="site-main admin-main">
