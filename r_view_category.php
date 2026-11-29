<?php
include("rheader.php");
render_category_directory_section(
    $cn,
    'r_home.php',
    'r_view_product.php',
    'Select a category to browse active products and add them to your cart.'
);
include("footer.php");
?>
