<?php include("aheader.php");?>
<?php
$error = isset($_GET['error']) ? (string)$_GET['error'] : '';
$msg = isset($_GET['msg']) ? (string)$_GET['msg'] : '';
$selectedOrderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$orderDetail = null;

if ($selectedOrderId > 0) {
    $dStmt = mysqli_prepare(
        $cn,
        "SELECT o.*, u.user_name, u.user_email, u.user_mobile, u.user_address, u.user_city, u.user_pincode,
                p.p_name, p.p_price, p.prod_photo, c.pc_name, b.pb_name
         FROM order_master o
         LEFT JOIN user_master u ON o.user_id = u.user_id
         LEFT JOIN product_master p ON o.p_id = p.p_id
         LEFT JOIN product_category c ON p.pc_id = c.pc_id
         LEFT JOIN product_brand b ON p.pb_id = b.pb_id
         WHERE o.order_id = ? LIMIT 1"
    );
    if ($dStmt) {
        mysqli_stmt_bind_param($dStmt, 'i', $selectedOrderId);
        mysqli_stmt_execute($dStmt);
        $dRes = mysqli_stmt_get_result($dStmt);
        $orderDetail = $dRes ? mysqli_fetch_assoc($dRes) : null;
        mysqli_stmt_close($dStmt);
    }
}
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="admin_home.php">Dashboard</a> / Orders</div>
      <h1>Customer Orders</h1>
      <p>Inspect customer order details, delivery profiles, and manage order records.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <?php if ($error !== ''): ?>
         <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
      <?php elseif ($msg === 'deleted'): ?>
         <div class="alert alert-success" role="alert">Order deleted successfully.</div>
      <?php endif; ?>

      <?php if ($selectedOrderId > 0 && !$orderDetail): ?>
         <div class="alert alert-warning" role="alert">Order #<?php echo $selectedOrderId; ?> was not found.</div>
      <?php elseif ($orderDetail): ?>
         <div class="surface-card mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-3" style="border-bottom:1px solid var(--dairy-border);gap:10px;">
               <div>
                  <h2 style="font-size:1.25rem;">Order #<?php echo (int)$orderDetail['order_id']; ?> Details</h2>
                  <small class="text-muted">Date: <?php echo e($orderDetail['order_date']); ?></small>
               </div>
               <a href="order_master_view.php" class="btn-dairy-outline btn-sm">Close Details</a>
            </div>
            <div class="row">
               <div class="col-md-6 mb-3 mb-md-0">
                  <strong class="d-block mb-1">Customer Information</strong>
                  <div>Name: <strong><?php echo e($orderDetail['user_name'] ?? 'N/A'); ?></strong></div>
                  <div>Email: <?php echo e($orderDetail['user_email'] ?? 'N/A'); ?></div>
                  <div>Mobile: <?php echo e($orderDetail['user_mobile'] ?? 'N/A'); ?></div>
                  <div>
                     Address: <?php echo e($orderDetail['user_address'] ?? 'N/A'); ?>
                     <?php if (!empty($orderDetail['user_city'])): ?>
                        , <?php echo e($orderDetail['user_city']); ?> - <?php echo e($orderDetail['user_pincode'] ?? ''); ?>
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-md-6">
                  <strong class="d-block mb-1">Product &amp; Order Summary</strong>
                  <div>Product: <strong><?php echo e($orderDetail['p_name'] ?? 'N/A'); ?></strong></div>
                  <div>Category / Brand: <?php echo e($orderDetail['pc_name'] ?? 'N/A'); ?> / <?php echo e($orderDetail['pb_name'] ?? 'N/A'); ?></div>
                  <div>Quantity: <strong><?php echo e($orderDetail['order_qty']); ?></strong></div>
                  <div>Total Amount: <strong style="color:var(--dairy-accent);">₹<?php echo e($orderDetail['total_amount']); ?></strong></div>
               </div>
            </div>
         </div>
      <?php endif; ?>

      <div class="table-card">
         <div class="table-card-header">
            <h3>Order Records</h3>
            <a href="admin_home.php" class="btn-dairy-outline btn-sm">Back to Dashboard</a>
         </div>
         <div class="table-responsive">
            <table class="table dairy-table">
               <thead>
                  <tr>
                     <th>Order Id</th>
                     <th>User Name</th>
                     <th>Product Name</th>
                     <th>Order Qty</th>
                     <th>Total Amount</th>
                     <th>Order Date</th>
                     <th>Details</th>
                     <th>Delete</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     $q = "SELECT o.*, u.user_name, p.p_name
                           FROM order_master o
                           LEFT JOIN user_master u ON o.user_id = u.user_id
                           LEFT JOIN product_master p ON o.p_id = p.p_id
                           ORDER BY o.order_id DESC";
                     $res = mysqli_query($cn, $q);
                     $hasRows = false;
                     while ($res && ($row = mysqli_fetch_assoc($res))) {
                         $hasRows = true;
                  ?>
                     <tr>
                        <td><?php echo (int)$row['order_id']; ?></td>
                        <td><strong><?php echo e($row['user_name'] ?? 'N/A'); ?></strong></td>
                        <td><?php echo e($row['p_name'] ?? 'N/A'); ?></td>
                        <td><?php echo e($row['order_qty']); ?></td>
                        <td><strong>₹<?php echo e($row['total_amount']); ?></strong></td>
                        <td style="white-space:nowrap;"><?php echo e($row['order_date']); ?></td>
                        <td>
                           <a href="order_master_view.php?order_id=<?php echo (int)$row['order_id']; ?>" class="btn btn-sm btn-outline-primary">Details</a>
                        </td>
                        <td>
                           <form action="order_master_delete_code.php" method="post" onsubmit="return confirm('Delete this order?');" style="display:inline;">
                              <?php echo csrf_field(); ?>
                              <input type="hidden" name="order_id" value="<?php echo (int)$row['order_id']; ?>">
                              <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                           </form>
                        </td>
                     </tr>
                  <?php } if (!$hasRows): ?>
                     <tr><td colspan="8" class="text-center text-muted py-4">No orders found.</td></tr>
                  <?php endif; ?>
               </tbody>
            </table>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
