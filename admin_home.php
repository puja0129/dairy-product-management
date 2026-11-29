<?php include("aheader.php");?>
<?php
$catCount = 0;
$brandCount = 0;
$prodCount = 0;
$activeProdCount = 0;
$expiredProdCount = 0;
$expiringSoonCount = 0;
$orderCount = 0;
$orderRevenue = 0;
$userCount = 0;
$fbCount = 0;

if ($r = mysqli_query($cn, "SELECT count(*) FROM product_category")) {
    $catCount = (int)(mysqli_fetch_array($r)[0] ?? 0);
}
if ($r = mysqli_query($cn, "SELECT count(*) FROM product_brand")) {
    $brandCount = (int)(mysqli_fetch_array($r)[0] ?? 0);
}
if ($r = mysqli_query($cn, "SELECT count(*) FROM product_master")) {
    $prodCount = (int)(mysqli_fetch_array($r)[0] ?? 0);
}
if ($r = mysqli_query($cn, "SELECT count(*) FROM product_master WHERE " . active_product_sql_condition('product_master'))) {
    $activeProdCount = (int)(mysqli_fetch_array($r)[0] ?? 0);
}
$expiredProdCount = max(0, $prodCount - $activeProdCount);
if ($r = mysqli_query($cn, "SELECT count(*) FROM product_master WHERE p_expdate >= CURDATE() AND p_expdate <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)")) {
    $expiringSoonCount = (int)(mysqli_fetch_array($r)[0] ?? 0);
}
if ($r = mysqli_query($cn, "SELECT count(*), COALESCE(SUM(CAST(total_amount AS UNSIGNED)), 0) FROM order_master")) {
    $ordAgg = mysqli_fetch_array($r);
    $orderCount = (int)($ordAgg[0] ?? 0);
    $orderRevenue = (int)($ordAgg[1] ?? 0);
}
if ($r = mysqli_query($cn, "SELECT count(*) FROM user_master")) {
    $userCount = (int)(mysqli_fetch_array($r)[0] ?? 0);
}
if ($r = mysqli_query($cn, "SELECT count(*) FROM feedback_master")) {
    $fbCount = (int)(mysqli_fetch_array($r)[0] ?? 0);
}

$topCats = fetch_active_categories($cn, 'popular', 5);
$maxCatProds = 1;
foreach ($topCats as $tc) {
    if ((int)$tc['product_count'] > $maxCatProds) {
        $maxCatProds = (int)$tc['product_count'];
    }
}

