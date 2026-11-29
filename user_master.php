<?php include("vheader.php");?>
<?php
$p_id = isset($_GET['p_id']) ? (int)$_GET['p_id'] : 0;
$error = isset($_GET['error']) ? (string)$_GET['error'] : '';
$old = $_SESSION['reg_old'] ?? [];
unset($_SESSION['reg_old']);
$loginLink = $p_id > 0 ? 'login.php?p_id=' . $p_id : 'login.php';
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="index.php">Home</a> / Registration</div>
      <h1>Create Your Account</h1>
      <p>Register to add dairy products to your cart, place orders, and track order history.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-8">
            <div class="form-card">
               <h2 class="mb-2" style="font-size:1.45rem;">Customer Registration</h2>
               <p class="text-muted mb-4" style="font-size:0.9rem;">All fields are required to create your customer profile.</p>

               <?php if ($error !== ''): ?>
                  <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
               <?php endif; ?>

               <form action="user_master_code.php" method="post" id="request" class="dairy-form">
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="p_id" value="<?php echo $p_id > 0 ? $p_id : ''; ?>">
                  <div class="row">
                     <div class="col-md-6 form-group">
                        <label for="reg_name">Full Name</label>
                        <input id="reg_name" class="form-control" placeholder="Enter name" type="text" name="user_name" value="<?php echo e($old['user_name'] ?? ''); ?>" maxlength="50" required>
                     </div>
                     <div class="col-md-6 form-group">
                        <label for="reg_email">Email Address</label>
                        <input id="reg_email" class="form-control" placeholder="Enter email" type="email" name="user_email" value="<?php echo e($old['user_email'] ?? ''); ?>" maxlength="50" required>
                     </div>
                     <div class="col-12 form-group">
                        <label for="reg_address">Delivery Address</label>
                        <textarea id="reg_address" class="form-control" placeholder="Enter address" name="user_address" maxlength="150" required><?php echo e($old['user_address'] ?? ''); ?></textarea>
                     </div>
                     <div class="col-md-4 form-group">
                        <label for="reg_city">City</label>
                        <input id="reg_city" class="form-control" placeholder="Enter city" type="text" name="user_city" value="<?php echo e($old['user_city'] ?? ''); ?>" maxlength="50" required>
                     </div>
                     <div class="col-md-4 form-group">
                        <label for="reg_pincode">Pincode (6 digits)</label>
                        <input id="reg_pincode" class="form-control" placeholder="e.g. 360001" type="text" name="user_pincode" value="<?php echo e($old['user_pincode'] ?? ''); ?>" pattern="[0-9]{6}" maxlength="6" title="Enter 6-digit pincode" required>
                     </div>
                     <div class="col-md-4 form-group">
                        <label for="reg_mobile">Mobile Number (10 digits)</label>
                        <input id="reg_mobile" class="form-control" placeholder="10-digit number" type="tel" name="user_mobile" value="<?php echo e($old['user_mobile'] ?? ''); ?>" pattern="[0-9]{10}" maxlength="10" title="Enter 10-digit mobile number" required>
                     </div>
                     <div class="col-12 form-group">
                        <label for="reg_password">Password</label>
                        <input id="reg_password" type="password" class="form-control" placeholder="Enter password (min 3 characters)" name="user_password" minlength="3" maxlength="72" required>
                     </div>
                  </div>
                  <button class="btn-dairy btn-block mt-3" type="submit">Save</button>
               </form>
               <div class="text-center mt-3" style="font-size:0.9rem;">
                  Already have an account? <a href="<?php echo e($loginLink); ?>" style="font-weight:600;">Login here</a>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
