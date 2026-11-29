<?php
require_once __DIR__ . '/connect.php';
$currentUser = require_user($cn);
$user_id = (int)$currentUser['user_id'];

// Fetch cart items and calculate authoritative grand total while blocking expired items
$stmt = mysqli_prepare(
    $cn,
    'SELECT c.cart_id, c.order_qty, p.p_id, p.p_name, p.p_price, p.p_expdate
     FROM cart_master c
     INNER JOIN product_master p ON c.p_id = p.p_id
     WHERE c.user_id = ?
     ORDER BY c.cart_id ASC'
);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$checkoutItems = [];
$grand_total = 0;
$total_qty = 0;
$hasExpired = false;
while ($res && ($r = mysqli_fetch_assoc($res))) {
    if (!is_product_available($cn, $r)) {
        $hasExpired = true;
        continue;
    }
    $qty = (int)$r['order_qty'];
    $unitPrice = (int)$r['p_price'];
    $lineTotal = $qty * $unitPrice;
    $r['qty'] = $qty;
    $r['unit_price'] = $unitPrice;
    $r['line_total'] = $lineTotal;
    $checkoutItems[] = $r;
    $grand_total += $lineTotal;
    $total_qty += $qty;
}
mysqli_stmt_close($stmt);

if ($hasExpired) {
    header('Location: cart_view.php?error=' . urlencode('Your cart contains expired or unavailable items. Please remove them before proceeding to checkout.'));
    exit();
}

// Redirect back to cart if empty before sending any HTML output
if ($grand_total <= 0 || empty($checkoutItems)) {
    header('Location: cart_view.php?error=' . urlencode('Your cart is empty.'));
    exit();
}

// Generate single-use checkout nonce to prevent duplicate submissions
$_SESSION['checkout_nonce'] = bin2hex(random_bytes(16));
$checkoutError = isset($_GET['error']) ? (string)$_GET['error'] : '';
$oldDelivery = $_SESSION['checkout_old'] ?? [];
unset($_SESSION['checkout_old']);

$addrVal = $oldDelivery['user_address'] ?? (string)($currentUser['user_address'] ?? '');
$cityVal = $oldDelivery['user_city'] ?? (string)($currentUser['user_city'] ?? '');
$pinVal = $oldDelivery['user_pincode'] ?? (string)($currentUser['user_pincode'] ?? '');
$mobVal = $oldDelivery['user_mobile'] ?? (string)($currentUser['user_mobile'] ?? '');

