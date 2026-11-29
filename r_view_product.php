<?php
include("rheader.php");
$pc_id = isset($_GET['pc_id']) && (int)$_GET['pc_id'] > 0 ? (int)$_GET['pc_id'] : null;
$pb_id = isset($_GET['pb_id']) && (int)$_GET['pb_id'] > 0 ? (int)$_GET['pb_id'] : null;
$search = trim((string)($_GET['q'] ?? ($_GET['search'] ?? '')));
$catalog = fetch_catalog_products($cn, $pc_id, $pb_id, $search);

render_product_catalog_section($cn, $catalog, [
    'base_page' => 'r_view_product.php',
    'detail_page' => 'r_view_product_detail.php',
    'home_page' => 'r_home.php',
    'cta_label' => 'Add / Details',
    'id_prefix' => 'rp',
    'pc_id' => $pc_id,
    'pb_id' => $pb_id,
    'search' => $search,
]);

include("footer.php");
?>
