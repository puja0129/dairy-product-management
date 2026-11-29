<?php
/**
 * Shared security, authentication, validation, and output helpers.
 */

if (!function_exists('ensure_session')) {
    function ensure_session(): void
    {
        if (!headers_sent()) {
            header('X-Content-Type-Options: nosniff');
            header('X-Frame-Options: SAMEORIGIN');
            header('Referrer-Policy: same-origin');
        }
        if (session_status() === PHP_SESSION_NONE) {
            if (!headers_sent()) {
                ini_set('session.use_strict_mode', '1');
                ini_set('session.use_only_cookies', '1');
                session_set_cookie_params([
                    'lifetime' => 0,
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }
            session_start();
        }
    }
}

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('str_len')) {
    function str_len(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    }
}

if (!function_exists('truncate_text')) {
    function truncate_text(string $text, int $maxLen = 95): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', $text) ?? '');
        if (str_len($clean) <= $maxLen) {
            return $clean;
        }
        $slice = function_exists('mb_substr') ? mb_substr($clean, 0, $maxLen - 3, 'UTF-8') : substr($clean, 0, $maxLen - 3);
        return rtrim($slice) . '...';
    }
}

if (!function_exists('get_db_today')) {
    /**
     * Dynamically resolve the active database server date (YYYY-MM-DD).
     */
    function get_db_today(mysqli $cn): string
    {
        static $cachedToday = null;
        if ($cachedToday !== null) {
            return $cachedToday;
        }
        $res = mysqli_query($cn, 'SELECT CURDATE() AS today');
        if ($res && ($row = mysqli_fetch_assoc($res)) && !empty($row['today'])) {
            $cachedToday = (string)$row['today'];
            return $cachedToday;
        }
        $cachedToday = date('Y-m-d');
        return $cachedToday;
    }
}

if (!function_exists('active_product_sql_condition')) {
    /**
     * Reusable SQL condition matching non-expired active products against DB CURDATE().
     */
    function active_product_sql_condition(string $alias = 'p'): string
    {
        return "({$alias}.p_expdate REGEXP '^[0-9]{4}-[0-9]{2}-[0-9]{2}$' AND {$alias}.p_expdate >= CURDATE())";
    }
}

if (!function_exists('is_product_available')) {
    /**
     * Check whether a product row is valid and not past its expiry date.
     */
    function is_product_available(mysqli $cn, array $product): bool
    {
        $expDate = trim((string)($product['p_expdate'] ?? ''));
        if (!is_valid_ymd_date($expDate)) {
            return false;
        }
        return $expDate >= get_db_today($cn);
    }
}

if (!function_exists('fetch_active_categories')) {
    /**
     * Fetch product categories that contain at least one non-expired active product.
     * Supports ordering by 'name' (alphabetical) or 'popular' (product count desc, name asc).
     */
    function fetch_active_categories(mysqli $cn, string $orderBy = 'name', int $limit = 0): array
    {
        $orderSql = ($orderBy === 'popular')
            ? 'ORDER BY product_count DESC, c.pc_name ASC'
            : 'ORDER BY c.pc_name ASC';
        $sql = "SELECT c.pc_id, c.pc_name, c.pc_description, COUNT(p.p_id) AS product_count
                FROM product_category c
                INNER JOIN product_master p ON p.pc_id = c.pc_id AND " . active_product_sql_condition('p') . "
                GROUP BY c.pc_id, c.pc_name, c.pc_description
                {$orderSql}";
        if ($limit > 0) {
            $sql .= ' LIMIT ' . (int)$limit;
        }
        $rows = [];
        $res = mysqli_query($cn, $sql);
        while ($res && ($row = mysqli_fetch_assoc($res))) {
            $rows[] = $row;
        }
        return $rows;
    }
}

if (!function_exists('fetch_active_brands')) {
    /**
     * Fetch product brands that contain at least one non-expired active product.
     */
    function fetch_active_brands(mysqli $cn): array
    {
        $sql = "SELECT b.pb_id, b.pb_name, b.pb_description, b.pb_logo, COUNT(p.p_id) AS product_count
                FROM product_brand b
                INNER JOIN product_master p ON p.pb_id = b.pb_id AND " . active_product_sql_condition('p') . "
                GROUP BY b.pb_id, b.pb_name, b.pb_description, b.pb_logo
                ORDER BY b.pb_name ASC";
        $rows = [];
        $res = mysqli_query($cn, $sql);
        while ($res && ($row = mysqli_fetch_assoc($res))) {
            $rows[] = $row;
        }
        return $rows;
    }
}

