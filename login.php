<?php include("vheader.php"); ?>
<?php
    $p_id = isset($_GET['p_id']) ? (int)$_GET['p_id'] : 0;
    $error = isset($_GET['error']) ? (string)$_GET['error'] : '';
    $msg = isset($_GET['msg']) ? (string)$_GET['msg'] : '';
    $regLink = $p_id > 0 ? 'user_master.php?p_id=' . $p_id : 'user_master.php';
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="index.php">Home</a> / Login</div>
      <h1>Sign In</h1>
      <p>Access your customer shopping account or the administrator dashboard.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-5 col-md-8">
            <div class="form-card">
               <h2 class="mb-2" style="font-size:1.45rem;">Account Login</h2>
               <p class="text-muted mb-4" style="font-size:0.9rem;">Enter your registered email, password, and account role.</p>

               <?php if (!empty($_SESSION['username'])): ?>
                  <div class="alert alert-info" role="alert">
                     Currently signed in as Admin (<strong><?php echo e($_SESSION['username']); ?></strong>).
                     <a href="admin_home.php" class="alert-link ml-1">Go to Dashboard</a> or <a href="logout.php" class="alert-link">Logout</a>.
                  </div>
               <?php elseif (!empty($_SESSION['r_username'])): ?>
                  <div class="alert alert-info" role="alert">
                     Currently signed in as Customer (<strong><?php echo e($_SESSION['r_username']); ?></strong>).
                     <a href="r_home.php" class="alert-link ml-1">Continue Shopping</a> or <a href="logout.php" class="alert-link">Logout</a>.
                  </div>
               <?php endif; ?>

               <?php if ($error !== ''): ?>
                  <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
               <?php endif; ?>
               <?php if ($msg === 'registered'): ?>
                  <div class="alert alert-success" role="alert">Registration successful! Please log in.</div>
               <?php endif; ?>

               <form action="login_check.php" method="post" id="request" class="dairy-form">
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="p_id" value="<?php echo $p_id > 0 ? $p_id : ''; ?>">
                  <div class="form-group">
                     <label for="login_email">Email Address</label>
                     <input id="login_email" class="form-control" placeholder="Enter email" type="email" name="username" required>
                  </div>
                  <div class="form-group">
                     <label for="login_password">Password</label>
                     <input id="login_password" class="form-control" placeholder="Enter password" type="password" name="password" required>
                  </div>
                  <div class="form-group">
                     <label for="login_usertype">User Type</label>
                     <select id="login_usertype" name="usertype" class="form-control" required>
                        <option value="">Select user type</option>
                        <option value="admin">Administrator</option>
                        <option value="user" <?php echo $p_id > 0 ? 'selected' : ''; ?>>User</option>
                     </select>
                  </div>
                  <button class="btn-dairy btn-block mt-4" type="submit">Login</button>
               </form>

               <div class="text-center mt-3" style="font-size:0.9rem;">
                  New customer? <a href="<?php echo e($regLink); ?>" style="font-weight:600;">Create an account</a>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php"); ?>
