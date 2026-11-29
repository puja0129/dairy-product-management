<?php include("aheader.php");?>
<?php
$error = isset($_GET['error']) ? (string)$_GET['error'] : '';
$msg = isset($_GET['msg']) ? (string)$_GET['msg'] : '';
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="admin_home.php">Dashboard</a> / Categories</div>
      <h1>Category Management</h1>
      <p>View, edit, or delete dairy product categories.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <?php if ($error !== ''): ?>
         <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
      <?php elseif ($msg === 'saved'): ?>
         <div class="alert alert-success" role="alert">Category added successfully.</div>
      <?php elseif ($msg === 'updated'): ?>
         <div class="alert alert-success" role="alert">Category updated successfully.</div>
      <?php elseif ($msg === 'deleted'): ?>
         <div class="alert alert-success" role="alert">Category deleted successfully.</div>
      <?php endif; ?>

      <div class="table-card">
         <div class="table-card-header">
            <h3>All Categories</h3>
            <a href="product_Category.php" class="btn-dairy btn-sm"><i class="fa fa-plus" aria-hidden="true"></i> Add Category</a>
         </div>
         <div class="table-responsive">
            <table class="table dairy-table">
               <thead>
                  <tr>
                     <th>ID</th>
                     <th>Category Name</th>
                     <th>Description</th>
                     <th>Edit</th>
                     <th>Delete</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     $q = "SELECT * FROM product_category ORDER BY pc_id DESC";
                     $res = mysqli_query($cn, $q);
                     $hasRows = false;
                     while ($res && ($row = mysqli_fetch_assoc($res))) {
                         $hasRows = true;
                  ?>
                  <tr>
                     <td><?php echo (int)$row['pc_id']; ?></td>
                     <td><strong><?php echo e($row['pc_name']); ?></strong></td>
                     <td class="desc-cell"><?php echo e(truncate_text((string)$row['pc_description'], 160)); ?></td>
                     <td><a href="product_category_edit.php?pc_id=<?php echo (int)$row['pc_id']; ?>" class="btn btn-sm btn-success">Edit</a></td>
                     <td>
                        <form action="product_category_delete_code.php" method="post" onsubmit="return confirm('Delete this category?');" style="display:inline;">
                           <?php echo csrf_field(); ?>
                           <input type="hidden" name="pc_id" value="<?php echo (int)$row['pc_id']; ?>">
                           <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                     </td>
                  </tr>
                  <?php } if (!$hasRows): ?>
                     <tr><td colspan="5" class="text-center text-muted py-4">No categories found.</td></tr>
                  <?php endif; ?>
               </tbody>
            </table>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
