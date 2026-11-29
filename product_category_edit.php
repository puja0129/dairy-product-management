<?php include("aheader.php");?>
<?php
$pc_id = isset($_GET['pc_id']) ? (int)$_GET['pc_id'] : 0;
$error = isset($_GET['error']) ? (string)$_GET['error'] : '';
$row = null;
if ($pc_id > 0) {
    $stmt = mysqli_prepare($cn, 'SELECT * FROM product_category WHERE pc_id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $pc_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
}
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="admin_home.php">Dashboard</a> / <a href="product_category_view.php">Categories</a> / Edit</div>
      <h1>Edit Category</h1>
      <p>Update category name or description.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-7">
            <div class="form-card">
               <div class="d-flex justify-content-between align-items-center mb-4">
                  <h2 style="font-size:1.35rem;">Update Category</h2>
                  <a href="product_category_view.php" class="btn-dairy-outline btn-sm">Back to List</a>
               </div>

               <?php if ($error !== ''): ?>
                  <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
               <?php endif; ?>

               <?php if ($row): ?>
                  <form action="product_category_edit_code.php" method="post" id="request" class="dairy-form">
                     <?php echo csrf_field(); ?>
                     <input type="hidden" value="<?php echo (int)$row['pc_id']; ?>" name="pc_id">
                     <div class="form-group">
                        <label for="pc_edit_name">Category Name</label>
                        <input id="pc_edit_name" class="form-control" value="<?php echo e($row['pc_name']); ?>" type="text" name="pc_name" maxlength="50" required>
                     </div>
                     <div class="form-group">
                        <label for="pc_edit_desc">Category Description</label>
                        <textarea id="pc_edit_desc" class="form-control" placeholder="Enter Description" name="pc_description" maxlength="2000" required><?php echo e($row['pc_description']); ?></textarea>
                     </div>
                     <button class="btn-dairy btn-block mt-4" type="submit">Update</button>
                  </form>
               <?php else: ?>
                  <div class="alert alert-warning mb-0" role="alert">Category not found.</div>
               <?php endif; ?>
            </div>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
