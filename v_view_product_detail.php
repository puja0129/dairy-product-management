<?php
include("vheader.php");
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
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb">
         <a href="index.php">Home</a> / <a href="v_view_product.php">Products</a> / <?php echo $row ? e($row['p_name']) : 'Details'; ?>
      </div>
      <h1>Product Details</h1>
      <p>Review full product details, pricing, and shelf life dates.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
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
                  <?php if (!$isAvailable): ?>
                     <div class="alert alert-danger mb-3" role="alert">
                        This product has passed its expiry date and is no longer available for purchase.
                     </div>
                  <?php endif; ?>
                  <div class="d-flex flex-wrap" style="gap:10px;">
                     <?php if ($isAvailable): ?>
                        <?php if (!empty($_SESSION['r_username'])): ?>
                           <a href="r_view_product_detail.php?p_id=<?php echo (int)$row['p_id']; ?>" class="btn-dairy">
                              <i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy This Product
                           </a>
                        <?php else: ?>
                           <a href="login.php?p_id=<?php echo (int)$row['p_id']; ?>" class="btn-dairy">
                              <i class="fa fa-sign-in" aria-hidden="true"></i> Login To Buy This Product
                           </a>
                        <?php endif; ?>
                     <?php endif; ?>
                     <a href="v_view_product.php" class="btn-dairy-outline">Back to Products</a>
                  </div>
               </div>
            </div>
         </div>
      <?php else: ?>
         <div class="empty-state">
            <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
            <h3>Product Not Found</h3>
            <p>The requested product could not be found.</p>
            <a href="v_view_product.php" class="btn-dairy">Browse All Products</a>
         </div>
      <?php endif; ?>
   </div>
</section>

<?php include("footer.php");?>
