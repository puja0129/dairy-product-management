<?php
include("rheader.php");
$p_id = isset($_GET['p_id']) ? (int)$_GET['p_id'] : 0;
$row = null;
if ($p_id > 0) {
    $stmt = mysqli_prepare(
        $cn,
        "SELECT p.*, c.pc_name, b.pb_name
         FROM product_master p
         LEFT JOIN product_category c ON p.pc_id = c.pc_id
         LEFT JOIN product_brand b ON p.pb_id = b.pb_id
         WHERE p.p_id = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, "i", $p_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
}
$isAvailable = $row ? is_product_available($cn, $row) : false;
$cartError = isset($_GET['error']) ? (string)$_GET['error'] : '';
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb">
         <a href="r_home.php">Home</a> / <a href="r_view_product.php">Products</a> / <?php echo $row ? e($row['p_name']) : 'Details'; ?>
      </div>
      <h1>Product Details</h1>
      <p>Select your desired quantity and add this product to your cart.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <?php if ($cartError !== ''): ?>
         <div class="alert alert-danger" role="alert"><?php echo e($cartError); ?></div>
      <?php endif; ?>

      <?php if ($row): ?>
         <div class="detail-card">
            <div class="row align-items-center">
               <div class="col-lg-5 mb-4 mb-lg-0">
                  <div class="detail-img-frame">
                     <img src="<?php echo e($row['prod_photo']); ?>" alt="<?php echo e($row['p_name']); ?>">
                  </div>
               </div>
               <div class="col-lg-7">
                  <div class="detail-badges">
                     <?php if (!empty($row['pb_name'])): ?>
                        <span class="detail-badge"><i class="fa fa-tag mr-1" aria-hidden="true"></i> <?php echo e($row['pb_name']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($row['pc_name'])): ?>
                        <span class="detail-badge"><i class="fa fa-folder-o mr-1" aria-hidden="true"></i> <?php echo e($row['pc_name']); ?></span>
                     <?php endif; ?>
                     <?php if (!$isAvailable): ?>
                        <span class="detail-badge" style="background:#FCEEEE;color:#B93838;"><i class="fa fa-ban mr-1" aria-hidden="true"></i> Expired / Unavailable</span>
                     <?php endif; ?>
                  </div>
                  <h2 class="detail-title"><?php echo e($row['p_name']); ?></h2>
                  <div class="detail-price">₹<?php echo e($row['p_price']); ?></div>
                  <div class="detail-desc"><?php echo nl2br(e($row['p_description'])); ?></div>
                  <div class="detail-dates-grid">
                     <div class="detail-date-item">
                        <span>MFG Date</span>
                        <strong><?php echo e($row['p_mfgdate']); ?></strong>
                     </div>
                     <div class="detail-date-item">
                        <span>EXP Date</span>
                        <strong><?php echo e($row['p_expdate']); ?></strong>
                     </div>
                  </div>
                  <?php if ($isAvailable): ?>
                     <form action="add_to_cart.php" method="post" class="d-flex flex-wrap align-items-center" style="gap:12px;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="p_id" value="<?php echo (int)$row['p_id']; ?>">
                        <div class="d-flex align-items-center" style="gap:8px;">
                           <label for="order_qty_input" style="margin:0;font-weight:600;color:var(--dairy-espresso);">Qty:</label>
                           <input id="order_qty_input" type="number" name="order_qty" value="1" min="1" max="1000" required class="form-control qty-input" aria-label="Quantity">
                        </div>
                        <button class="btn-dairy" type="submit">
                           <i class="fa fa-shopping-cart" aria-hidden="true"></i> Add To Cart
                        </button>
                        <a href="r_view_product.php" class="btn-dairy-outline">Back to Products</a>
                     </form>
                  <?php else: ?>
                     <div class="alert alert-danger mb-3" role="alert">
                        This product has passed its expiry date and cannot be added to your cart.
                     </div>
                     <a href="r_view_product.php" class="btn-dairy-outline">Back to Products</a>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      <?php else: ?>
         <div class="empty-state">
            <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
            <h3>Product Not Found</h3>
            <p>The requested product could not be found.</p>
            <a href="r_view_product.php" class="btn-dairy">Browse All Products</a>
         </div>
      <?php endif; ?>
   </div>
</section>

<?php include("footer.php"); ?>