include("rheader.php");
?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="r_home.php">Home</a> / <a href="cart_view.php">Cart</a> / Checkout &amp; Payment</div>
      <h1>Checkout &amp; Payment</h1>
      <p>Verify your delivery details, review your order summary, and complete the sandbox payment step.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <?php if ($checkoutError !== ''): ?>
         <div class="alert alert-danger" role="alert"><?php echo e($checkoutError); ?></div>
      <?php endif; ?>

      <form action="place_order.php" method="post" id="dummyPayForm" class="dairy-form" onsubmit="return false;">
         <?php echo csrf_field(); ?>
         <input type="hidden" name="checkout_nonce" value="<?php echo e($_SESSION['checkout_nonce']); ?>">
         <input type="hidden" name="transaction_id" id="transaction_id" value="">

         <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0">
               <div class="form-card mb-4">
                  <h2 class="mb-3" style="font-size:1.25rem;">1. Customer &amp; Delivery Information</h2>
                  <div class="row">
                     <div class="col-md-6 form-group">
                        <label>Customer Name</label>
                        <input type="text" class="form-control" value="<?php echo e($currentUser['user_name']); ?>" readonly style="background:var(--dairy-bg);">
                     </div>
                     <div class="col-md-6 form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" value="<?php echo e($currentUser['user_email']); ?>" readonly style="background:var(--dairy-bg);">
                     </div>
                     <div class="col-12 form-group">
                        <label for="chk_address">Delivery Address</label>
                        <textarea id="chk_address" name="user_address" class="form-control" maxlength="150" required style="min-height:80px;"><?php echo e($addrVal); ?></textarea>
                     </div>
                     <div class="col-md-4 form-group">
                        <label for="chk_city">City</label>
                        <input id="chk_city" type="text" name="user_city" class="form-control" value="<?php echo e($cityVal); ?>" maxlength="50" required>
                     </div>
                     <div class="col-md-4 form-group">
                        <label for="chk_pincode">Pincode</label>
                        <input id="chk_pincode" type="text" name="user_pincode" class="form-control" value="<?php echo e($pinVal); ?>" pattern="[0-9]{6}" maxlength="6" required>
                     </div>
                     <div class="col-md-4 form-group mb-md-0">
                        <label for="chk_mobile">Mobile</label>
                        <input id="chk_mobile" type="tel" name="user_mobile" class="form-control" value="<?php echo e($mobVal); ?>" pattern="[0-9]{10}" maxlength="10" required>
                     </div>
                  </div>
               </div>

               <div class="summary-card">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                     <h2 style="font-size:1.2rem;">2. Order Summary (<?php echo $total_qty; ?> items)</h2>
                     <a href="cart_view.php" class="btn-dairy-outline btn-sm">Edit Cart</a>
                  </div>
                  <?php foreach ($checkoutItems as $ci): ?>
                     <div class="summary-row" style="border-bottom:1px solid var(--dairy-surface-alt);">
                        <span><?php echo e($ci['p_name']); ?> &times; <?php echo $ci['qty']; ?></span>
                        <strong>₹<?php echo $ci['line_total']; ?></strong>
                     </div>
                  <?php endforeach; ?>
                  <div class="summary-row summary-total">
                     <span>Total Payable</span>
                     <span>₹<?php echo (int)$grand_total; ?></span>
                  </div>
               </div>
            </div>

            <div class="col-lg-6">
               <div class="form-card">
                  <div class="d-flex justify-content-between align-items-center mb-3 pb-3" style="border-bottom:1px solid var(--dairy-border);">
                     <div>
                        <h2 style="font-size:1.25rem;">3. Dummy Payment Gateway</h2>
                        <small class="text-muted">Simulated checkout for project demonstration</small>
                     </div>
                     <span class="badge badge-warning px-2 py-1">TEST / SANDBOX MODE</span>
                  </div>

                  <div class="p-3 mb-4 text-center" style="background:var(--dairy-bg);border:1px solid var(--dairy-border);border-radius:12px;">
                     <div style="font-size:0.84rem;color:var(--dairy-muted);font-weight:600;text-transform:uppercase;">Total Payable Amount</div>
                     <div style="font-size:2rem;font-weight:700;color:var(--dairy-success);">₹ <?php echo number_format($grand_total, 2); ?></div>
                  </div>

                  <div class="form-group">
                     <label for="payment_method">Select Payment Method</label>
                     <select name="payment_method" id="payment_method" class="form-control" onchange="toggleFields()">
                        <option value="UPI">UPI (GPay / PhonePe / Paytm)</option>
                        <option value="Card">Credit / Debit Card</option>
                        <option value="COD">Cash on Delivery</option>
                     </select>
                  </div>

                  <div id="upi_box" class="form-group">
                     <label for="upi_id_input">Dummy UPI ID</label>
                     <input type="text" id="upi_id_input" class="form-control" value="student@okicici" required>
                  </div>

                  <div id="card_box" style="display:none;">
                     <div class="form-group">
                        <label for="card_number_input">Dummy Card Number</label>
                        <input type="text" id="card_number_input" class="form-control" value="4111 1111 1111 1111" disabled>
                     </div>
                     <div class="row">
                        <div class="col-md-6 form-group">
                           <label for="card_exp_input">Expiry</label>
                           <input type="text" id="card_exp_input" class="form-control" value="12/28" disabled>
                        </div>
                        <div class="col-md-6 form-group">
                           <label for="card_cvv_input">CVV</label>
                           <input type="password" id="card_cvv_input" class="form-control" value="123" maxlength="3" disabled>
                        </div>
                     </div>
                  </div>

                  <div id="cod_box" class="alert alert-info" style="display:none;">
                     Cash on Delivery selected (simulated). Your order will be recorded without online charge.
                  </div>

                  <div id="payment_error_box" class="alert alert-danger" style="display:none;" role="alert"></div>

                  <div class="mt-4">
                     <button type="button" id="paySuccessBtn" onclick="simulateSuccess()" class="btn btn-success btn-block py-2 font-weight-bold mb-2">
                        Pay ₹<?php echo $grand_total; ?> (Simulate Success)
                     </button>
                     <button type="button" onclick="simulateFailure()" class="btn btn-outline-danger btn-block py-2 font-weight-bold mb-2">
                        Simulate Payment Failed
                     </button>
                     <a href="cart_view.php" class="btn-dairy-outline btn-block">Cancel &amp; Back to Cart</a>
                  </div>
               </div>
            </div>
         </div>
      </form>
   </div>
