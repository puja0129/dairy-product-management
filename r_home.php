<?php include("rheader.php"); ?>

<section class="hero-section">
   <div class="container">
      <div id="carouselExampleIndicators" class="carousel slide hero-carousel-wrap" data-ride="carousel">
         <ol class="carousel-indicators">
            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
         </ol>
         <div class="carousel-inner">
            <div class="carousel-item active">
               <img class="hero-slide-img" src="images/photo.webp" alt="Fresh Dairy Selection">
               <div class="hero-overlay">
                  <div class="hero-caption-box">
                     <span class="hero-eyebrow">Welcome, <?php echo e($currentUser['user_name']); ?></span>
                     <h1>Fresh Dairy Essentials Ready to Order</h1>
                     <p>Browse pure milk, paneer, butter, cheese, ghee, and chilled dairy drinks from trusted brands.</p>
                     <div class="hero-actions">
                        <a href="r_view_product.php" class="btn-dairy">Browse Products</a>
                        <a href="cart_view.php" class="btn-dairy-outline">My Cart (<?php echo $cartItemQty; ?>)</a>
                     </div>
                  </div>
               </div>
            </div>
            <div class="carousel-item">
               <img class="hero-slide-img" src="images/slider3.jpg" alt="Milkshakes and Chilled Drinks">
               <div class="hero-overlay">
                  <div class="hero-caption-box">
                     <span class="hero-eyebrow">Chilled Beverages</span>
                     <h1>Milkshakes, Lassi &amp; Cold Coffee</h1>
                     <p>Add your favorite flavours directly to your cart and check out seamlessly.</p>
                     <div class="hero-actions">
                        <a href="r_view_category.php" class="btn-dairy">Shop Categories</a>
                        <a href="my_orders.php" class="btn-dairy-outline">My Orders</a>
                     </div>
                  </div>
               </div>
            </div>
            <div class="carousel-item">
               <img class="hero-slide-img" src="images/dairy.jpeg" alt="Everyday Dairy Pantry">
               <div class="hero-overlay">
                  <div class="hero-caption-box">
                     <span class="hero-eyebrow">Customer Portal</span>
                     <h1>Trusted Quality Across 12+ Brands</h1>
                     <p>Inspect product descriptions, manufacturing dates, and expiry dates before every order.</p>
                     <div class="hero-actions">
                        <a href="r_view_product.php" class="btn-dairy">View All Products</a>
                        <a href="Feedback_master.php" class="btn-dairy-outline">Send Feedback</a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
         </a>
         <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
         </a>
      </div>
   </div>
</section>

<section class="highlights-strip">
   <div class="container">
      <div class="surface-card home-search-card mb-4">
         <?php $homeCats = fetch_active_categories($cn, 'name'); ?>
         <form action="r_view_product.php" method="get" class="dairy-form">
            <div class="row align-items-center">
               <div class="col-lg-6 col-md-12 mb-2 mb-lg-0">
                  <div class="search-input-icon-wrap">
                     <i class="fa fa-search search-field-icon" aria-hidden="true"></i>
                     <input type="text" name="q" class="form-control" placeholder="Search dairy products (e.g. Amul Butter, Paneer, Lassi, Milk)..." aria-label="Search dairy products">
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                  <select name="pc_id" class="form-control" aria-label="Filter search by category">
                     <option value="">All Categories</option>
                     <?php foreach ($homeCats as $hc): ?>
                        <option value="<?php echo (int)$hc['pc_id']; ?>"><?php echo e($hc['pc_name']); ?> (<?php echo (int)$hc['product_count']; ?>)</option>
                     <?php endforeach; ?>
                  </select>
               </div>
               <div class="col-lg-3 col-md-6">
                  <button type="submit" class="btn-dairy btn-block"><i class="fa fa-search" aria-hidden="true"></i> Search Products</button>
               </div>
            </div>
         </form>
      </div>

      <div class="row">
         <div class="col-lg-3 col-sm-6 mb-3 mb-lg-0">
            <a href="r_view_category.php" class="highlight-card">
               <span class="highlight-icon"><i class="fa fa-th-large" aria-hidden="true"></i></span>
               <div>
                  <h3>Categories</h3>
                  <p>Browse milk, butter, paneer, ghee, dahi &amp; more.</p>
               </div>
            </a>
         </div>
         <div class="col-lg-3 col-sm-6 mb-3 mb-lg-0">
            <a href="r_view_brand.php" class="highlight-card">
               <span class="highlight-icon"><i class="fa fa-tags" aria-hidden="true"></i></span>
               <div>
                  <h3>Brands</h3>
                  <p>Amul, Mahi, Nestle, Vadilal, Havmor &amp; more.</p>
               </div>
            </a>
         </div>
         <div class="col-lg-3 col-sm-6 mb-3 mb-sm-0">
            <a href="cart_view.php" class="highlight-card">
               <span class="highlight-icon"><i class="fa fa-shopping-cart" aria-hidden="true"></i></span>
               <div>
                  <h3>My Cart (<?php echo $cartItemQty; ?>)</h3>
                  <p>Update item quantities and proceed to checkout.</p>
               </div>
            </a>
         </div>
         <div class="col-lg-3 col-sm-6">
            <a href="my_orders.php" class="highlight-card">
               <span class="highlight-icon"><i class="fa fa-list-alt" aria-hidden="true"></i></span>
               <div>
                  <h3>My Orders</h3>
                  <p>Review your placed order history and details.</p>
               </div>
            </a>
         </div>
      </div>
   </div>
