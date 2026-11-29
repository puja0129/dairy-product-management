<?php include("aheader.php");?>
<?php
$error = isset($_GET['error']) ? (string)$_GET['error'] : '';
$msg = isset($_GET['msg']) ? (string)$_GET['msg'] : '';

$q = "SELECT p.*, c.pc_name, b.pb_name
      FROM product_master p
      LEFT JOIN product_category c ON p.pc_id = c.pc_id
      LEFT JOIN product_brand b ON p.pb_id = b.pb_id
      ORDER BY p.p_id DESC";
$res = mysqli_query($cn, $q);
$allProducts = [];
$activeCount = 0;
$expiredCount = 0;
while ($res && ($row = mysqli_fetch_assoc($res))) {
    $isAvail = is_product_available($cn, $row);
    $row['is_available'] = $isAvail;
    if ($isAvail) {
        $activeCount++;
    } else {
        $expiredCount++;
    }
    $allProducts[] = $row;
}
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="admin_home.php">Dashboard</a> / Products</div>
      <h1>Product Management</h1>
      <p>Manage all dairy products, pricing, categories, brands, and expiry status.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <?php if ($error !== ''): ?>
         <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
      <?php elseif ($msg === 'saved'): ?>
         <div class="alert alert-success" role="alert">Product added successfully.</div>
      <?php elseif ($msg === 'updated'): ?>
         <div class="alert alert-success" role="alert">Product updated successfully.</div>
      <?php elseif ($msg === 'deleted'): ?>
         <div class="alert alert-success" role="alert">Product deleted successfully.</div>
      <?php endif; ?>

      <div class="table-card">
         <div class="table-card-header">
            <div>
               <h3>All Products (<?php echo count($allProducts); ?>)</h3>
               <small class="text-muted">Active: <?php echo $activeCount; ?> &middot; Expired (Unavailable): <?php echo $expiredCount; ?></small>
            </div>
            <a href="Product_Master.php" class="btn-dairy btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> Add Product</a>
         </div>
         <div class="table-responsive">
            <table class="table dairy-table">
               <thead>
                  <tr>
                     <th>ID</th>
                     <th>Photo</th>
                     <th>Product Name</th>
                     <th>Description</th>
                     <th>Category</th>
                     <th>Brand</th>
                     <th>MFG / EXP &amp; Status</th>
                     <th>Price</th>
                     <th>Edit</th>
                     <th>Delete</th>
                  </tr>
               </thead>
               <tbody>
                  <?php if (!empty($allProducts)): ?>
                     <?php foreach ($allProducts as $row): ?>
                  <tr>
                     <td><?php echo (int)$row['p_id']; ?></td>
                     <td>
                        <span class="thumb-box">
                           <img src="<?php echo e($row['prod_photo']); ?>" alt="<?php echo e($row['p_name']); ?>">
                        </span>
                     </td>
                     <td><strong><?php echo e($row['p_name']); ?></strong></td>
                     <td class="desc-cell"><?php echo e(truncate_text((string)$row['p_description'], 110)); ?></td>
                     <td><?php echo e($row['pc_name'] ?? 'N/A'); ?></td>
                     <td><?php echo e($row['pb_name'] ?? 'N/A'); ?></td>
                     <td style="white-space:nowrap;font-size:0.82rem;">
                        <div>Mfg: <?php echo e($row['p_mfgdate']); ?></div>
                        <div>Exp: <?php echo e($row['p_expdate']); ?></div>
                        <div class="mt-1">
                           <?php if ($row['is_available']): ?>
                              <span class="badge badge-success">Active</span>
                           <?php else: ?>
                              <span class="badge badge-danger">Expired / Unavailable</span>
                           <?php endif; ?>
                        </div>
                     </td>
                     <td><strong>₹<?php echo e($row['p_price']); ?></strong></td>
                     <td><a href="product_master_edit.php?p_id=<?php echo (int)$row['p_id']; ?>" class="btn btn-sm btn-success">Edit</a></td>
                     <td>
                        <form action="product_master_delete_code.php" method="post" onsubmit="return confirm('Delete this product?');" style="display:inline;">
                           <?php echo csrf_field(); ?>
                           <input type="hidden" name="p_id" value="<?php echo (int)$row['p_id']; ?>">
                           <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                     </td>
                  </tr>
                     <?php endforeach; ?>
                  <?php else: ?>
                     <tr><td colspan="10" class="text-center text-muted py-4">No products found.</td></tr>
                  <?php endif; ?>
               </tbody>
            </table>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