</section>

<script>
function toggleFields() {
    var method = document.getElementById("payment_method").value;
    var upiBox = document.getElementById("upi_box");
    var cardBox = document.getElementById("card_box");
    var codBox = document.getElementById("cod_box");
    var upiInput = document.getElementById("upi_id_input");
    var cardInputs = [
        document.getElementById("card_number_input"),
        document.getElementById("card_exp_input"),
        document.getElementById("card_cvv_input")
    ];

    upiBox.style.display = (method === "UPI") ? "block" : "none";
    cardBox.style.display = (method === "Card") ? "block" : "none";
    codBox.style.display = (method === "COD") ? "block" : "none";
    upiInput.disabled = (method !== "UPI");
    upiInput.required = (method === "UPI");
    for (var i = 0; i < cardInputs.length; i++) {
        cardInputs[i].disabled = (method !== "Card");
        cardInputs[i].required = (method === "Card");
    }
    document.getElementById("payment_error_box").style.display = "none";
}

function simulateSuccess() {
    var form = document.getElementById("dummyPayForm");
    var errBox = document.getElementById("payment_error_box");
    var payBtn = document.getElementById("paySuccessBtn");
    var method = document.getElementById("payment_method").value;

    var addr = document.getElementById("chk_address").value.trim();
    var city = document.getElementById("chk_city").value.trim();
    var pin = document.getElementById("chk_pincode").value.trim();
    var mob = document.getElementById("chk_mobile").value.trim();
    if (!addr || !city || !/^[0-9]{6}$/.test(pin) || !/^[0-9]{10}$/.test(mob)) {
        errBox.textContent = "Please provide a valid delivery address, city, 6-digit pincode, and 10-digit mobile number.";
        errBox.style.display = "block";
        return;
    }

    if (method === "UPI" && document.getElementById("upi_id_input").value.trim() === "") {
        errBox.textContent = "Please enter a Dummy UPI ID.";
        errBox.style.display = "block";
        return;
    }
    if (method === "Card") {
        if (
            document.getElementById("card_number_input").value.trim() === "" ||
            document.getElementById("card_exp_input").value.trim() === "" ||
            document.getElementById("card_cvv_input").value.trim() === ""
        ) {
            errBox.textContent = "Please fill in all Dummy Card fields.";
            errBox.style.display = "block";
            return;
        }
    }
    errBox.style.display = "none";
    var txn = "TXN" + Math.floor(100000 + Math.random() * 900000);
    document.getElementById("transaction_id").value = txn;
    alert("Dummy Payment Successful!\nTransaction ID: " + txn);
    payBtn.disabled = true;
    form.onsubmit = null;
    form.submit();
}

function simulateFailure() {
    alert("Payment Declined by Dummy Bank! Please try again.");
}
</script>

<?php include("footer.php"); ?>
