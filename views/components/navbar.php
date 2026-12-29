<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;
$userRole = ucfirst($user['role'] ?? 'User');

$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$routeLabels = [
    '/dashboard'  => 'Dashboard',
    '/products'   => 'Produk',
    '/categories' => 'Kategori',
    '/category'   => 'Kategori',
    '/stock-in'   => 'Stok Masuk',
    '/stock-out'  => 'Stok Keluar',
    '/suppliers'  => 'Supplier',
    '/employees'  => 'Karyawan',
    '/laporan'    => 'Laporan',
    '/report'     => 'Laporan',
];

$activePageLabel = $pageLabel ?? ($routeLabels[$currentUri] ?? 'Dashboard');

$lowStock = [];
$notificationCount = 0;
if ($user !== null) {
    try {
        $alerts = (new \App\Models\NotificationModels())->getLowStock(50);
        $notificationCount = (int) $alerts['count'];
        foreach ($alerts['items'] as $row) {
            $lowStock[] = [
                'id'       => (int) $row['product_id'],
                'name'     => (string) $row['product_name'],
                'stock'    => (int) $row['stock'],
                'baseUnit' => (string) ($row['base_unit'] ?? ''),
                'minStock' => (int) $row['min_stock'],
            ];
        }
    } catch (\Throwable $e) {
        error_log('Gagal memuat notifikasi stok: ' . $e->getMessage());
    }
}
?>

<header
    class="z-20 flex h-[68px] shrink-0 items-center gap-3 border-b border-border bg-surface px-5 md:px-8">
    <button id="open-sidebar" data-icon="menu" class="text-ink-secondary lg:hidden" aria-label="Buka menu"></button>
    <div class="flex flex-col justify-center">
        <p id="page-label" class="text-sm font-bold leading-tight text-ink"><?= htmlspecialchars($activePageLabel) ?></p>
        <p class="text-[11px] text-ink-muted">StokKu · <span id="user-role"><?= htmlspecialchars($userRole) ?></span></p>
    </div>
    <div class="ml-auto flex items-center gap-2.5">
        <div
            class="hidden items-center gap-1.5 rounded-xl border border-border bg-surface-subtle px-3 py-1.5 text-[11px] font-semibold text-ink-secondary sm:flex">
            <span class="h-2 w-2 rounded-full bg-[#2f8f53]"></span>Tersinkron
        </div>
        <div class="relative">
            <button id="notification-button" aria-label="Notifikasi stok"
                class="relative grid h-9 w-9 place-items-center rounded-xl border border-border bg-surface text-ink-secondary transition hover:bg-surface-subtle cursor-pointer">
                <span data-icon="bell" data-icon-class="h-4 w-4"></span>
                <?php if ($notificationCount > 0): ?>
                    <span id="notification-count"
                        class="absolute -top-1 -right-1 grid h-4 min-w-4 place-items-center rounded-full bg-danger px-1 text-[10px] font-bold text-white tabular-nums">
                        <?= $notificationCount ?>
                    </span>
                <?php endif; ?>
            </button>

            <div id="notification-panel"
                class="absolute top-12 right-0 hidden w-80 rounded-2xl border border-border bg-surface p-3 shadow-xl z-50">

                <div class="mb-2 flex items-center justify-between px-1">
                    <b class="text-xs text-ink">Notifikasi stok</b>
                    <?php if (!empty($lowStock)): ?>
                        <span class="text-[10px] font-bold text-danger">Perlu tindakan</span>
                    <?php endif; ?>
                </div>

                <div id="notification-list" class="space-y-1 overflow-y-auto pr-1" style="max-height: 200px;">
                    <?php if (!empty($lowStock)): ?>
                        <?php foreach ($lowStock as $product):
                            $isOutOfStock = ((int) $product['stock']) <= 0;
                            $iconBg = $isOutOfStock ? 'bg-danger-soft text-danger' : 'bg-warning-soft text-warning';
                            $iconName = $isOutOfStock ? 'alert-circle' : 'box';
                            $badgeClass = $isOutOfStock ? 'bg-danger-soft text-danger' : 'bg-warning-soft text-warning';
                            $badgeText = $isOutOfStock ? 'Habis' : 'Menipis';
                            $subtitle = $isOutOfStock
                                ? 'Stok habis (0 ' . htmlspecialchars($product['baseUnit']) . ') · min ' . (int) $product['minStock']
                                : 'Tersisa ' . (int) $product['stock'] . ' ' . htmlspecialchars($product['baseUnit']) . ' · min ' . (int) $product['minStock'];
                        ?>
                            <a href="/stock-in?product=<?= $product['id'] ?>" class="flex w-full items-center gap-3 rounded-xl p-2.5 text-left transition hover:bg-surface-subtle">
                                <div class="grid h-8 w-8 shrink-0 place-items-center rounded-lg <?= $iconBg ?>">
                                    <span data-icon="<?= $iconName ?>" data-icon-class="h-4 w-4"></span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <p class="truncate text-[11px] font-bold text-ink"><?= htmlspecialchars($product['name']) ?></p>
                                        <span class="rounded-md px-1.5 py-0.5 text-[10px] font-bold shrink-0 <?= $badgeClass ?>">
                                            <?= $badgeText ?>
                                        </span>
                                    </div>
                                    <p class="mt-0.5 text-[10px] <?= $isOutOfStock ? 'font-medium text-danger' : 'text-ink-muted' ?>">
                                        <?= $subtitle ?>
                                    </p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="p-3 text-center text-[11px] text-ink-muted">Semua stok berada pada jumlah aman.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</header>