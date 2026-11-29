<?php include("rheader.php"); ?>
<?php
$selectedOrderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$selectedOrder = null;
$orderAccessError = '';

if ($selectedOrderId > 0) {
    $dStmt = mysqli_prepare(
        $cn,
        'SELECT o.order_id, o.p_id, o.order_qty, o.total_amount, o.order_date,
                p.p_name, p.p_price, p.prod_photo, p.p_mfgdate, p.p_expdate,
                c.pc_name, b.pb_name
         FROM order_master o
         LEFT JOIN product_master p ON o.p_id = p.p_id
         LEFT JOIN product_category c ON p.pc_id = c.pc_id
         LEFT JOIN product_brand b ON p.pb_id = b.pb_id
         WHERE o.order_id = ? AND o.user_id = ?
         LIMIT 1'
    );
    if ($dStmt) {
        mysqli_stmt_bind_param($dStmt, 'ii', $selectedOrderId, $user_id);
        mysqli_stmt_execute($dStmt);
        $dRes = mysqli_stmt_get_result($dStmt);
        $selectedOrder = $dRes ? mysqli_fetch_assoc($dRes) : null;
        mysqli_stmt_close($dStmt);
    }
    if (!$selectedOrder) {
        $orderAccessError = 'Order not found or you do not have permission to view it.';
    }
}

