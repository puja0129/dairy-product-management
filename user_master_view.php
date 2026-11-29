<?php include("aheader.php");?>
<?php
$error = isset($_GET['error']) ? (string)$_GET['error'] : '';
$msg = isset($_GET['msg']) ? (string)$_GET['msg'] : '';
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="admin_home.php">Dashboard</a> / Users</div>
      <h1>Registered Users</h1>
      <p>View and manage registered customer accounts.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <?php if ($error !== ''): ?>
         <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
      <?php elseif ($msg === 'deleted'): ?>
         <div class="alert alert-success" role="alert">User deleted successfully.</div>
      <?php endif; ?>

      <div class="table-card">
         <div class="table-card-header">
            <h3>Customer Accounts</h3>
            <a href="admin_home.php" class="btn-dairy-outline btn-sm">Back to Dashboard</a>
         </div>
         <div class="table-responsive">
            <table class="table dairy-table">
               <thead>
                  <tr>
                     <th>User Id</th>
                     <th>User Name</th>
                     <th>User Address</th>
                     <th>User City</th>
                     <th>User Pincode</th>
                     <th>User Email</th>
                     <th>User Password</th>
                     <th>User Mobile</th>
                     <th>Delete</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     $q = "SELECT * FROM user_master ORDER BY user_id DESC";
                     $res = mysqli_query($cn, $q);
                     $hasRows = false;
                     while ($res && ($row = mysqli_fetch_assoc($res))) {
                         $hasRows = true;
                  ?>
                     <tr>
                        <td><?php echo (int)$row['user_id']; ?></td>
                        <td><strong><?php echo e($row['user_name']); ?></strong></td>
                        <td class="desc-cell"><?php echo e($row['user_address']); ?></td>
                        <td><?php echo e($row['user_city']); ?></td>
                        <td><?php echo e($row['user_pincode']); ?></td>
                        <td><?php echo e($row['user_email']); ?></td>
                        <td>••••••</td>
                        <td><?php echo e($row['user_mobile']); ?></td>
                        <td>
                           <form action="user_master_delete_code.php" method="post" onsubmit="return confirm('Delete this user?');" style="display:inline;">
                              <?php echo csrf_field(); ?>
                              <input type="hidden" name="user_id" value="<?php echo (int)$row['user_id']; ?>">
                              <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                           </form>
                        </td>
                     </tr>
                  <?php } if (!$hasRows): ?>
                     <tr><td colspan="9" class="text-center text-muted py-4">No registered users found.</td></tr>
                  <?php endif; ?>
               </tbody>
            </table>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
