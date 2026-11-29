      </main>
<?php if (!empty($isAdminLayout)): ?>
      <footer class="admin-footer">
         <span>&copy; 2026 FreshDairy Management Panel. All Rights Reserved.</span>
         <span>Designed by Dabhi Kajal S. &middot; <a href="index.php">View Customer Store</a></span>
      </footer>
         </div>
      </div>
<?php else: ?>
      <footer class="site-footer">
         <div class="container">
            <div class="row">
               <div class="col-md-5 mb-4 mb-md-0">
                  <div class="brand-lockup mb-3">
                     <span class="brand-logo-wrap"><img src="images/l3.png" alt="FreshDairy Logo"></span>
                     <span class="brand-title">
                        <strong>FreshDairy</strong>
                        <span>Quality Dairy Store</span>
                     </span>
                  </div>
                  <p style="font-size:0.88rem;max-width:360px;margin:0;">
                     Fresh milk, butter, paneer, ghee, dahi, ice cream, and milkshakes sourced from trusted dairy brands.
                  </p>
               </div>
               <div class="col-6 col-md-3 mb-4 mb-md-0">
                  <div class="footer-heading">Explore</div>
                  <ul class="footer-links">
                     <?php if (!empty($_SESSION['username'])): ?>
                        <li><a href="admin_home.php">Dashboard</a></li>
                        <li><a href="product_category_view.php">Categories</a></li>
                        <li><a href="Product_Brand_view.php">Brands</a></li>
                        <li><a href="product_master_view.php">Products</a></li>
                     <?php elseif (!empty($_SESSION['r_username'])): ?>
                        <li><a href="r_home.php">Home</a></li>
                        <li><a href="r_view_category.php">Categories</a></li>
                        <li><a href="r_view_brand.php">Brands</a></li>
                        <li><a href="cart_view.php">My Cart</a></li>
                        <li><a href="my_orders.php">My Orders</a></li>
                     <?php else: ?>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="v_view_category.php">Categories</a></li>
                        <li><a href="v_view_brand.php">Brands</a></li>
                        <li><a href="v_view_product.php">All Products</a></li>
                     <?php endif; ?>
                  </ul>
               </div>
               <div class="col-6 col-md-4">
                  <div class="footer-heading">Account &amp; Help</div>
                  <ul class="footer-links">
                     <?php if (!empty($_SESSION['username'])): ?>
                        <li><a href="order_master_view.php">Orders</a></li>
                        <li><a href="user_master_view.php">Users</a></li>
                        <li><a href="feedback_master_view.php">Feedback</a></li>
                        <li><a href="logout.php">Logout</a></li>
                     <?php elseif (!empty($_SESSION['r_username'])): ?>
                        <li><a href="r_about.php">About Us</a></li>
                        <li><a href="Feedback_master.php">Send Feedback</a></li>
                        <li><a href="r_contact.php">Contact Us</a></li>
                        <li><a href="logout.php">Logout</a></li>
                     <?php else: ?>
                        <li><a href="v_about.php">About Us</a></li>
                        <li><a href="v_contact.php">Contact Us</a></li>
                        <li><a href="user_master.php">Create Account</a></li>
                        <li><a href="login.php">Sign In</a></li>
                     <?php endif; ?>
                  </ul>
               </div>
            </div>
            <div class="footer-bottom text-center">
               &copy; 2026 FreshDairy. All Rights Reserved. Designed by Dabhi Kajal S.
            </div>
         </div>
      </footer>
<?php endif; ?>

      <script src="js/jquery.min.js"></script>
      <script src="js/bootstrap.bundle.min.js"></script>
<?php if (!empty($isAdminLayout)): ?>
      <script>
      (function () {
          var sidebar = document.getElementById('adminSidebar');
          var toggle = document.getElementById('adminSidebarToggle');
          var closeBtn = document.getElementById('adminSidebarClose');
          var backdrop = document.getElementById('adminSidebarBackdrop');
          if (!sidebar || !toggle) {
              return;
          }
          function setOpen(open) {
              sidebar.classList.toggle('open', open);
              if (backdrop) {
                  backdrop.classList.toggle('show', open);
              }
              toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
          }
          toggle.addEventListener('click', function () {
              setOpen(!sidebar.classList.contains('open'));
          });
          if (closeBtn) {
              closeBtn.addEventListener('click', function () { setOpen(false); });
          }
          if (backdrop) {
              backdrop.addEventListener('click', function () { setOpen(false); });
          }
          document.addEventListener('keydown', function (ev) {
              if (ev.key === 'Escape' && sidebar.classList.contains('open')) {
                  setOpen(false);
              }
          });
      })();
      </script>
<?php endif; ?>
   </body>
</html>
