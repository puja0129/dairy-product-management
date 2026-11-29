<?php include("rheader.php");?>
<?php
$contactSubmitted = false;
$contactError = '';
$addr = '';
$email = '';
$phone = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $contactError = 'Invalid security token. Please try again.';
    } else {
        $addr = trim((string)($_POST['Address'] ?? ''));
        $email = trim((string)($_POST['Email'] ?? ''));
        $phone = trim((string)($_POST['Phone_Number'] ?? ''));
        if ($addr === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9+\-\s()]{7,15}$/', $phone)) {
            $contactError = 'Please enter a valid address, email, and 7-15 digit phone number.';
        } else {
            $contactSubmitted = true;
            $addr = '';
            $email = '';
            $phone = '';
        }
    }
}
?>

<section class="page-banner contact-hero">
   <div class="container">
      <div class="contact-hero-inner">
         <div class="contact-hero-copy">
            <nav class="contact-breadcrumb-pill" aria-label="Breadcrumb">
               <a href="r_home.php"><i class="fa fa-home" aria-hidden="true"></i> Home</a>
               <span class="crumb-sep" aria-hidden="true">/</span>
               <span>Contact Us</span>
            </nav>
            <h1>Contact Us</h1>
            <p>Need assistance with an order or product? Submit your details or use recorded Feedback.</p>
         </div>
         <div class="contact-hero-visual d-none d-lg-flex">
            <div class="contact-hero-thumb">
               <img src="images/dairy.jpeg" alt="FreshDairy Selection">
            </div>
            <div class="contact-hero-meta">
               <strong>FreshDairy Customer Care</strong>
               <span>Quality Dairy Store &bull; Member Support</span>
            </div>
         </div>
      </div>
   </div>
</section>

<section class="section-block contact-section pt-0">
   <div class="container">
      <div class="row align-items-stretch">
         <div class="col-lg-5 mb-4 mb-lg-0">
            <aside class="contact-info-panel" aria-label="Contact information">
               <span class="contact-eyebrow">FreshDairy Support</span>
               <h2>We Are Here to Help</h2>
               <p class="contact-lead">Have a question about an order, product freshness, or dairy items? Reach our support desk or use recorded customer feedback.</p>

               <?php
               $contactInfoItems = [
                   [
                       'icon' => 'fa-map-marker',
                       'label' => 'Storefront & Address Info',
                       'value' => 'FreshDairy Online Storefront',
                       'href' => null,
                       'note' => 'Share or confirm your delivery address below for order and regional support inquiries.',
                   ],
                   [
                       'icon' => 'fa-envelope-o',
                       'label' => 'Email',
                       'value' => 'admin@gmail.com',
                       'href' => 'mailto:admin@gmail.com',
                       'note' => 'Store administration contact configured in FreshDairy.',
                   ],
                   [
                       'icon' => 'fa-phone',
                       'label' => 'Phone',
                       'value' => '7–15 Digit Callback Support',
                       'href' => null,
                       'note' => 'Provide an active mobile or landline number in the inquiry form for callback validation.',
                   ],
               ];
               ?>
               <div class="contact-info-list">
                  <?php foreach ($contactInfoItems as $item): ?>
                     <div class="contact-info-item">
                        <span class="contact-info-icon" aria-hidden="true">
                           <i class="fa <?php echo e($item['icon']); ?>"></i>
                        </span>
                        <div class="contact-info-text">
                           <span class="contact-info-label"><?php echo e($item['label']); ?></span>
                           <?php if ($item['href'] !== null): ?>
                              <span class="contact-info-value"><a href="<?php echo e($item['href']); ?>"><?php echo e($item['value']); ?></a></span>
                           <?php else: ?>
                              <span class="contact-info-value"><?php echo e($item['value']); ?></span>
                           <?php endif; ?>
                           <span class="contact-info-note"><?php echo e($item['note']); ?></span>
                        </div>
                     </div>
                  <?php endforeach; ?>
               </div>

               <div class="contact-support-callout">
                  <i class="fa fa-comments-o" aria-hidden="true"></i>
                  <div>
                     <strong>Need Recorded Support?</strong>
                     For inquiries saved directly for Admin review, use <a href="Feedback_master.php">Customer Feedback</a> or view <a href="my_orders.php">My Orders</a>.
                  </div>
               </div>

               <svg class="contact-panel-motif" viewBox="0 0 120 120" fill="none" aria-hidden="true">
                  <circle cx="60" cy="60" r="54" stroke="currentColor" stroke-width="2" stroke-dasharray="6 6"/>
                  <path d="M60 22C60 22 36 50 36 69C36 82.2548 46.7452 93 60 93C73.2548 93 84 82.2548 84 69C84 50 60 22 60 22Z" fill="currentColor"/>
               </svg>
            </aside>
         </div>

         <div class="col-lg-7">
            <div class="form-card contact-form-card">
               <div class="contact-form-header">
                  <span class="contact-eyebrow">Inquiry Form</span>
                  <h2>Get in Touch</h2>
                  <p>Fill out the contact form below or send recorded feedback via Feedback.</p>
               </div>

               <?php if ($contactSubmitted): ?>
                  <div class="alert alert-info contact-alert" role="alert">
                     <i class="fa fa-check-circle" aria-hidden="true"></i>
                     <div>
                        Thank you! Your contact details were validated. Note: This local application does not send email or save contact form entries to the database; for recorded inquiries visible to Admin, please use <a href="Feedback_master.php" class="alert-link">Customer Feedback</a>.
                     </div>
                  </div>
               <?php elseif ($contactError !== ''): ?>
                  <div class="alert alert-danger contact-alert" role="alert">
                     <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                     <div><?php echo e($contactError); ?></div>
                  </div>
               <?php endif; ?>

               <form action="r_contact.php" method="post" id="request" class="dairy-form contact-form">
                  <?php echo csrf_field(); ?>
                  <div class="form-group">
                     <label for="rc_address">Address <span class="contact-required-dot" aria-hidden="true">*</span></label>
                     <div class="contact-input-wrap">
                        <span class="contact-input-icon" aria-hidden="true"><i class="fa fa-map-marker"></i></span>
                        <input id="rc_address" class="form-control" placeholder="Enter your address" type="text" name="Address" value="<?php echo e($addr); ?>" maxlength="150" required>
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="rc_email">Email <span class="contact-required-dot" aria-hidden="true">*</span></label>
                     <div class="contact-input-wrap">
                        <span class="contact-input-icon" aria-hidden="true"><i class="fa fa-envelope-o"></i></span>
                        <input id="rc_email" class="form-control" placeholder="Enter your email" type="email" name="Email" value="<?php echo e($email); ?>" maxlength="100" required>
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="rc_phone">Phone Number <span class="contact-required-dot" aria-hidden="true">*</span></label>
                     <div class="contact-input-wrap">
                        <span class="contact-input-icon" aria-hidden="true"><i class="fa fa-phone"></i></span>
                        <input id="rc_phone" class="form-control" placeholder="Enter phone number" type="tel" name="Phone_Number" value="<?php echo e($phone); ?>" pattern="[0-9+\-\s()]{7,15}" title="Enter a valid phone number" required>
                     </div>
                     <small class="contact-field-hint">Enter a 7–15 digit phone number (digits, spaces, +, -, or parentheses).</small>
                  </div>
                  <button class="btn-dairy btn-block btn-contact-submit mt-4" type="submit">
                     <i class="fa fa-paper-plane-o" aria-hidden="true"></i> Save
                  </button>
               </form>
            </div>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