if (!function_exists('build_catalog_url')) {
    /**
     * Build a clean GET URL for product search / category / brand pages.
     */
    function build_catalog_url(string $basePage, ?int $pc_id = null, ?int $pb_id = null, string $search = ''): string
    {
        $query = [];
        if ($pc_id !== null && $pc_id > 0) {
            $query['pc_id'] = $pc_id;
        }
        if ($pb_id !== null && $pb_id > 0) {
            $query['pb_id'] = $pb_id;
        }
        $search = trim($search);
        if ($search !== '') {
            $query['q'] = $search;
        }
        return !empty($query) ? ($basePage . '?' . http_build_query($query)) : $basePage;
    }
}

if (!function_exists('fetch_catalog_products')) {
    /**
     * Fetch active (non-expired) products joined with category and brand names,
     * supporting category filter (pc_id), brand filter (pb_id), and multi-word case-insensitive keyword search.
     * Returns ['title', 'products', 'category_name', 'brand_name', 'invalid_category', 'invalid_brand'].
     */
    function fetch_catalog_products(mysqli $cn, ?int $pc_id = null, ?int $pb_id = null, string $search = ''): array
    {
        $titleParts = [];
        $where = [active_product_sql_condition('p')];
        $types = '';
        $params = [];
        $categoryName = null;
        $brandName = null;
        $invalidCategory = false;
        $invalidBrand = false;

        if ($pc_id !== null && $pc_id > 0) {
            $catStmt = mysqli_prepare($cn, 'SELECT pc_name FROM product_category WHERE pc_id = ? LIMIT 1');
            if ($catStmt) {
                mysqli_stmt_bind_param($catStmt, 'i', $pc_id);
                mysqli_stmt_execute($catStmt);
                $catRes = mysqli_stmt_get_result($catStmt);
                $catRow = $catRes ? mysqli_fetch_assoc($catRes) : null;
                mysqli_stmt_close($catStmt);
                if ($catRow) {
                    $categoryName = (string)$catRow['pc_name'];
                    $titleParts[] = $categoryName;
                } else {
                    $invalidCategory = true;
                    $titleParts[] = 'Category Not Found';
                }
            }
            $where[] = 'p.pc_id = ?';
            $types .= 'i';
            $params[] = $pc_id;
        }

        if ($pb_id !== null && $pb_id > 0) {
            $brandStmt = mysqli_prepare($cn, 'SELECT pb_name FROM product_brand WHERE pb_id = ? LIMIT 1');
            if ($brandStmt) {
                mysqli_stmt_bind_param($brandStmt, 'i', $pb_id);
                mysqli_stmt_execute($brandStmt);
                $brandRes = mysqli_stmt_get_result($brandStmt);
                $brandRow = $brandRes ? mysqli_fetch_assoc($brandRes) : null;
                mysqli_stmt_close($brandStmt);
                if ($brandRow) {
                    $brandName = (string)$brandRow['pb_name'];
                    $titleParts[] = $brandName;
                } else {
                    $invalidBrand = true;
                    $titleParts[] = 'Brand Not Found';
                }
            }
            $where[] = 'p.pb_id = ?';
            $types .= 'i';
            $params[] = $pb_id;
        }

        $search = trim($search);
        if ($search !== '') {
            $rawTokens = preg_split('/\s+/u', $search) ?: [];
            $tokens = array_slice(array_values(array_filter($rawTokens, fn($t) => $t !== '')), 0, 8);
            foreach ($tokens as $tok) {
                $escaped = strtr($tok, ['\\' => '\\\\', '%' => '\\%', '_' => '\\_']);
                $like = '%' . $escaped . '%';
                $where[] = "(LOWER(p.p_name) LIKE LOWER(?) OR LOWER(p.p_description) LIKE LOWER(?) OR LOWER(COALESCE(c.pc_name, '')) LIKE LOWER(?) OR LOWER(COALESCE(b.pb_name, '')) LIKE LOWER(?))";
                $types .= 'ssss';
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
            }
            $titleParts[] = 'Search: "' . $search . '"';
        }

        $title = !empty($titleParts) ? implode(' — ', $titleParts) : 'All Dairy Products';
        $sql = 'SELECT p.*, c.pc_name, b.pb_name
                FROM product_master p
                LEFT JOIN product_category c ON p.pc_id = c.pc_id
                LEFT JOIN product_brand b ON p.pb_id = b.pb_id';
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY p.p_id DESC';

        $products = [];
        if (!empty($params)) {
            $stmt = mysqli_prepare($cn, $sql);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, $types, ...$params);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                while ($res && ($row = mysqli_fetch_assoc($res))) {
                    $products[] = $row;
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            $res = mysqli_query($cn, $sql);
            while ($res && ($row = mysqli_fetch_assoc($res))) {
                $products[] = $row;
            }
        }

        return [
            'title' => $title,
            'products' => $products,
            'category_name' => $categoryName,
            'brand_name' => $brandName,
            'invalid_category' => $invalidCategory,
            'invalid_brand' => $invalidBrand,
        ];
    }
}

