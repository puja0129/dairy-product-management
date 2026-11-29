<?php include("rheader.php");?>
<?php
$error = isset($_GET['error']) ? (string)$_GET['error'] : '';
$msg = isset($_GET['msg']) ? (string)$_GET['msg'] : '';

$stmt = mysqli_prepare(
    $cn,
    'SELECT c.cart_id, c.order_qty, p.p_id, p.p_name, p.p_price, p.p_expdate, p.prod_photo
     FROM cart_master c
     INNER JOIN product_master p ON c.p_id = p.p_id
     WHERE c.user_id = ?
     ORDER BY c.cart_id ASC'
);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$cartItems = [];
$total = 0;
$totalQty = 0;
$hasExpiredItems = false;
while ($res && ($row = mysqli_fetch_assoc($res))) {
    $isAvailable = is_product_available($cn, $row);
    $unitPrice = (int)$row['p_price'];
    $qty = (int)$row['order_qty'];
    $lineTotal = $unitPrice * $qty;
    $row['unit_price'] = $unitPrice;
    $row['qty'] = $qty;
    $row['line_total'] = $lineTotal;
    $row['is_available'] = $isAvailable;
    $cartItems[] = $row;
    if ($isAvailable) {
        $total += $lineTotal;
        $totalQty += $qty;
    } else {
        $hasExpiredItems = true;
    }
}
mysqli_stmt_close($stmt);
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="r_home.php">Home</a> / My Cart</div>
      <h1>Your Shopping Cart</h1>
      <p>Adjust quantities, remove items, or proceed to checkout.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <?php if ($error !== ''): ?>
         <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
      <?php elseif ($msg === 'removed'): ?>
         <div class="alert alert-success" role="alert">Item removed from cart.</div>
      <?php elseif ($msg === 'updated'): ?>
         <div class="alert alert-success" role="alert">Cart quantity updated.</div>
      <?php endif; ?>

      <?php if ($hasExpiredItems): ?>
         <div class="alert alert-warning" role="alert">
            One or more items in your cart have passed their expiry date and cannot be purchased. Please remove expired items before proceeding to checkout.
         </div>
      <?php endif; ?>

      <?php if (empty($cartItems)): ?>
         <div class="empty-state">
            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
            <h3>Your cart is empty.</h3>
            <p>Browse our dairy catalog to add fresh items to your cart.</p>
            <div class="d-flex flex-wrap justify-content-center" style="gap:10px;">
               <a href="r_home.php" class="btn-dairy">Back To Shopping</a>
               <a href="my_orders.php" class="btn-dairy-outline">View My Orders</a>
            </div>
         </div>
      <?php else: ?>
         <div class="row">
            <div class="col-lg-8 mb-4 mb-lg-0">
               <div class="table-card">
                  <div class="table-card-header">
                     <h3>Cart Items (<?php echo count($cartItems); ?>)</h3>
                     <a href="r_home.php" class="btn-dairy-outline btn-sm">Back To Shopping</a>
                  </div>
                  <div class="table-responsive">
                     <table class="table dairy-table">
                        <thead>
                           <tr>
                              <th>Product</th>
                              <th>Price</th>
                              <th>Quantity</th>
                              <th>Line Total</th>
                              <th>Remove</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php foreach ($cartItems as $item): ?>
                              <tr>
                                 <td>
                                    <div class="d-flex align-items-center" style="gap:12px;min-width:185px;">
                                       <span class="thumb-box">
                                          <img src="<?php echo e($item['prod_photo']); ?>" alt="<?php echo e($item['p_name']); ?>">
                                       </span>
                                       <div>
                                          <a href="r_view_product_detail.php?p_id=<?php echo (int)$item['p_id']; ?>" style="font-weight:600;color:var(--dairy-espresso);">
                                             <?php echo e($item['p_name']); ?>
                                          </a>
                                          <?php if (!$item['is_available']): ?>
                                             <div><span class="badge badge-danger mt-1">Expired / Unavailable (Exp: <?php echo e($item['p_expdate']); ?>)</span></div>
                                          <?php endif; ?>
                                       </div>
                                    </div>
                                 </td>
                                 <td>₹<?php echo $item['unit_price']; ?></td>
                                 <td>
                                    <?php if ($item['is_available']): ?>
                                       <form action="cart_update_code.php" method="post" class="d-flex align-items-center" style="gap:6px;min-width:140px;">
                                          <?php echo csrf_field(); ?>
                                          <input type="hidden" name="cart_id" value="<?php echo (int)$item['cart_id']; ?>">
                                          <input type="number" name="order_qty" value="<?php echo $item['qty']; ?>" min="1" max="1000" required class="form-control form-control-sm" style="width:72px;text-align:center;" aria-label="Quantity for <?php echo e($item['p_name']); ?>">
                                          <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                                       </form>
                                    <?php else: ?>
                                       <span class="text-danger" style="font-size:0.84rem;font-weight:600;">Unavailable</span>
                                    <?php endif; ?>
                                 </td>
                                 <td><strong><?php echo $item['is_available'] ? '₹' . $item['line_total'] : '—'; ?></strong></td>
                                 <td>
                                    <form action="cart_master_delete_code.php" method="post" onsubmit="return confirm('Remove this item from cart?');" style="display:inline;">
                                       <?php echo csrf_field(); ?>
                                       <input type="hidden" name="cart_id" value="<?php echo (int)$item['cart_id']; ?>">
                                       <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                 </td>
                              </tr>
                           <?php endforeach; ?>
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>

            <div class="col-lg-4">
               <div class="summary-card">
                  <h3 class="mb-3" style="font-size:1.15rem;">Order Summary</h3>
                  <div class="summary-row">
                     <span>Distinct Products</span>
                     <span><?php echo count($cartItems); ?></span>
                  </div>
                  <div class="summary-row">
                     <span>Total Quantity</span>
                     <span><?php echo $totalQty; ?></span>
                  </div>
                  <div class="summary-row summary-total">
                     <span>Total Amount</span>
                     <span>₹<?php echo (int)$total; ?></span>
                  </div>
                  <div class="mt-4">
                     <?php if ($hasExpiredItems || $total <= 0): ?>
                        <button type="button" class="btn-dairy btn-block" disabled style="opacity:0.6;cursor:not-allowed;">Remove Expired Items to Checkout</button>
                     <?php else: ?>
                        <form action="payment.php" method="post">
                           <?php echo csrf_field(); ?>
                           <button type="submit" class="btn-dairy btn-block">Proceed to Checkout</button>
                        </form>
                     <?php endif; ?>
                     <a href="r_home.php" class="btn-dairy-outline btn-block mt-2">Continue Shopping</a>
                  </div>
               </div>
            </div>
         </div>
      <?php endif; ?>
   </div>
</section>

<?php include("footer.php");?>
