<?php include("aheader.php");?>
<?php $error = isset($_GET['error']) ? (string)$_GET['error'] : ''; ?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="admin_home.php">Dashboard</a> / <a href="product_master_view.php">Products</a> / Add</div>
      <h1>Add Product</h1>
      <p>Create a new dairy product in the store catalog.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-8">
            <div class="form-card">
               <div class="d-flex justify-content-between align-items-center mb-4">
                  <h2 style="font-size:1.35rem;">Product Details</h2>
                  <a href="product_master_view.php" class="btn-dairy-outline btn-sm">View Products</a>
               </div>

               <?php if ($error !== ''): ?>
                  <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
               <?php endif; ?>

               <form action="Product_Master_code.php" method="post" enctype="multipart/form-data" id="request" class="dairy-form">
                  <?php echo csrf_field(); ?>
                  <div class="row">
                     <div class="col-md-8 form-group">
                        <label for="pm_name">Product Name (max 50 characters)</label>
                        <input id="pm_name" class="form-control" placeholder="Enter product name" type="text" name="p_name" maxlength="50" required>
                     </div>
                     <div class="col-md-4 form-group">
                        <label for="pm_price">Price (₹)</label>
                        <input id="pm_price" class="form-control" placeholder="Enter price" type="number" min="1" step="1" name="p_price" required>
                     </div>
                     <div class="col-12 form-group">
                        <label for="pm_desc">Product Description (max 2000 characters)</label>
                        <textarea id="pm_desc" class="form-control" placeholder="Enter product description" name="p_description" maxlength="2000" required></textarea>
                     </div>
                     <div class="col-md-6 form-group">
                        <label for="pm_pc_id">Category</label>
                        <select id="pm_pc_id" name="pc_id" class="form-control" required>
                           <option value="">Select category</option>
                           <?php
                              $q = "SELECT * FROM product_category ORDER BY pc_name ASC";
                              $res = mysqli_query($cn, $q);
                              while ($res && ($row = mysqli_fetch_assoc($res))) {
                           ?>
                           <option value="<?php echo (int)$row['pc_id']; ?>"><?php echo e($row['pc_name']); ?></option>
                           <?php } ?>
                        </select>
                     </div>
                     <div class="col-md-6 form-group">
                        <label for="pm_pb_id">Brand</label>
                        <select id="pm_pb_id" name="pb_id" class="form-control" required>
                           <option value="">Select brand</option>
                           <?php
                              $q = "SELECT * FROM product_brand ORDER BY pb_name ASC";
                              $res = mysqli_query($cn, $q);
                              while ($res && ($row = mysqli_fetch_assoc($res))) {
                           ?>
                           <option value="<?php echo (int)$row['pb_id']; ?>"><?php echo e($row['pb_name']); ?></option>
                           <?php } ?>
                        </select>
                     </div>
                     <div class="col-md-6 form-group">
                        <label for="pm_mfgdate">Manufacturing Date</label>
                        <input id="pm_mfgdate" class="form-control" type="date" name="p_mfgdate" required>
                     </div>
                     <div class="col-md-6 form-group">
                        <label for="pm_expdate">Expiry Date</label>
                        <input id="pm_expdate" class="form-control" type="date" name="p_expdate" required>
                     </div>
                     <div class="col-12 form-group">
                        <label for="pm_prod_photo">Product Photo (JPG, PNG, GIF, WEBP, JFIF, max 5 MB)</label>
                        <input id="pm_prod_photo" class="form-control" type="file" name="prod_photo" accept="image/*" required>
                     </div>
                  </div>
                  <button class="btn-dairy btn-block mt-3" type="submit">Save</button>
               </form>
            </div>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
