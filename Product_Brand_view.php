<?php include("aheader.php");?>
<?php
$error = isset($_GET['error']) ? (string)$_GET['error'] : '';
$msg = isset($_GET['msg']) ? (string)$_GET['msg'] : '';
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="admin_home.php">Dashboard</a> / Brands</div>
      <h1>Brand Management</h1>
      <p>View, edit, or delete dairy brands and logos.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <?php if ($error !== ''): ?>
         <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
      <?php elseif ($msg === 'saved'): ?>
         <div class="alert alert-success" role="alert">Brand added successfully.</div>
      <?php elseif ($msg === 'updated'): ?>
         <div class="alert alert-success" role="alert">Brand updated successfully.</div>
      <?php elseif ($msg === 'deleted'): ?>
         <div class="alert alert-success" role="alert">Brand deleted successfully.</div>
      <?php endif; ?>

      <div class="table-card">
         <div class="table-card-header">
            <h3>All Brands</h3>
            <a href="Product_Brand.php" class="btn-dairy btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> Add Brand</a>
         </div>
         <div class="table-responsive">
            <table class="table dairy-table">
               <thead>
                  <tr>
                     <th>ID</th>
                     <th>Logo</th>
                     <th>Brand Name</th>
                     <th>Description</th>
                     <th>Edit</th>
                     <th>Delete</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     $q = "SELECT * FROM product_brand ORDER BY pb_id DESC";
                     $res = mysqli_query($cn, $q);
                     $hasRows = false;
                     while ($res && ($row = mysqli_fetch_assoc($res))) {
                         $hasRows = true;
                  ?>
                  <tr>
                     <td><?php echo (int)$row['pb_id']; ?></td>
                     <td>
                        <span class="thumb-box contain">
                           <img src="<?php echo e($row['pb_logo']); ?>" alt="<?php echo e($row['pb_name']); ?>">
                        </span>
                     </td>
                     <td><strong><?php echo e($row['pb_name']); ?></strong></td>
                     <td class="desc-cell"><?php echo e(truncate_text((string)$row['pb_description'], 160)); ?></td>
                     <td><a href="product_brand_edit.php?pb_id=<?php echo (int)$row['pb_id']; ?>" class="btn btn-sm btn-success">Edit</a></td>
                     <td>
                        <form action="product_brand_delete_code.php" method="post" onsubmit="return confirm('Delete this brand?');" style="display:inline;">
                           <?php echo csrf_field(); ?>
                           <input type="hidden" name="pb_id" value="<?php echo (int)$row['pb_id']; ?>">
                           <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                     </td>
                  </tr>
                  <?php } if (!$hasRows): ?>
                     <tr><td colspan="6" class="text-center text-muted py-4">No brands found.</td></tr>
                  <?php endif; ?>
               </tbody>
            </table>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
