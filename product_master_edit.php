<?php include("aheader.php");?>
<?php
$p_id = isset($_GET['p_id']) ? (int)$_GET['p_id'] : 0;
$error = isset($_GET['error']) ? (string)$_GET['error'] : '';
$product = null;
if ($p_id > 0) {
    $stmt = mysqli_prepare($cn, 'SELECT * FROM product_master WHERE p_id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $p_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $product = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
}
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="admin_home.php">Dashboard</a> / <a href="product_master_view.php">Products</a> / Edit</div>
      <h1>Edit Product</h1>
      <p>Update product details, dates, price, or photo.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-8">
            <div class="form-card">
               <div class="d-flex justify-content-between align-items-center mb-4">
                  <h2 style="font-size:1.35rem;">Update Product</h2>
                  <a href="product_master_view.php" class="btn-dairy-outline btn-sm">Back to List</a>
               </div>

               <?php if ($error !== ''): ?>
                  <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
               <?php endif; ?>

               <?php if ($product): ?>
                  <form action="product_master_edit_code.php" method="post" enctype="multipart/form-data" id="request" class="dairy-form">
                     <?php echo csrf_field(); ?>
                     <input type="hidden" value="<?php echo (int)$product['p_id']; ?>" name="p_id">
                     <div class="row">
                        <div class="col-md-8 form-group">
                           <label for="pm_edit_name">Product Name</label>
                           <input id="pm_edit_name" class="form-control" value="<?php echo e($product['p_name']); ?>" type="text" name="p_name" maxlength="50" required>
                        </div>
                        <div class="col-md-4 form-group">
                           <label for="pm_edit_price">Price (₹)</label>
                           <input id="pm_edit_price" class="form-control" placeholder="Enter price" type="number" min="1" step="1" name="p_price" value="<?php echo e($product['p_price']); ?>" required>
                        </div>
                        <div class="col-12 form-group">
                           <label for="pm_edit_desc">Product Description</label>
                           <textarea id="pm_edit_desc" class="form-control" placeholder="Enter description" name="p_description" maxlength="2000" required><?php echo e($product['p_description']); ?></textarea>
                        </div>
                        <div class="col-md-6 form-group">
                           <label for="pm_edit_pc_id">Category</label>
                           <select id="pm_edit_pc_id" name="pc_id" class="form-control" required>
                              <option value="">Select category</option>
                              <?php
                                 $resCat = mysqli_query($cn, "SELECT * FROM product_category ORDER BY pc_name ASC");
                                 while ($resCat && ($cat = mysqli_fetch_assoc($resCat))) {
                                     $sel = ((int)$cat['pc_id'] === (int)$product['pc_id']) ? 'selected' : '';
                              ?>
                              <option value="<?php echo (int)$cat['pc_id']; ?>" <?php echo $sel; ?>><?php echo e($cat['pc_name']); ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-6 form-group">
                           <label for="pm_edit_pb_id">Brand</label>
                           <select id="pm_edit_pb_id" name="pb_id" class="form-control" required>
                              <option value="">Select brand</option>
                              <?php
                                 $resBrand = mysqli_query($cn, "SELECT * FROM product_brand ORDER BY pb_name ASC");
                                 while ($resBrand && ($brand = mysqli_fetch_assoc($resBrand))) {
                                     $sel = ((int)$brand['pb_id'] === (int)$product['pb_id']) ? 'selected' : '';
                              ?>
                              <option value="<?php echo (int)$brand['pb_id']; ?>" <?php echo $sel; ?>><?php echo e($brand['pb_name']); ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-6 form-group">
                           <label for="pm_edit_mfgdate">Manufacturing Date</label>
                           <input id="pm_edit_mfgdate" class="form-control" value="<?php echo e($product['p_mfgdate']); ?>" type="date" name="p_mfgdate" required>
                        </div>
                        <div class="col-md-6 form-group">
                           <label for="pm_edit_expdate">Expiry Date</label>
                           <input id="pm_edit_expdate" class="form-control" value="<?php echo e($product['p_expdate']); ?>" type="date" name="p_expdate" required>
                        </div>
                        <div class="col-12 form-group">
                           <label>Current Photo</label>
                           <div class="p-2 d-inline-block" style="border:1px solid var(--dairy-border);border-radius:10px;background:#fff;">
                              <img src="<?php echo e($product['prod_photo']); ?>" alt="Current Photo" style="max-height:100px;object-fit:cover;border-radius:6px;">
                           </div>
                        </div>
                        <div class="col-12 form-group">
                           <label for="pm_edit_photo">Replace Photo (Optional)</label>
                           <input id="pm_edit_photo" class="form-control" type="file" name="prod_photo" accept="image/*">
                        </div>
                     </div>
                     <button class="btn-dairy btn-block mt-3" type="submit">Update</button>
                  </form>
               <?php else: ?>
                  <div class="alert alert-warning mb-0" role="alert">Product not found.</div>
               <?php endif; ?>
            </div>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