if (!function_exists('is_nav_active')) {
    function is_nav_active(array $pages): string
    {
        $current = strtolower(basename((string)($_SERVER['PHP_SELF'] ?? '')));
        foreach ($pages as $page) {
            if ($current === strtolower($page)) {
                return 'active';
            }
        }
        return '';
    }
}

if (!function_exists('get_user_cart_count')) {
    function get_user_cart_count(mysqli $cn, int $userId): int
    {
        if ($userId <= 0) {
            return 0;
        }
        $stmt = mysqli_prepare(
            $cn,
            'SELECT COALESCE(SUM(c.order_qty), 0) AS total_qty
             FROM cart_master c
             INNER JOIN product_master p ON c.p_id = p.p_id
             WHERE c.user_id = ?'
        );
        if (!$stmt) {
            return 0;
        }
        mysqli_stmt_bind_param($stmt, 'i', $userId);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);
        return (int)($row['total_qty'] ?? 0);
    }
}

if (!function_exists('is_valid_ymd_date')) {
    function is_valid_ymd_date(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        return $dt !== false && $dt->format('Y-m-d') === $date;
    }
}

if (!function_exists('record_exists_by_id')) {
    function record_exists_by_id(mysqli $cn, string $table, string $column, int $id): bool
    {
        $allowed = [
            'product_category' => 'pc_id',
            'product_brand' => 'pb_id',
            'product_master' => 'p_id',
            'user_master' => 'user_id',
        ];
        if (!isset($allowed[$table]) || $allowed[$table] !== $column || $id <= 0) {
            return false;
        }
        $stmt = mysqli_prepare($cn, "SELECT 1 FROM {$table} WHERE {$column} = ? LIMIT 1");
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $found = $res && mysqli_num_rows($res) > 0;
        mysqli_stmt_close($stmt);
        return $found;
    }
}

if (!function_exists('has_referencing_products')) {
    function has_referencing_products(mysqli $cn, string $column, int $id): bool
    {
        if (!in_array($column, ['pc_id', 'pb_id'], true) || $id <= 0) {
            return false;
        }
        $stmt = mysqli_prepare($cn, "SELECT 1 FROM product_master WHERE {$column} = ? LIMIT 1");
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $found = $res && mysqli_num_rows($res) > 0;
        mysqli_stmt_close($stmt);
        return $found;
    }
}

if (!function_exists('has_referencing_orders')) {
    function has_referencing_orders(mysqli $cn, int $pId): bool
    {
        if ($pId <= 0) {
            return false;
        }
        $stmt = mysqli_prepare($cn, 'SELECT 1 FROM order_master WHERE p_id = ? LIMIT 1');
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, 'i', $pId);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $found = $res && mysqli_num_rows($res) > 0;
        mysqli_stmt_close($stmt);
        return $found;
    }
}