$orders = [];
$stmt = mysqli_prepare(
    $cn,
    'SELECT o.order_id, o.p_id, o.order_qty, o.total_amount, o.order_date,
            p.p_name, p.prod_photo, c.pc_name, b.pb_name
     FROM order_master o
     LEFT JOIN product_master p ON o.p_id = p.p_id
     LEFT JOIN product_category c ON p.pc_id = c.pc_id
     LEFT JOIN product_brand b ON p.pb_id = b.pb_id
     WHERE o.user_id = ?
     ORDER BY o.order_id DESC'
);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($res && ($row = mysqli_fetch_assoc($res))) {
        $orders[] = $row;
    }
    mysqli_stmt_close($stmt);
}
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="r_home.php">Home</a> / My Orders</div>
      <h1>My Orders</h1>
      <p>Track all orders placed under your account and view order details.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <?php if ($orderAccessError !== ''): ?>
         <div class="alert alert-danger" role="alert"><?php echo e($orderAccessError); ?></div>
      <?php endif; ?>

      <?php if ($selectedOrder): ?>
         <div class="surface-card mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-3" style="border-bottom:1px solid var(--dairy-border);gap:10px;">
               <div>
                  <h2 style="font-size:1.3rem;">Order #<?php echo (int)$selectedOrder['order_id']; ?> Details</h2>
                  <small class="text-muted">Order Date: <?php echo e($selectedOrder['order_date']); ?></small>
               </div>
               <div class="d-flex align-items-center" style="gap:8px;">
                  <span class="badge badge-success px-3 py-2">Order Recorded</span>
                  <a href="my_orders.php" class="btn-dairy-outline btn-sm">Close Details</a>
               </div>
            </div>
            <div class="row align-items-center">
               <div class="col-md-2 col-4 mb-3 mb-md-0">
                  <div class="thumb-box" style="width:100%;height:100px;">
                     <?php if (!empty($selectedOrder['prod_photo'])): ?>
                        <img src="<?php echo e($selectedOrder['prod_photo']); ?>" alt="<?php echo e($selectedOrder['p_name'] ?? 'Product'); ?>">
                     <?php else: ?>
                        <i class="fa fa-cube text-muted fa-2x" aria-hidden="true"></i>
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-md-5 mb-3 mb-md-0">
                  <h3 style="font-size:1.1rem;"><?php echo e($selectedOrder['p_name'] ?? 'Unavailable / Removed Product'); ?></h3>
                  <div class="text-muted mb-2" style="font-size:0.86rem;">
                     <?php echo e($selectedOrder['pb_name'] ?? 'N/A'); ?> &middot; <?php echo e($selectedOrder['pc_name'] ?? 'N/A'); ?>
                  </div>
                  <div style="font-size:0.9rem;">
                     Quantity: <strong><?php echo e($selectedOrder['order_qty']); ?></strong> &middot;
                     Total Paid: <strong style="color:var(--dairy-accent);">₹<?php echo e($selectedOrder['total_amount']); ?></strong>
                  </div>
                  <?php if (!empty($selectedOrder['p_id']) && !empty($selectedOrder['p_name'])): ?>
                     <div class="mt-2">
                        <a href="r_view_product_detail.php?p_id=<?php echo (int)$selectedOrder['p_id']; ?>" class="btn-dairy-outline btn-sm">View Product</a>
                     </div>
                  <?php endif; ?>
               </div>
               <div class="col-md-5">
                  <div class="p-3" style="background:var(--dairy-bg);border:1px solid var(--dairy-border);border-radius:10px;font-size:0.88rem;">
                     <strong class="d-block mb-1">Customer Delivery Profile</strong>
                     <div><?php echo e($currentUser['user_name']); ?> (<?php echo e($currentUser['user_mobile']); ?>)</div>
                     <div class="text-muted">
                        <?php echo e($currentUser['user_address']); ?>, <?php echo e($currentUser['user_city']); ?> - <?php echo e($currentUser['user_pincode']); ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      <?php endif; ?>

      <?php if (empty($orders)): ?>
         <div class="empty-state">
            <i class="fa fa-list-alt" aria-hidden="true"></i>
            <h3>No Orders Yet</h3>
            <p>You have not placed any dairy product orders yet.</p>
            <a href="r_view_product.php" class="btn-dairy">Browse Products</a>
         </div>
      <?php else: ?>
         <div class="table-card">
            <div class="table-card-header">
               <h3>Order History (<?php echo count($orders); ?>)</h3>
               <a href="r_view_product.php" class="btn-dairy btn-sm">Order More Products</a>
            </div>
            <div class="table-responsive">
               <table class="table dairy-table">
                  <thead>
                     <tr>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total Amount</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Details</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php foreach ($orders as $ord): ?>
                        <tr>
                           <td><strong>#<?php echo (int)$ord['order_id']; ?></strong></td>
                           <td>
                              <div class="d-flex align-items-center" style="gap:10px;min-width:180px;">
                                 <span class="thumb-box">
                                    <?php if (!empty($ord['prod_photo'])): ?>
                                       <img src="<?php echo e($ord['prod_photo']); ?>" alt="<?php echo e($ord['p_name'] ?? 'Product'); ?>">
                                    <?php else: ?>
                                       <i class="fa fa-cube text-muted" aria-hidden="true"></i>
                                    <?php endif; ?>
                                 </span>
                                 <div>
                                    <strong><?php echo e($ord['p_name'] ?? 'N/A'); ?></strong>
                                    <div class="text-muted" style="font-size:0.78rem;">
                                       <?php echo e($ord['pb_name'] ?? 'Dairy'); ?> &middot; <?php echo e($ord['pc_name'] ?? 'Product'); ?>
                                    </div>
                                 </div>
                              </div>
                           </td>
                           <td><?php echo e($ord['order_qty']); ?></td>
                           <td><strong>₹<?php echo e($ord['total_amount']); ?></strong></td>
                           <td style="white-space:nowrap;"><?php echo e($ord['order_date']); ?></td>
                           <td><span class="badge badge-success">Order Recorded</span></td>
                           <td>
                              <a href="my_orders.php?order_id=<?php echo (int)$ord['order_id']; ?>" class="btn-dairy-outline btn-sm">View Details</a>
                           </td>
                        </tr>
                     <?php endforeach; ?>
                  </tbody>
               </table>
            </div>
         </div>
      <?php endif; ?>
   </div>
</section>

<?php include("footer.php"); ?>
