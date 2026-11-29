<?php include("aheader.php");?>
<?php
$pb_id = isset($_GET['pb_id']) ? (int)$_GET['pb_id'] : 0;
$error = isset($_GET['error']) ? (string)$_GET['error'] : '';
$row = null;
if ($pb_id > 0) {
    $stmt = mysqli_prepare($cn, 'SELECT * FROM product_brand WHERE pb_id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $pb_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
}
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="admin_home.php">Dashboard</a> / <a href="Product_Brand_view.php">Brands</a> / Edit</div>
      <h1>Edit Brand</h1>
      <p>Update brand name, description, or logo image.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-7">
            <div class="form-card">
               <div class="d-flex justify-content-between align-items-center mb-4">
                  <h2 style="font-size:1.35rem;">Update Brand</h2>
                  <a href="Product_Brand_view.php" class="btn-dairy-outline btn-sm">Back to List</a>
               </div>

               <?php if ($error !== ''): ?>
                  <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
               <?php endif; ?>

               <?php if ($row): ?>
                  <form action="product_brand_edit_code.php" method="post" enctype="multipart/form-data" id="request" class="dairy-form">
                     <?php echo csrf_field(); ?>
                     <input type="hidden" value="<?php echo (int)$row['pb_id']; ?>" name="pb_id">
                     <div class="form-group">
                        <label for="pb_edit_name">Brand Name</label>
                        <input id="pb_edit_name" class="form-control" value="<?php echo e($row['pb_name']); ?>" type="text" name="pb_name" maxlength="50" required>
                     </div>
                     <div class="form-group">
                        <label for="pb_edit_desc">Brand Description</label>
                        <textarea id="pb_edit_desc" class="form-control" placeholder="Enter description" name="pb_description" maxlength="2000" required><?php echo e($row['pb_description']); ?></textarea>
                     </div>
                     <div class="form-group">
                        <label>Current Logo</label>
                        <div class="p-2 d-inline-block" style="border:1px solid var(--dairy-border);border-radius:10px;background:#fff;">
                           <img src="<?php echo e($row['pb_logo']); ?>" alt="Current Logo" style="max-height:90px;object-fit:contain;">
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="pb_logo_edit_input">Replace Logo (Optional)</label>
                        <input id="pb_logo_edit_input" class="form-control" type="file" name="pb_logo" accept="image/*">
                     </div>
                     <button class="btn-dairy btn-block mt-4" type="submit">Update</button>
                  </form>
               <?php else: ?>
                  <div class="alert alert-warning mb-0" role="alert">Brand not found.</div>
               <?php endif; ?>
            </div>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