if (!function_exists('validate_delivery_payload')) {
    function validate_delivery_payload(array $post): array
    {
        $address = trim((string)($post['user_address'] ?? ''));
        $city = trim((string)($post['user_city'] ?? ''));
        $pincode = trim((string)($post['user_pincode'] ?? ''));
        $mobile = trim((string)($post['user_mobile'] ?? ''));

        if ($address === '' || $city === '' || $pincode === '' || $mobile === '') {
            return ['data' => [], 'error' => 'Please complete all delivery address and contact fields.'];
        }
        if (str_len($address) > 150 || str_len($city) > 50) {
            return ['data' => [], 'error' => 'Delivery address (max 150) or city (max 50) is too long.'];
        }
        if (!preg_match('/^[0-9]{6}$/', $pincode)) {
            return ['data' => [], 'error' => 'Delivery pincode must be 6 digits.'];
        }
        if (!preg_match('/^[0-9]{10}$/', $mobile)) {
            return ['data' => [], 'error' => 'Delivery mobile number must be 10 digits.'];
        }

        return [
            'data' => [
                'user_address' => $address,
                'user_city' => $city,
                'user_pincode' => $pincode,
                'user_mobile' => $mobile,
            ],
            'error' => null,
        ];
    }
}

if (!function_exists('validate_product_payload')) {
    /**
     * Validate product add/edit POST payload.
     * Returns ['data' => array, 'error' => string|null].
     */
    function validate_product_payload(mysqli $cn, array $post): array
    {
        $p_name = trim((string)($post['p_name'] ?? ''));
        $p_description = trim((string)($post['p_description'] ?? ''));
        $pc_id = isset($post['pc_id']) ? (int)$post['pc_id'] : 0;
        $pb_id = isset($post['pb_id']) ? (int)$post['pb_id'] : 0;
        $p_mfgdate = trim((string)($post['p_mfgdate'] ?? ''));
        $p_expdate = trim((string)($post['p_expdate'] ?? ''));
        $p_price_raw = trim((string)($post['p_price'] ?? ''));
        $priceInt = filter_var($p_price_raw, FILTER_VALIDATE_INT);

        if (
            $p_name === '' || $p_description === '' || $pc_id <= 0 || $pb_id <= 0 ||
            $p_mfgdate === '' || $p_expdate === '' || $priceInt === false || $priceInt <= 0
        ) {
            return ['data' => [], 'error' => 'All fields are required and price must be a whole number greater than 0.'];
        }

        if (str_len($p_name) > 50 || str_len($p_description) > 2000) {
            return ['data' => [], 'error' => 'Product name (max 50) or description (max 2000) is too long.'];
        }

        if (!is_valid_ymd_date($p_mfgdate) || !is_valid_ymd_date($p_expdate)) {
            return ['data' => [], 'error' => 'Please enter valid manufacturing and expiry dates.'];
        }

        if ($p_expdate < $p_mfgdate) {
            return ['data' => [], 'error' => 'Expiry date cannot be earlier than manufacturing date.'];
        }

        if (!record_exists_by_id($cn, 'product_category', 'pc_id', $pc_id)) {
            return ['data' => [], 'error' => 'Selected category does not exist.'];
        }

        if (!record_exists_by_id($cn, 'product_brand', 'pb_id', $pb_id)) {
            return ['data' => [], 'error' => 'Selected brand does not exist.'];
        }

        return [
            'data' => [
                'p_name' => $p_name,
                'p_description' => $p_description,
                'pc_id' => $pc_id,
                'pb_id' => $pb_id,
                'p_mfgdate' => $p_mfgdate,
                'p_expdate' => $p_expdate,
                'p_price' => (string)$priceInt,
            ],
            'error' => null,
        ];
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        ensure_session();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(?string $token = null): bool
    {
        ensure_session();
        $submitted = $token ?? ($_POST['csrf_token'] ?? '');
        return !empty($_SESSION['csrf_token'])
            && is_string($submitted)
            && $submitted !== ''
            && hash_equals($_SESSION['csrf_token'], $submitted);
    }
}

if (!function_exists('require_admin')) {
    function require_admin(): void
    {
        ensure_session();
        if (empty($_SESSION['username'])) {
            header('Location: login.php');
            exit();
        }
    }
}

if (!function_exists('require_user')) {
    function require_user(mysqli $cn): array
    {
        ensure_session();
        if (empty($_SESSION['r_username'])) {
            header('Location: login.php');
            exit();
        }
        $email = $_SESSION['r_username'];
        $stmt = mysqli_prepare($cn, 'SELECT user_id, user_name, user_email, user_address, user_city, user_pincode, user_mobile FROM user_master WHERE user_email = ? LIMIT 1');
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $email);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $user = $res ? mysqli_fetch_assoc($res) : null;
            mysqli_stmt_close($stmt);
            if ($user) {
                $_SESSION['user_id'] = (int)$user['user_id'];
                return $user;
            }
        }
        unset($_SESSION['r_username'], $_SESSION['user_id']);
        header('Location: login.php');
        exit();
    }
}

