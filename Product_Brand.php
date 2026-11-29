<?php include("aheader.php");?>
<?php $error = isset($_GET['error']) ? (string)$_GET['error'] : ''; ?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="admin_home.php">Dashboard</a> / <a href="Product_Brand_view.php">Brands</a> / Add</div>
      <h1>Add Brand</h1>
      <p>Register a new dairy product brand with its logo.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-7">
            <div class="form-card">
               <div class="d-flex justify-content-between align-items-center mb-4">
                  <h2 style="font-size:1.35rem;">Brand Details</h2>
                  <a href="Product_Brand_view.php" class="btn-dairy-outline btn-sm">View Brands</a>
               </div>

               <?php if ($error !== ''): ?>
                  <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
               <?php endif; ?>

               <form action="product_brand_code.php" method="post" enctype="multipart/form-data" id="request" class="dairy-form">
                  <?php echo csrf_field(); ?>
                  <div class="form-group">
                     <label for="pb_name_input">Brand Name (max 50 characters)</label>
                     <input id="pb_name_input" class="form-control" placeholder="Enter brand name" type="text" name="pb_name" maxlength="50" required>
                  </div>
                  <div class="form-group">
                     <label for="pb_desc_input">Brand Description (max 2000 characters)</label>
                     <textarea id="pb_desc_input" class="form-control" placeholder="Enter description" name="pb_description" maxlength="2000" required></textarea>
                  </div>
                  <div class="form-group">
                     <label for="pb_logo_input">Brand Logo Image (JPG, PNG, GIF, WEBP, JFIF, max 5 MB)</label>
                     <input id="pb_logo_input" class="form-control" type="file" name="pb_logo" accept="image/*" required>
                  </div>
                  <button class="btn-dairy btn-block mt-4" type="submit">Save</button>
               </form>
            </div>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
