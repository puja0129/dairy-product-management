<?php
include("rheader.php");
$type = (string)($_GET['type'] ?? '');
$orderSummary = $_SESSION['last_order_summary'] ?? null;
if ($type === 'order' && $orderSummary) {
    unset($_SESSION['last_order_summary']);
}
?>

<section class="section-block">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-8">
            <div class="form-card text-center">
               <div class="mb-3">
                  <span class="highlight-icon" style="width:60px;height:60px;font-size:1.6rem;background:var(--dairy-surface-alt);color:var(--dairy-success);border-radius:50%;">
                     <i class="fa fa-check" aria-hidden="true"></i>
                  </span>
               </div>

               <?php if ($type === 'order' && is_array($orderSummary)): ?>
                  <h1 style="font-size:1.85rem;margin-bottom:8px;">Order Confirmed!</h1>
                  <p class="text-muted mb-4">Your dairy order has been placed and saved to your account history.</p>

                  <div class="text-left p-4 mb-4" style="background:var(--dairy-bg);border:1px solid var(--dairy-border);border-radius:14px;">
                     <div class="row mb-3">
                        <div class="col-sm-6 mb-2 mb-sm-0">
                           <small class="text-muted text-uppercase d-block font-weight-bold">Order Reference(s)</small>
                           <strong>#<?php echo e(implode(', #', $orderSummary['order_ids'])); ?></strong>
                        </div>
                        <div class="col-sm-6">
                           <small class="text-muted text-uppercase d-block font-weight-bold">Order Date</small>
                           <strong><?php echo e($orderSummary['order_date']); ?></strong>
                        </div>
                     </div>
                     <div class="row mb-3">
                        <div class="col-sm-6 mb-2 mb-sm-0">
                           <small class="text-muted text-uppercase d-block font-weight-bold">Payment Simulation</small>
                           <strong><?php echo e($orderSummary['payment_method']); ?> (<?php echo e($orderSummary['transaction_id']); ?>)</strong>
                        </div>
                        <div class="col-sm-6">
                           <small class="text-muted text-uppercase d-block font-weight-bold">Total Amount</small>
                           <strong style="color:var(--dairy-success);font-size:1.1rem;">₹<?php echo (int)$orderSummary['grand_total']; ?></strong>
                        </div>
                     </div>
                     <div class="mb-3">
                        <small class="text-muted text-uppercase d-block font-weight-bold">Delivery Details</small>
                        <span>
                           <?php echo e($orderSummary['delivery']['user_address']); ?>,
                           <?php echo e($orderSummary['delivery']['user_city']); ?> -
                           <?php echo e($orderSummary['delivery']['user_pincode']); ?>
                           (Mobile: <?php echo e($orderSummary['delivery']['user_mobile']); ?>)
                        </span>
                     </div>
                     <div class="table-responsive">
                        <table class="table table-sm dairy-table mb-0">
                           <thead>
                              <tr>
                                 <th>Product</th>
                                 <th>Qty</th>
                                 <th>Amount</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php foreach ($orderSummary['items'] as $oi): ?>
                                 <tr>
                                    <td><?php echo e($oi['p_name']); ?></td>
                                    <td><?php echo (int)$oi['order_qty']; ?></td>
                                    <td><strong>₹<?php echo (int)$oi['line_total']; ?></strong></td>
                                 </tr>
                              <?php endforeach; ?>
                           </tbody>
                        </table>
                     </div>
                  </div>
               <?php elseif ($type === 'feedback'): ?>
                  <h1 style="font-size:1.85rem;margin-bottom:8px;">Feedback Received!</h1>
                  <p class="text-muted mb-4">Thank you for sharing your feedback with FreshDairy.</p>
               <?php else: ?>
                  <h1 style="font-size:1.85rem;margin-bottom:8px;">Thank You!</h1>
                  <p class="text-muted mb-4">Your submission has been completed and recorded successfully.</p>
               <?php endif; ?>

               <div class="mb-4 p-3" style="background:#FFFFFF;border:1px solid var(--dairy-border);border-radius:14px;">
                  <img class="img-fluid mx-auto d-block" style="max-height:220px;width:auto;" src="images/t10.png" alt="Thank You">
               </div>

               <div class="d-flex flex-wrap justify-content-center" style="gap:10px;">
                  <a href="my_orders.php" class="btn-dairy">View My Orders</a>
                  <a href="r_home.php" class="btn-dairy-outline">Continue Shopping</a>
                  <a href="Feedback_master.php" class="btn-dairy-outline">Send Feedback</a>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php");?>