if (!function_exists('verify_password_compat')) {
    function verify_password_compat(string $plain, string $stored): bool
    {
        $info = password_get_info($stored);
        if (!empty($info['algo'])) {
            return password_verify($plain, $stored);
        }
        return hash_equals($stored, $plain);
    }
}

if (!function_exists('handle_image_upload')) {
    /**
     * Validate and move an uploaded image into prod_image/.
     * Returns ['path' => string, 'error' => string|null].
     */
    function handle_image_upload(string $field, string $existingPath = '', bool $required = false): array
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE || $_FILES[$field]['name'] === '') {
            if ($required && $existingPath === '') {
                return ['path' => '', 'error' => 'Please upload an image file.'];
            }
            return ['path' => $existingPath, 'error' => null];
        }

        if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return ['path' => $existingPath, 'error' => 'File upload failed.'];
        }

        if (isset($_FILES[$field]['size']) && (int)$_FILES[$field]['size'] > 5 * 1024 * 1024) {
            return ['path' => $existingPath, 'error' => 'Image size must not exceed 5 MB.'];
        }

        $origName = basename((string)$_FILES[$field]['name']);
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif'];
        if (!in_array($ext, $allowed, true)) {
            return ['path' => $existingPath, 'error' => 'Only JPG, JPEG, PNG, GIF, WEBP, or JFIF images are allowed.'];
        }

        $tmpPath = $_FILES[$field]['tmp_name'];
        $imgInfo = @getimagesize($tmpPath);
        if ($imgInfo === false) {
            return ['path' => $existingPath, 'error' => 'Uploaded file is not a valid image.'];
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($imgInfo['mime'] ?? '', $allowedMimes, true)) {
            return ['path' => $existingPath, 'error' => 'Unsupported image format.'];
        }

        $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'prod_image';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }

        $baseNoExt = pathinfo($origName, PATHINFO_FILENAME);
        $safeBase = preg_replace('/[^A-Za-z0-9_-]/', '_', $baseNoExt);
        $safeBase = substr($safeBase !== '' ? $safeBase : 'image', 0, 40);
        $uniquePrefix = time() . '_' . bin2hex(random_bytes(4));
        $destRel = 'prod_image/' . $uniquePrefix . '_' . $safeBase . '.' . $ext;
        $destAbs = __DIR__ . DIRECTORY_SEPARATOR . $destRel;

        if (!move_uploaded_file($tmpPath, $destAbs)) {
            return ['path' => $existingPath, 'error' => 'Failed to save uploaded image.'];
        }

        return ['path' => $destRel, 'error' => null];
    }
}