</section>

<section class="section-block">
   <div class="container">
      <div class="section-header">
         <div>
            <h2>Quick Categories</h2>
            <p>Select a category to filter products right away.</p>
         </div>
         <a href="r_view_category.php" class="btn-dairy-outline">All Categories</a>
      </div>
      <div class="category-chip-bar">
         <a class="category-chip active" href="r_view_product.php">All Products</a>
         <?php
            $popularCats = fetch_active_categories($cn, 'popular', 12);
            foreach ($popularCats as $catRow) {
         ?>
            <a class="category-chip" href="r_view_product.php?pc_id=<?php echo (int)$catRow['pc_id']; ?>">
               <?php echo e($catRow['pc_name']); ?> <span class="chip-count"><?php echo (int)$catRow['product_count']; ?></span>
            </a>
         <?php } ?>
      </div>

      <div class="section-header mt-4">
         <div>
            <h2>New Arrivals</h2>
            <p>Click any product to view details and add to your cart.</p>
         </div>
         <a href="r_view_product.php" class="btn-dairy">View All Products</a>
      </div>

      <div class="row">
         <?php
            $q = "SELECT p.*, c.pc_name, b.pb_name
                  FROM product_master p
                  LEFT JOIN product_category c ON p.pc_id = c.pc_id
                  LEFT JOIN product_brand b ON p.pb_id = b.pb_id
                  WHERE " . active_product_sql_condition('p') . "
                  ORDER BY rand() LIMIT 6";
            $res = mysqli_query($cn, $q);
            while ($res && ($row = mysqli_fetch_assoc($res))) {
         ?>
            <div class="col-lg-4 col-sm-6 mb-4">
               <article class="product-card">
                  <a class="product-card-img-wrap" href="r_view_product_detail.php?p_id=<?php echo (int)$row['p_id']; ?>">
                     <img src="<?php echo e($row['prod_photo']); ?>" alt="<?php echo e($row['p_name']); ?>">
                  </a>
                  <div class="product-card-body">
                     <div class="product-card-meta">
                        <?php echo e($row['pb_name'] ?? 'Dairy'); ?> &middot; <?php echo e($row['pc_name'] ?? 'Product'); ?>
                     </div>
                     <h3 class="product-card-title">
                        <a href="r_view_product_detail.php?p_id=<?php echo (int)$row['p_id']; ?>" style="color:inherit;">
                           <?php echo e($row['p_name']); ?>
                        </a>
                     </h3>
                     <p class="product-card-desc"><?php echo e(truncate_text((string)$row['p_description'], 85)); ?></p>
                     <div class="product-card-footer">
                        <span class="product-price-tag">₹<?php echo e($row['p_price']); ?></span>
                        <a href="r_view_product_detail.php?p_id=<?php echo (int)$row['p_id']; ?>" class="btn-dairy-dark btn-sm">Add / Details</a>
                     </div>
                  </div>
               </article>
            </div>
         <?php } ?>
      </div>
   </div>
</section>

<?php include("footer.php"); ?>
