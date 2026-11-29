<?php include("aheader.php");?>
<?php $error = isset($_GET['error']) ? (string)$_GET['error'] : ''; ?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="admin_home.php">Dashboard</a> / <a href="product_category_view.php">Categories</a> / Add</div>
      <h1>Add Category</h1>
      <p>Create a new dairy product category.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-7">
            <div class="form-card">
               <div class="d-flex justify-content-between align-items-center mb-4">
                  <h2 style="font-size:1.35rem;">Category Details</h2>
                  <a href="product_category_view.php" class="btn-dairy-outline btn-sm">View Categories</a>
               </div>

               <?php if ($error !== ''): ?>
                  <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
               <?php endif; ?>

               <form action="Product_Category_code.php" method="post" id="request" class="dairy-form">
                  <?php echo csrf_field(); ?>
                  <div class="form-group">
                     <label for="pc_name_input">Category Name (max 50 characters)</label>
                     <input id="pc_name_input" class="form-control" placeholder="Enter category name" type="text" name="pc_name" maxlength="50" required>
                  </div>
                  <div class="form-group">
                     <label for="pc_desc_input">Category Description (max 2000 characters)</label>
                     <textarea id="pc_desc_input" class="form-control" placeholder="Enter category description" name="pc_description" maxlength="2000" required></textarea>
                  </div>
                  <button class="btn-dairy btn-block mt-4" type="submit">Save</button>
               </form>
            </div>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
