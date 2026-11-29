<?php include("rheader.php");?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="r_home.php">Home</a> / Brands</div>
      <h1>Dairy Brands</h1>
      <p>Choose your favorite brand to view its complete dairy collection.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <div class="row">
         <?php
            $q = "SELECT * FROM product_brand ORDER BY pb_name ASC";
            $res = mysqli_query($cn, $q);
            $hasBrands = false;
            while ($res && ($row = mysqli_fetch_assoc($res))) {
               $hasBrands = true;
         ?>
            <div class="col-lg-4 col-sm-6 mb-4">
               <article class="product-card">
                  <a class="brand-card-img-wrap" href="r_view_product.php?pb_id=<?php echo (int)$row['pb_id']; ?>">
                     <img src="<?php echo e($row['pb_logo']); ?>" alt="<?php echo e($row['pb_name']); ?>">
                  </a>
                  <div class="product-card-body">
                     <h3 class="product-card-title">
                        <a href="r_view_product.php?pb_id=<?php echo (int)$row['pb_id']; ?>" style="color:inherit;">
                           <?php echo e($row['pb_name']); ?>
                        </a>
                     </h3>
                     <p class="product-card-desc"><?php echo e(truncate_text((string)$row['pb_description'], 115)); ?></p>
                     <div class="product-card-footer">
                        <span class="text-muted" style="font-size:0.82rem;">Verified Brand</span>
                        <a href="r_view_product.php?pb_id=<?php echo (int)$row['pb_id']; ?>" class="btn-dairy-dark btn-sm">View Products</a>
                     </div>
                  </div>
               </article>
            </div>
         <?php
            }
            if (!$hasBrands):
         ?>
            <div class="col-12">
               <div class="empty-state">
                  <i class="fa fa-tag" aria-hidden="true"></i>
                  <h3>No Brands Available</h3>
                  <p>Brands will appear here once added.</p>
               </div>
            </div>
         <?php endif; ?>
      </div>
   </div>
</section>

<?php include("footer.php");?>