if (!function_exists('render_product_catalog_section')) {
    /**
     * Render the shared interactive search, category pill bar, filter controls, active filter chips,
     * context-aware empty states, and product grid for visitor and customer catalog pages.
     */
    function render_product_catalog_section(mysqli $cn, array $catalog, array $cfg): void
    {
        $basePage = (string)$cfg['base_page'];
        $detailPage = (string)$cfg['detail_page'];
        $homePage = (string)$cfg['home_page'];
        $ctaLabel = (string)$cfg['cta_label'];
        $prefix = (string)$cfg['id_prefix'];

        $pc_id = $cfg['pc_id'];
        $pb_id = $cfg['pb_id'];
        $search = (string)$cfg['search'];
        $products = $catalog['products'];
        $pageTitle = (string)$catalog['title'];

        $activeCats = fetch_active_categories($cn, 'name');
        $activeBrands = fetch_active_brands($cn);
        $hasFilters = ($pc_id !== null || $pb_id !== null || $search !== '');
        ?>
<section class="page-banner catalog-banner">
   <div class="container">
      <div class="catalog-banner-inner">
         <div class="catalog-banner-main">
            <div class="page-breadcrumb">
               <a href="<?php echo e($homePage); ?>">Home</a> /
               <a href="<?php echo e($basePage); ?>">Products</a> /
               <?php echo e($pageTitle); ?>
            </div>
            <h1><?php echo e($pageTitle); ?></h1>
         </div>
         <div class="catalog-banner-count">
            <strong><?php echo count($products); ?></strong>
            <span>
               available product<?php echo count($products) === 1 ? '' : 's'; ?><?php if ($catalog['category_name'] !== null && $search === ''): ?> in <?php echo e($catalog['category_name']); ?><?php elseif ($search !== ''): ?> matched<?php endif; ?>
            </span>
         </div>
      </div>
   </div>
</section>

<section class="section-block catalog-section pt-0">
   <div class="container">
      <?php if (!empty($activeCats)): ?>
         <div class="catalog-category-panel">
            <div class="catalog-category-head">
               <span class="catalog-category-label"><i class="fa fa-th-large" aria-hidden="true"></i> Categories</span>
               <span class="catalog-category-hint">Select a category to filter</span>
            </div>
            <div class="category-chip-bar" aria-label="Browse by category">
               <a class="category-chip <?php echo ($pc_id === null) ? 'active' : ''; ?>" href="<?php echo e(build_catalog_url($basePage, null, $pb_id, $search)); ?>">
                  All Categories
               </a>
               <?php foreach ($activeCats as $cat): ?>
                  <a class="category-chip <?php echo ($pc_id !== null && (int)$cat['pc_id'] === $pc_id) ? 'active' : ''; ?>" href="<?php echo e(build_catalog_url($basePage, (int)$cat['pc_id'], $pb_id, $search)); ?>">
                     <span><?php echo e($cat['pc_name']); ?></span>
                     <span class="chip-count"><?php echo (int)$cat['product_count']; ?></span>
                  </a>
               <?php endforeach; ?>
            </div>
         </div>
      <?php endif; ?>

      <div class="surface-card catalog-filter-card">
         <form action="<?php echo e($basePage); ?>" method="get" class="dairy-form">
            <div class="row align-items-end catalog-filter-row">
               <div class="col-lg-4 col-md-12 form-group">
                  <label for="<?php echo e($prefix); ?>_search">Search Products</label>
                  <div class="search-input-icon-wrap">
                     <i class="fa fa-search search-field-icon" aria-hidden="true"></i>
                     <input id="<?php echo e($prefix); ?>_search" type="text" name="q" class="form-control <?php echo ($search !== '') ? 'has-clear-btn' : ''; ?>" value="<?php echo e($search); ?>" placeholder="Search by product name, brand, category...">
                     <?php if ($search !== ''): ?>
                        <a href="<?php echo e(build_catalog_url($basePage, $pc_id, $pb_id, '')); ?>" class="search-clear-btn" title="Clear search" aria-label="Clear search">&times;</a>
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-lg-3 col-sm-6 form-group">
                  <label for="<?php echo e($prefix); ?>_cat">Category</label>
                  <select id="<?php echo e($prefix); ?>_cat" name="pc_id" class="form-control">
                     <option value="">All Categories</option>
                     <?php
                     $catIdsSeen = [];
                     foreach ($activeCats as $cRow) {
                         $cid = (int)$cRow['pc_id'];
                         $catIdsSeen[$cid] = true;
                         $sel = ($pc_id !== null && $cid === $pc_id) ? 'selected' : '';
                     ?>
                        <option value="<?php echo $cid; ?>" <?php echo $sel; ?>><?php echo e($cRow['pc_name']); ?> (<?php echo (int)$cRow['product_count']; ?>)</option>
                     <?php }
                     if ($pc_id !== null && !isset($catIdsSeen[$pc_id]) && $catalog['category_name'] !== null): ?>
                        <option value="<?php echo (int)$pc_id; ?>" selected><?php echo e($catalog['category_name']); ?> (0)</option>
                     <?php endif; ?>
                  </select>
               </div>
               <div class="col-lg-2 col-sm-6 form-group">
                  <label for="<?php echo e($prefix); ?>_brand">Brand</label>
                  <select id="<?php echo e($prefix); ?>_brand" name="pb_id" class="form-control">
                     <option value="">All Brands</option>
                     <?php
                     $brandIdsSeen = [];
                     foreach ($activeBrands as $bRow) {
                         $bid = (int)$bRow['pb_id'];
                         $brandIdsSeen[$bid] = true;
                         $sel = ($pb_id !== null && $bid === $pb_id) ? 'selected' : '';
                     ?>
                        <option value="<?php echo $bid; ?>" <?php echo $sel; ?>><?php echo e($bRow['pb_name']); ?> (<?php echo (int)$bRow['product_count']; ?>)</option>
                     <?php }
                     if ($pb_id !== null && !isset($brandIdsSeen[$pb_id]) && $catalog['brand_name'] !== null): ?>
                        <option value="<?php echo (int)$pb_id; ?>" selected><?php echo e($catalog['brand_name']); ?> (0)</option>
                     <?php endif; ?>
                  </select>
               </div>
               <div class="col-lg-3 col-md-12 form-group filter-actions-col">
                  <button type="submit" class="btn-dairy flex-fill"><i class="fa fa-search" aria-hidden="true"></i> Apply</button>
                  <?php if ($hasFilters): ?>
                     <a href="<?php echo e($basePage); ?>" class="btn-dairy-outline" title="Reset all filters">Reset</a>
                  <?php endif; ?>
               </div>
            </div>
         </form>

         <?php if ($hasFilters): ?>
            <div class="active-filter-bar">
               <span class="active-filter-summary">
                  <strong><?php echo count($products); ?></strong> result(s)
               </span>
               <div class="active-filter-pills">
                  <?php if ($catalog['category_name'] !== null): ?>
                     <a class="active-filter-pill" href="<?php echo e(build_catalog_url($basePage, null, $pb_id, $search)); ?>" title="Remove category filter">
                        Category: <?php echo e($catalog['category_name']); ?> <span aria-hidden="true">&times;</span>
                     </a>
                  <?php elseif ($pc_id !== null): ?>
                     <a class="active-filter-pill" href="<?php echo e(build_catalog_url($basePage, null, $pb_id, $search)); ?>" title="Clear invalid category">
                        Category #<?php echo (int)$pc_id; ?> <span aria-hidden="true">&times;</span>
                     </a>
                  <?php endif; ?>
                  <?php if ($catalog['brand_name'] !== null): ?>
                     <a class="active-filter-pill" href="<?php echo e(build_catalog_url($basePage, $pc_id, null, $search)); ?>" title="Remove brand filter">
                        Brand: <?php echo e($catalog['brand_name']); ?> <span aria-hidden="true">&times;</span>
                     </a>
                  <?php elseif ($pb_id !== null): ?>
                     <a class="active-filter-pill" href="<?php echo e(build_catalog_url($basePage, $pc_id, null, $search)); ?>" title="Clear invalid brand">
                        Brand #<?php echo (int)$pb_id; ?> <span aria-hidden="true">&times;</span>
                     </a>
                  <?php endif; ?>
                  <?php if ($search !== ''): ?>
                     <a class="active-filter-pill" href="<?php echo e(build_catalog_url($basePage, $pc_id, $pb_id, '')); ?>" title="Clear search text">
                        Search: &ldquo;<?php echo e($search); ?>&rdquo; <span aria-hidden="true">&times;</span>
                     </a>
                  <?php endif; ?>
                  <a class="active-filter-clear-all" href="<?php echo e($basePage); ?>">Clear All</a>
               </div>
            </div>
         <?php endif; ?>
      </div>

      <?php if (empty($products)): ?>
         <div class="empty-state">
            <i class="fa <?php echo ($search !== '') ? 'fa-search' : 'fa-cubes'; ?>" aria-hidden="true"></i>
            <?php if (!empty($catalog['invalid_category'])): ?>
               <h3>Category Not Found</h3>
               <p>The selected dairy category does not exist or could not be loaded.</p>
            <?php elseif (!empty($catalog['invalid_brand'])): ?>
               <h3>Brand Not Found</h3>
               <p>The selected dairy brand does not exist or could not be loaded.</p>
            <?php elseif ($pc_id !== null && $search === ''): ?>
               <h3>No Active Products in <?php echo e($catalog['category_name'] ?? 'This Category'); ?></h3>
               <p>There are currently no fresh (non-expired) products available in this category.</p>
            <?php else: ?>
               <h3>No Matching Products Found</h3>
               <p>
                  No available products matched
                  <?php if ($search !== ''): ?><strong>&ldquo;<?php echo e($search); ?>&rdquo;</strong><?php endif; ?>
                  <?php if ($catalog['category_name'] !== null): ?> in category <strong><?php echo e($catalog['category_name']); ?></strong><?php endif; ?>.
                  Try a different keyword or browse all products.
               </p>
            <?php endif; ?>
            <div class="d-flex flex-wrap justify-content-center" style="gap:10px;">
               <?php if ($search !== '' && $pc_id !== null): ?>
                  <a href="<?php echo e(build_catalog_url($basePage, $pc_id, $pb_id, '')); ?>" class="btn-dairy-outline">Clear Search</a>
               <?php endif; ?>
               <a href="<?php echo e($basePage); ?>" class="btn-dairy">Browse All Products</a>
            </div>
         </div>
      <?php else: ?>
         <div class="row catalog-product-grid">
            <?php foreach ($products as $row): ?>
               <div class="col-lg-4 col-md-6 col-sm-6 mb-4 d-flex">
                  <article class="product-card">
                     <a class="product-card-img-wrap" href="<?php echo e($detailPage); ?>?p_id=<?php echo (int)$row['p_id']; ?>">
                        <img src="<?php echo e($row['prod_photo']); ?>" alt="<?php echo e($row['p_name']); ?>">
                     </a>
                     <div class="product-card-body">
                        <div class="product-card-meta">
                           <?php echo e($row['pb_name'] ?? 'Dairy'); ?> &middot; <?php echo e($row['pc_name'] ?? 'Product'); ?>
                        </div>
                        <h3 class="product-card-title">
                           <a href="<?php echo e($detailPage); ?>?p_id=<?php echo (int)$row['p_id']; ?>" style="color:inherit;">
                              <?php echo e($row['p_name']); ?>
                           </a>
                        </h3>
                        <p class="product-card-desc"><?php echo e(truncate_text((string)$row['p_description'], 85)); ?></p>
                        <div class="product-card-footer">
                           <span class="product-price-tag">₹<?php echo e($row['p_price']); ?></span>
                           <a href="<?php echo e($detailPage); ?>?p_id=<?php echo (int)$row['p_id']; ?>" class="btn-dairy-dark btn-sm"><?php echo e($ctaLabel); ?></a>
                        </div>
                     </div>
                  </article>
               </div>
            <?php endforeach; ?>
         </div>
      <?php endif; ?>
   </div>
</section>
        <?php
    }
}