$expiringSoonList = [];
if ($r = mysqli_query($cn, "SELECT p_id, p_name, p_expdate FROM product_master WHERE p_expdate >= CURDATE() AND p_expdate <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) ORDER BY p_expdate ASC, p_id ASC LIMIT 4")) {
    while ($row = mysqli_fetch_assoc($r)) {
        $expiringSoonList[] = $row;
    }
}
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb">Admin Panel / Overview</div>
      <h1>Admin Dashboard</h1>
      <p>Monitor catalog health, expiry dates, customer orders, and feedback in one place.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <div class="row">
         <div class="col-lg-3 col-sm-6 mb-4">
            <a href="product_category_view.php" class="stat-card">
               <div>
                  <div class="stat-card-label">Categories</div>
                  <div class="stat-card-value"><?php echo $catCount; ?></div>
                  <span class="stat-card-sub">Catalog groups</span>
               </div>
               <span class="stat-card-icon stat-icon-cat"><i class="fa fa-th-large" aria-hidden="true"></i></span>
            </a>
         </div>
         <div class="col-lg-3 col-sm-6 mb-4">
            <a href="Product_Brand_view.php" class="stat-card">
               <div>
                  <div class="stat-card-label">Brands</div>
                  <div class="stat-card-value"><?php echo $brandCount; ?></div>
                  <span class="stat-card-sub">Partner dairies</span>
               </div>
               <span class="stat-card-icon stat-icon-brand"><i class="fa fa-tags" aria-hidden="true"></i></span>
            </a>
         </div>
         <div class="col-lg-3 col-sm-6 mb-4">
            <a href="product_master_view.php" class="stat-card stat-card-gold">
               <div>
                  <div class="stat-card-label">Products</div>
                  <div class="stat-card-value"><?php echo $prodCount; ?></div>
                  <span class="stat-card-sub"><?php echo $activeProdCount; ?> active &middot; <?php echo $expiredProdCount; ?> expired</span>
               </div>
               <span class="stat-card-icon stat-icon-prod"><i class="fa fa-cubes" aria-hidden="true"></i></span>
            </a>
         </div>
         <div class="col-lg-3 col-sm-6 mb-4">
            <a href="order_master_view.php" class="stat-card stat-card-gold">
               <div>
                  <div class="stat-card-label">Orders</div>
                  <div class="stat-card-value"><?php echo $orderCount; ?></div>
                  <span class="stat-card-sub">Recorded: ₹<?php echo number_format($orderRevenue); ?></span>
               </div>
               <span class="stat-card-icon stat-icon-order"><i class="fa fa-shopping-bag" aria-hidden="true"></i></span>
            </a>
         </div>
      </div>

      <div class="surface-card mb-4">
         <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap:12px;">
            <div>
               <h2 style="font-size:1.15rem;">Quick Actions</h2>
               <p class="text-muted mb-0" style="font-size:0.86rem;">
                  Registered Users: <strong><?php echo $userCount; ?></strong> &middot;
                  Feedback Entries: <strong><?php echo $fbCount; ?></strong> &middot;
                  Expiring Within 7 Days: <strong><?php echo $expiringSoonCount; ?></strong>
               </p>
            </div>
            <div class="d-flex flex-wrap" style="gap:8px;">
               <a href="product_Category.php" class="btn-dairy-outline btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> Add Category</a>
               <a href="Product_Brand.php" class="btn-dairy-outline btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> Add Brand</a>
               <a href="Product_Master.php" class="btn-dairy btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> Add Product</a>
            </div>
         </div>
      </div>

      <div class="row mb-4">
         <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="surface-card h-100">
               <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom:1px solid var(--dairy-border);">
                  <h3 style="font-size:1.1rem;">Top Categories (Active Stock)</h3>
                  <a href="product_category_view.php" class="btn-dairy-outline btn-sm">Categories</a>
               </div>
               <?php if (!empty($topCats)): ?>
                  <div class="admin-chart-list">
                     <?php foreach ($topCats as $idx => $tc):
                        $pct = max(8, (int)round(((int)$tc['product_count'] / $maxCatProds) * 100));
                        $isGold = ($idx === 0);
                     ?>
                        <div>
                           <div class="admin-chart-item-head">
                              <strong><?php echo e($tc['pc_name']); ?></strong>
                              <span class="text-muted"><?php echo (int)$tc['product_count']; ?> active product(s)</span>
                           </div>
                           <div class="admin-chart-track">
                              <div class="admin-chart-fill <?php echo $isGold ? 'gold' : ''; ?>" style="width:<?php echo $pct; ?>%;"></div>
                           </div>
                        </div>
                     <?php endforeach; ?>
                  </div>
               <?php else: ?>
                  <p class="text-muted mb-0">No active category items available.</p>
               <?php endif; ?>
            </div>
         </div>

         <div class="col-lg-6">
            <div class="surface-card h-100">
               <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom:1px solid var(--dairy-border);">
                  <div>
                     <h3 style="font-size:1.1rem;">Expiry Date Monitor</h3>
                     <small class="text-muted">Products expiring within 7 days of <?php echo e(get_db_today($cn)); ?></small>
                  </div>
                  <a href="product_master_view.php" class="btn-dairy-outline btn-sm">Manage All</a>
               </div>
               <div class="d-flex flex-wrap mb-3" style="gap:8px;">
                  <span class="badge badge-success px-2 py-1">Active: <?php echo $activeProdCount; ?></span>
                  <span class="badge badge-warning px-2 py-1">Expiring (&le;7d): <?php echo $expiringSoonCount; ?></span>
                  <span class="badge badge-danger px-2 py-1">Expired (Unavailable): <?php echo $expiredProdCount; ?></span>
               </div>
               <?php if (!empty($expiringSoonList)): ?>
                  <?php foreach ($expiringSoonList as $expIt): ?>
                     <div class="admin-expiry-row">
                        <div>
                           <strong><?php echo e($expIt['p_name']); ?></strong>
                           <div class="text-muted" style="font-size:0.78rem;">Expires: <?php echo e($expIt['p_expdate']); ?></div>
                        </div>
                        <a href="product_master_edit.php?p_id=<?php echo (int)$expIt['p_id']; ?>" class="btn btn-sm btn-success">Update</a>
                     </div>
                  <?php endforeach; ?>
               <?php else: ?>
                  <p class="text-muted mb-0">No active products are expiring within the next 7 days.</p>
               <?php endif; ?>
            </div>
         </div>
      </div>

      <div class="row">
         <div class="col-lg-7 mb-4 mb-lg-0">
            <div class="table-card h-100">
               <div class="table-card-header">
                  <h3>Recent Orders</h3>
                  <a href="order_master_view.php" class="btn-dairy-outline btn-sm">View All</a>
               </div>
               <div class="table-responsive">
                  <table class="table dairy-table">
                     <thead>
                        <tr>
                           <th>ID</th>
                           <th>Customer</th>
                           <th>Product</th>
                           <th>Qty</th>
                           <th>Amount</th>
                           <th>Date</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                           $ordRes = mysqli_query(
                               $cn,
                               "SELECT o.order_id, o.order_qty, o.total_amount, o.order_date, u.user_name, p.p_name
                                FROM order_master o
                                LEFT JOIN user_master u ON o.user_id = u.user_id
                                LEFT JOIN product_master p ON o.p_id = p.p_id
                                ORDER BY o.order_id DESC LIMIT 5"
                           );
                           $hasOrders = false;
                           while ($ordRes && ($ordRow = mysqli_fetch_assoc($ordRes))) {
                               $hasOrders = true;
                        ?>
                           <tr>
                              <td>#<?php echo (int)$ordRow['order_id']; ?></td>
                              <td><?php echo e($ordRow['user_name'] ?? 'N/A'); ?></td>
                              <td><?php echo e($ordRow['p_name'] ?? 'N/A'); ?></td>
                              <td><?php echo e($ordRow['order_qty']); ?></td>
                              <td><strong>₹<?php echo e($ordRow['total_amount']); ?></strong></td>
                              <td><?php echo e($ordRow['order_date']); ?></td>
                           </tr>
                        <?php } if (!$hasOrders): ?>
                           <tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr>
                        <?php endif; ?>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>

         <div class="col-lg-5">
            <div class="table-card h-100">
               <div class="table-card-header">
                  <h3>Recent Feedback</h3>
                  <a href="feedback_master_view.php" class="btn-dairy-outline btn-sm">View All</a>
               </div>
               <div class="table-responsive">
                  <table class="table dairy-table">
                     <thead>
                        <tr>
                           <th>User</th>
                           <th>Message</th>
                           <th>Date</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                           $fbRes = mysqli_query(
                               $cn,
                               "SELECT f.feedback_message, f.feedback_date, u.user_name
                                FROM feedback_master f
                                LEFT JOIN user_master u ON f.user_id = u.user_id
                                ORDER BY f.feedback_id DESC LIMIT 5"
                           );
                           $hasFb = false;
                           while ($fbRes && ($fbRow = mysqli_fetch_assoc($fbRes))) {
                               $hasFb = true;
                        ?>
                           <tr>
                              <td><strong><?php echo e($fbRow['user_name'] ?? 'User not found'); ?></strong></td>
                              <td><?php echo e(truncate_text((string)$fbRow['feedback_message'], 55)); ?></td>
                              <td style="white-space:nowrap;"><?php echo e($fbRow['feedback_date']); ?></td>
                           </tr>
                        <?php } if (!$hasFb): ?>
                           <tr><td colspan="3" class="text-center text-muted py-4">No feedback yet.</td></tr>
                        <?php endif; ?>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php"); ?>
