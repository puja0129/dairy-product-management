<?php include("rheader.php");?>
<?php $error = isset($_GET['error']) ? (string)$_GET['error'] : ''; ?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="r_home.php">Home</a> / Feedback</div>
      <h1>Customer Feedback</h1>
      <p>Share your experience with our dairy products and ordering flow.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-7">
            <div class="form-card">
               <h2 class="mb-2" style="font-size:1.45rem;">Send Feedback</h2>
               <p class="text-muted mb-4" style="font-size:0.9rem;">Your feedback helps us improve our dairy catalog and service.</p>

               <?php if ($error !== ''): ?>
                  <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
               <?php endif; ?>

               <form action="Feedback_master_code.php" method="post" id="request" class="dairy-form">
                  <?php echo csrf_field(); ?>
                  <div class="form-group">
                     <label for="fb_user_name">User Name</label>
                     <input id="fb_user_name" class="form-control" placeholder="Enter your name" type="text" name="user_name" value="<?php echo e($currentUser['user_name']); ?>" readonly required style="background:var(--dairy-bg);">
                  </div>
                  <div class="form-group">
                     <label for="fb_message">Feedback Message (max 150 characters)</label>
                     <textarea id="fb_message" class="form-control" placeholder="Write your feedback here..." name="feedback_message" maxlength="150" required></textarea>
                  </div>
                  <div class="form-group">
                     <label for="fb_date">Feedback Date</label>
                     <input id="fb_date" class="form-control" type="date" name="feedback_date" required value="<?php echo date('Y-m-d'); ?>">
                  </div>
                  <button class="btn-dairy btn-block mt-4" type="submit">Send</button>
               </form>
            </div>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