if (!function_exists('render_category_directory_section')) {
    /**
     * Render the shared category directory showing active categories and their live active product counts.
     */
    function render_category_directory_section(mysqli $cn, string $homePage, string $catalogPage, string $subtitle): void
    {
        $categories = fetch_active_categories($cn, 'name');
        ?>
<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="<?php echo e($homePage); ?>">Home</a> / Categories</div>
      <h1>Dairy Categories</h1>
      <p><?php echo e($subtitle); ?></p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <?php if (!empty($categories)): ?>
         <div class="row">
            <?php foreach ($categories as $row): ?>
               <div class="col-lg-3 col-md-4 col-sm-6 mb-4 d-flex">
                  <a class="category-card-link" href="<?php echo e($catalogPage); ?>?pc_id=<?php echo (int)$row['pc_id']; ?>">
                     <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                           <span class="category-card-icon mb-0"><i class="fa fa-th-large" aria-hidden="true"></i></span>
                           <span class="cat-card-count-pill"><?php echo (int)$row['product_count']; ?> item<?php echo ((int)$row['product_count'] === 1) ? '' : 's'; ?></span>
                        </div>
                        <h3><?php echo e($row['pc_name']); ?></h3>
                        <p><?php echo e(truncate_text((string)$row['pc_description'], 90)); ?></p>
                     </div>
                     <span class="category-card-cta">Browse Products <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
                  </a>
               </div>
            <?php endforeach; ?>
         </div>
      <?php else: ?>
         <div class="empty-state">
            <i class="fa fa-folder-open-o" aria-hidden="true"></i>
            <h3>No Categories Available</h3>
            <p>Categories with active products will appear here once added.</p>
         </div>
      <?php endif; ?>
   </div>
</section>
        <?php
    }
}
