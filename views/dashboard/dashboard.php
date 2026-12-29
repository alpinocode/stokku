<?php
$title = "Dashboard | StokKu";
$pageScript = "pages/dashboard.js";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;
$userName = $user['name'] ?? 'Pengguna';

$formattedDate = format_today_indonesia();

$dashboard = isset($dashboard) && is_array($dashboard) ? $dashboard : null;
$dashboardError = isset($dashboardError) && is_string($dashboardError) ? $dashboardError : null;

$summary = [
    'total_products'     => (int) ($dashboard['summary']['product_count'] ?? 0),
    'total_stock'        => (int) ($dashboard['summary']['total_stock'] ?? 0),
    'out_of_stock_count' => (int) ($dashboard['summary']['out_of_stock_count'] ?? 0),
    'low_stock_count'    => (int) ($dashboard['summary']['low_stock_count'] ?? 0),
    'inventory_value'    => (int) ($dashboard['summary']['inventory_value'] ?? 0),
];

$days = $dashboard['chart_days'] ?? ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
$productActivityData = $dashboard['chart_products'] ?? [];

$lowStockProducts = [];
foreach ($dashboard['low_stock_products'] ?? [] as $p) {
    $stockInfo = get_stock_status((int) $p['stock'], (int) $p['min_stock']);
    $lowStockProducts[] = [
        'id'       => (int) $p['product_id'],
        'name'     => (string) $p['product_name'],
        'code'     => (string) ($p['product_code'] ?? ''),
        'stock'    => (int) $p['stock'],
        'baseUnit' => (string) ($p['base_unit'] ?? ''),
        'status'   => $stockInfo['status'],
        'tone'     => $stockInfo['tone'],
    ];
}

$topSellingProducts = [];
foreach ($dashboard['top_selling_products'] ?? [] as $p) {
    $stockInfo = get_stock_status((int) $p['stock'], (int) $p['min_stock']);
    $topSellingProducts[] = [
        'name'     => (string) $p['product_name'],
        'code'     => (string) ($p['product_code'] ?? ''),
        'category' => (string) ($p['category_name'] ?? '-'),
        'soldQty'  => (int) ($p['sold_qty'] ?? 0),
        'revenue'  => (int) round((float) ($p['sold_revenue'] ?? 0)),
        'stock'    => (int) $p['stock'],
        'baseUnit' => (string) ($p['base_unit'] ?? ''),
        'status'   => $stockInfo['status'],
        'tone'     => $stockInfo['tone'],
    ];
}

ob_start();
?>

<?php require __DIR__ . '/../components/dashboard/welcome.php'; ?>

<?php require __DIR__ . '/../components/dashboard/summary_cards.php'; ?>

<?php require __DIR__ . '/../components/dashboard/stock_activity.php'; ?>

<?php require __DIR__ . '/../components/dashboard/top_selling.php'; ?>

<?php
$content = ob_get_clean();

include __DIR__ . "/../layout/app.php";
?>