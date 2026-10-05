<?php

declare(strict_types=1);

$title = $title ?? 'Dashboard | StokKu';
$user = $user ?? [];
$csrfToken = $csrfToken ?? '';
$dashboard = $dashboard ?? null;
$dashboardError = $dashboardError ?? ($dashboard === null ? 'Data dashboard tidak disiapkan.' : null);
$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$hasDashboardData = $dashboard !== null;
$summary = $dashboard['summary'] ?? [];
$latestProducts = $dashboard['latest_products'] ?? [];
$lowStockProducts = $dashboard['low_stock_products'] ?? [];
$activity = $dashboard['activity'] ?? [];
$lowStockCount = (int) ($summary['low_stock_count'] ?? 0);
$activityMaximum = 1.0;

foreach ($activity as $activityItem) {
    $activityMaximum = max(
        $activityMaximum,
        (float) ($activityItem['stock_in'] ?? 0) + (float) ($activityItem['stock_out'] ?? 0)
    );
}

$today = new DateTimeImmutable('today');
$monthNames = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];
$formattedDate = $today->format('j') . ' ' . $monthNames[(int) $today->format('n')] . ' ' . $today->format('Y');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($title) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="min-h-screen bg-[#f6f7f9] text-[#17211b]">
    <button id="sidebar-backdrop" aria-label="Tutup menu" class="fixed inset-0 z-30 hidden bg-black/25 lg:hidden"></button>
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-[248px] -translate-x-full flex-col border-r border-[#e7e9e7] bg-white px-4 py-5 transition-transform lg:translate-x-0">
        <div class="mb-8 flex items-center gap-3 px-2">
            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#176b3a] text-lg font-bold text-white shadow-sm">S</div>
            <div>
                <p class="text-[17px] font-bold tracking-[-0.02em]">StokKu</p>
                <p class="text-[11px] font-medium text-[#89908b]">Kelola stok lebih mudah</p>
            </div>
        </div>
        <p class="mb-2 px-3 text-[10px] font-bold tracking-[0.13em] text-[#a0a6a2] uppercase">Menu utama</p>
        <nav class="space-y-1" aria-label="Menu utama">
            <a href="/dashboard" aria-current="page" class="flex items-center gap-3 rounded-xl bg-[#eef8f1] px-3 py-2.5 text-xs font-bold text-[#176b3a]">
                <span aria-hidden="true">▦</span> Dashboard
            </a>
            <a href="/products" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold text-[#56605a] hover:bg-[#f0f2f0]">
                <span aria-hidden="true">▤</span> Produk  
            </a>
            <a href="/stock-in" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold text-[#56605a] hover:bg-[#f0f2f0]">
                <span aria-hidden="true">▤</span> stock_in  
            </a>
            <a href="/stock-out" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold text-[#56605a] hover:bg-[#f0f2f0]">
                <span aria-hidden="true">▤</span> stock_out  
            </a>
            <a href="/suppliers" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold text-[#56605a] hover:bg-[#f0f2f0]">
                <span aria-hidden="true">▤</span> supplier  
            </a>
            <a href="/employees" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold text-[#56605a] hover:bg-[#f0f2f0]">
                <span aria-hidden="true">▤</span> karyawan  
            </a>
        </nav>
        <div class="mt-auto border-t border-[#edf0ed] pt-4">
            <div class="flex items-center gap-3 rounded-xl bg-[#f7f8f7] p-3">
                <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#d7eadc] text-xs font-bold text-[#176b3a]">
                    <?= $escape(mb_substr((string) ($user['name'] ?? ''), 0, 1, 'UTF-8')) ?>
                </div>
                <div class="min-w-0">
                    <p class="truncate text-xs font-bold"><?= $escape($user['name'] ?? '') ?></p>
                    <p class="truncate text-[10px] text-[#8b928e]"><?= $escape(ucfirst((string) ($user['role'] ?? ''))) ?></p>
                </div>
                <button id="logout-button" type="button" aria-label="Keluar" title="Keluar" class="ml-auto rounded-lg p-1.5 text-[#8b928e] hover:bg-white hover:text-red-600">Keluar</button>
            </div>
        </div>
    </aside>

    <main class="min-h-screen lg:ml-[248px]">
        <header class="sticky top-0 z-20 flex h-[68px] items-center gap-3 border-b border-[#e7e9e7] bg-white/95 px-5 backdrop-blur md:px-8">
            <button id="open-sidebar" type="button" class="text-[#56605a] lg:hidden" aria-label="Buka menu">☰</button>
            <div class="flex flex-col justify-center">
                <p class="text-[13px] font-bold leading-tight">Dashboard</p>
                <p class="text-[10px] text-[#8b928e]">StokKu · <?= $escape(ucfirst((string) ($user['role'] ?? ''))) ?></p>
            </div>
            <div class="ml-auto flex items-center gap-2">
                <div class="hidden items-center gap-1.5 rounded-xl border border-[#e1e5e2] px-3 py-2 text-[10px] font-semibold text-[#6e7671] sm:flex">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#32a05e]"></span>Data inventori
                </div>
                <div class="relative">
                    <button id="notification-button" type="button" aria-label="Notifikasi stok" aria-expanded="false" class="relative grid h-9 w-9 place-items-center rounded-xl border border-[#e1e5e2] text-[#647069] hover:bg-[#f5f7f5]">
                        <span aria-hidden="true">!</span>
                        <?php if ($lowStockCount > 0): ?>
                            <span class="absolute -top-1 -right-1 grid h-4 min-w-4 place-items-center rounded-full bg-[#d25b49] px-1 text-[8px] font-bold text-white"><?= $lowStockCount ?></span>
                        <?php endif; ?>
                    </button>
                    <div id="notification-panel" class="absolute top-12 right-0 hidden w-72 rounded-2xl border border-[#e2e7e3] bg-white p-3 shadow-xl">
                        <p class="mb-2 text-xs font-bold">Stok perlu diperhatikan</p>
                        <?php if (!$hasDashboardData): ?>
                            <p class="text-[11px] text-[#7c847f]">Notifikasi belum dapat dimuat.</p>
                        <?php elseif ($lowStockProducts === []): ?>
                            <p class="text-[11px] text-[#7c847f]">Tidak ada stok yang menipis.</p>
                        <?php else: ?>
                            <?php foreach ($lowStockProducts as $product): ?>
                                <p class="border-t border-[#edf0ed] py-2 text-[11px]">
                                    <span class="font-semibold"><?= $escape($product['product_name']) ?></span>
                                    <span class="text-[#7c847f]"> · <?= $escape($product['stock']) ?> / <?= $escape($product['min_stock']) ?> <?= $escape($product['base_unit']) ?></span>
                                </p>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-[1440px] p-5 md:p-8">
            <section class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="mb-1 text-xs font-semibold text-[#176b3a]"><?= $escape($formattedDate) ?></p>
                    <h1 class="text-[26px] font-bold tracking-[-0.03em] md:text-[30px]">Selamat datang, <?= $escape($user['name'] ?? '') ?></h1>
                    <p class="mt-1 text-[13px] text-[#7c847f]">Berikut ringkasan inventori tokomu hari ini.</p>
                </div>
            </section>

            <?php if ($dashboardError !== null): ?>
                <div role="alert" class="mb-6 rounded-xl border border-[#f0d3a7] bg-[#fff8eb] px-4 py-3 text-xs font-medium text-[#8b5814]">
                    <?= $escape($dashboardError) ?>
                </div>
            <?php endif; ?>

            <section class="mb-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan inventori">
                <article class="rounded-2xl border border-[#e7e9e7] bg-white p-4 shadow-[0_1px_2px_rgba(16,24,18,0.02)]">
                    <p class="mb-4 text-lg text-[#176b3a]" aria-hidden="true">▦</p>
                    <p class="text-[11px] font-semibold text-[#808883]">Total Produk</p>
                    <p class="mt-1 text-[23px] font-bold tracking-[-0.03em]"><?= $hasDashboardData ? number_format((int) ($summary['product_count'] ?? 0), 0, ',', '.') : '—' ?></p>
                    <p class="mt-2 text-[10px] font-medium text-[#829087]">Produk terdaftar</p>
                </article>
                <article class="rounded-2xl border border-[#e7e9e7] bg-white p-4 shadow-[0_1px_2px_rgba(16,24,18,0.02)]">
                    <p class="mb-4 text-lg text-[#3579a8]" aria-hidden="true">▤</p>
                    <p class="text-[11px] font-semibold text-[#808883]">Total Stok</p>
                    <p class="mt-1 text-[23px] font-bold tracking-[-0.03em]"><?= $hasDashboardData ? number_format((float) ($summary['total_stock'] ?? 0), 0, ',', '.') : '—' ?></p>
                    <p class="mt-2 text-[10px] font-medium text-[#829087]">Seluruh unit tersedia</p>
                </article>
                <article class="rounded-2xl border border-[#e7e9e7] bg-white p-4 shadow-[0_1px_2px_rgba(16,24,18,0.02)]">
                    <p class="mb-4 text-lg text-[#b26c15]" aria-hidden="true">!</p>
                    <p class="text-[11px] font-semibold text-[#808883]">Stok Menipis</p>
                    <p class="mt-1 text-[23px] font-bold tracking-[-0.03em]"><?= $hasDashboardData ? number_format($lowStockCount, 0, ',', '.') : '—' ?></p>
                    <p class="mt-2 text-[10px] font-medium text-[#b26c15]">Perlu segera restok</p>
                </article>
                <article class="rounded-2xl border border-[#e7e9e7] bg-white p-4 shadow-[0_1px_2px_rgba(16,24,18,0.02)]">
                    <p class="mb-4 text-lg text-[#7955a3]" aria-hidden="true">Rp</p>
                    <p class="text-[11px] font-semibold text-[#808883]">Nilai Inventori</p>
                    <p class="mt-1 text-[23px] font-bold tracking-[-0.03em]"><?= $hasDashboardData ? 'Rp ' . number_format((float) ($summary['inventory_value'] ?? 0), 0, ',', '.') : '—' ?></p>
                    <p class="mt-2 text-[10px] font-medium text-[#829087]">Berdasarkan stok saat ini</p>
                </article>
            </section>

            <section class="mb-6 grid gap-5 xl:grid-cols-[1.65fr_1fr]">
                <article class="rounded-2xl border border-[#e7e9e7] bg-white p-5">
                    <div class="mb-7 flex items-start justify-between">
                        <div>
                            <h2 class="text-sm font-bold">Aktivitas Stok</h2>
                            <p class="mt-1 text-[11px] text-[#8b928e]">Pergerakan stok selama 7 hari terakhir</p>
                        </div>
                        <span class="rounded-lg border border-[#e3e6e4] px-3 py-2 text-[10px] font-bold text-[#59625c]">7 hari terakhir</span>
                    </div>
                    <?php if (!$hasDashboardData): ?>
                        <div class="grid h-[188px] place-items-center text-xs text-[#8b928e]">Aktivitas stok belum dapat dimuat.</div>
                    <?php else: ?>
                        <div class="flex h-[188px] gap-4">
                            <div class="flex flex-col justify-between pb-6 text-[9px] text-[#a1a7a3]" aria-hidden="true">
                                <?php for ($tick = 4; $tick >= 0; $tick--): ?>
                                    <span><?= number_format($activityMaximum * $tick / 4, 0, ',', '.') ?></span>
                                <?php endfor; ?>
                            </div>
                            <div class="relative flex flex-1 items-end justify-around border-b border-[#e8ebe9]">
                                <?php foreach ($activity as $activityItem): ?>
                                    <?php
                                    $stockIn = (float) ($activityItem['stock_in'] ?? 0);
                                    $stockOut = (float) ($activityItem['stock_out'] ?? 0);
                                    $stockInHeight = $stockIn / $activityMaximum * 100;
                                    $stockOutHeight = $stockOut / $activityMaximum * 100;
                                    ?>
                                    <div class="flex h-full min-w-6 flex-col items-center justify-end">
                                        <div class="flex h-[calc(100%-24px)] items-end gap-1">
                                            <span title="Stok masuk: <?= $escape($stockIn) ?>" class="w-2.5 rounded-t bg-[#267849]" style="height: <?= $stockInHeight ?>%"></span>
                                            <span title="Stok keluar: <?= $escape($stockOut) ?>" class="w-2.5 rounded-t bg-[#b8d9c4]" style="height: <?= $stockOutHeight ?>%"></span>
                                        </div>
                                        <span class="mt-1 text-[9px] text-[#8b928e]"><?= $escape($activityItem['label'] ?? '') ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="mt-7 flex justify-center gap-5 text-[9px] font-semibold text-[#707873]">
                        <span class="flex items-center gap-1.5"><i class="h-2 w-2 rounded-sm bg-[#267849]"></i> Stok masuk</span>
                        <span class="flex items-center gap-1.5"><i class="h-2 w-2 rounded-sm bg-[#b8d9c4]"></i> Stok keluar</span>
                    </div>
                </article>

                <article class="rounded-2xl bg-[#163e29] p-5 text-white shadow-[0_8px_25px_rgba(18,62,40,0.12)]">
                    <div class="mb-5 flex items-start justify-between">
                        <div>
                            <p class="mb-2 text-[10px] font-bold tracking-[0.1em] text-[#9bddb0] uppercase">Insight hari ini</p>
                            <h2 class="text-base font-bold">Stok yang perlu diperhatikan</h2>
                        </div>
                        <span class="rounded-lg bg-white/10 px-2 py-1 text-[10px] font-bold"><?= $hasDashboardData ? $lowStockCount : '—' ?></span>
                    </div>
                    <?php if (!$hasDashboardData): ?>
                        <p class="text-xs text-white/70">Informasi stok belum dapat dimuat.</p>
                    <?php elseif ($lowStockProducts === []): ?>
                        <p class="rounded-xl bg-white/10 p-3 text-xs text-white/80">Semua stok berada di atas batas minimum.</p>
                    <?php else: ?>
                        <div class="space-y-2.5">
                            <?php foreach ($lowStockProducts as $product): ?>
                                <div class="flex items-center justify-between gap-3 rounded-xl bg-white/10 p-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-bold"><?= $escape($product['product_name']) ?></p>
                                        <p class="mt-1 text-[10px] text-white/65"><?= $escape($product['product_code']) ?></p>
                                    </div>
                                    <p class="shrink-0 text-right text-[10px] font-semibold">
                                        <?= $escape($product['stock']) ?> / <?= $escape($product['min_stock']) ?>
                                        <span class="block text-white/65"><?= $escape($product['base_unit']) ?></span>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <a href="#latest-products" class="mt-4 block w-full rounded-xl border border-white/15 py-2.5 text-center text-[10px] font-bold text-white/85 transition hover:bg-white/10">Lihat produk terbaru</a>
                </article>
            </section>

            <section id="latest-products" class="overflow-hidden rounded-2xl border border-[#e7e9e7] bg-white">
                <div class="flex items-center justify-between border-b border-[#edf0ee] p-5">
                    <div>
                        <h2 class="text-sm font-bold">Produk Terbaru</h2>
                        <p class="mt-1 text-[11px] text-[#8b928e]">Daftar produk yang baru ditambahkan</p>
                    </div>
                    <span class="text-[10px] font-bold text-[#176b3a]"><?= $hasDashboardData ? count($latestProducts) . ' produk' : '' ?></span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] text-left">
                        <thead class="bg-[#fafbfa] text-[9px] tracking-[0.06em] text-[#929995] uppercase">
                            <tr>
                                <th class="px-5 py-3 font-bold">Produk</th>
                                <th class="px-5 py-3 font-bold">Kategori</th>
                                <th class="px-5 py-3 font-bold">Kode / SKU</th>
                                <th class="px-5 py-3 font-bold">Stok</th>
                                <th class="px-5 py-3 font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#edf0ee] text-xs">
                            <?php if (!$hasDashboardData): ?>
                                <tr><td colspan="5" class="px-5 py-8 text-center text-[#8b928e]">Daftar produk belum dapat dimuat.</td></tr>
                            <?php elseif ($latestProducts === []): ?>
                                <tr><td colspan="5" class="px-5 py-8 text-center text-[#8b928e]">Belum ada produk yang terdaftar.</td></tr>
                            <?php else: ?>
                                <?php foreach ($latestProducts as $product): ?>
                                    <?php $isLowStock = (int) $product['stock'] <= (int) $product['min_stock']; ?>
                                    <?php echo ("Cek Stok :".$product['stock'] . " - Min Stock: " . $product['min_stock']) ?>
                                    <tr>
                                        <td class="px-5 py-3.5 font-semibold"><?= $escape($product['product_name']) ?></td>
                                        <td class="px-5 py-3.5 text-[#737c76]"><?= $escape($product['category'] ?? '—') ?></td>
                                        <td class="px-5 py-3.5 text-[#737c76]"><?= $escape($product['product_code']) ?></td>
                                        <td class="px-5 py-3.5"><?= $escape($product['stock']) ?> <?= $escape($product['base_unit']) ?></td>
                                        <td class="px-5 py-3.5">
                                            <span class="rounded-full px-2 py-1 text-[10px] font-bold <?= $isLowStock ? 'bg-[#fff4e5] text-[#a56212]' : 'bg-[#eef8f1] text-[#27824a]' ?>">
                                                <?= $isLowStock ? 'Menipis' : 'Aman' ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <div id="logout-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-[#0c1d13]/40 p-4 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="logout-title">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-2xl">
            <h2 id="logout-title" class="text-lg font-bold">Keluar dari StokKu?</h2>
            <p class="mt-2 text-xs leading-5 text-[#747d77]">Sesi Anda akan diakhiri dan Anda akan diarahkan ke halaman masuk.</p>
            <form action="/logout" method="post" class="mt-6 grid grid-cols-2 gap-2">
                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                <button id="cancel-logout" type="button" class="rounded-xl border border-[#dfe4e0] py-2.5 text-xs font-bold">Tidak</button>
                <button type="submit" class="rounded-xl bg-[#c84f42] py-2.5 text-xs font-bold text-white hover:bg-[#b74439]">Ya, Keluar</button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.tailwindcss.com"></script>
<script src="/assets/js/dashboard.js"></script>
   
</body>
</html>
