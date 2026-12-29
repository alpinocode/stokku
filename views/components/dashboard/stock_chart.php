<?php

/** @var array $days */
/** @var array $productActivityData */
$days = isset($days) && is_array($days) ? $days : ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
$productActivityData = isset($productActivityData) && is_array($productActivityData) ? $productActivityData : [];
$firstCode = (string) (array_key_first($productActivityData) ?? '');
$firstName = $productActivityData[$firstCode]['name'] ?? 'Pilih Produk';
?>

<article class="card flex flex-col justify-between p-5">
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-sm font-bold text-ink">Aktivitas Stok</h2>
            <p class="mt-1 text-[11px] text-ink-muted">Tren pergerakan stok per produk (7 hari terakhir)</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <?php
            $dropdownItems = [];
            foreach ($productActivityData as $code => $prod) {
                $dropdownItems[] = [
                    'value' => (string) $code,
                    'name'  => (string) ($prod['name'] ?? ''),
                    'code'  => (string) $code,
                    'unit'  => (string) ($prod['unit'] ?? ''),
                ];
            }
            $productDropdown = [
                'containerId' => 'productDropdownContainer',
                'buttonId'    => 'productDropdownBtn',
                'labelId'     => 'productDropdownLabel',
                'arrowId'     => 'productDropdownArrow',
                'inputId'     => 'productActivitySelect',
                'menuId'      => 'productDropdownMenu',
                'searchId'    => 'chartProductSearch',
                'clearId'     => 'clearChartProductSearch',
                'listId'      => 'chartProductList',
                'emptyId'     => 'chartProductEmpty',
                'value'       => $firstCode,
                'defaultLabel' => $firstName,
                'menuAlign'   => 'right',
                'items'       => $dropdownItems,
            ];
            require __DIR__ . '/../product_dropdown.php';
            ?>
            <span class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-surface-subtle px-2.5 py-2 text-[11px] font-semibold text-ink-secondary">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-brand"></span>
                7 hari terakhir
            </span>
        </div>
    </div>

    <div class="relative w-full" style="height: 220px; min-height: 220px;">
        <canvas id="stockActivityChart"
            data-days="<?= htmlspecialchars(json_encode($days), ENT_QUOTES, 'UTF-8') ?>"
            data-chart="<?= htmlspecialchars(json_encode($productActivityData), ENT_QUOTES, 'UTF-8') ?>"
            style="display: block; width: 100%; height: 220px;"></canvas>
    </div>

    <div class="chart-legend-wrapper flex-wrap gap-2 pt-3 mt-3 border-t border-border-subtle">
        <button type="button" id="toggle-masuk" class="chart-legend-btn" title="Klik untuk sembunyikan/tampilkan Produk Masuk">
            <span class="chart-legend-dot" style="background-color: #176b3a;"></span>
            <span class="chart-legend-label">Produk Masuk</span>
        </button>
        <button type="button" id="toggle-terjual" class="chart-legend-btn" title="Klik untuk sembunyikan/tampilkan Terjual">
            <span class="chart-legend-dot" style="background-color: #2563eb;"></span>
            <span class="chart-legend-label">Terjual</span>
        </button>
        <button type="button" id="toggle-kadaluarsa" class="chart-legend-btn" title="Klik untuk sembunyikan/tampilkan Kadaluarsa">
            <span class="chart-legend-dot" style="background-color: #d97706;"></span>
            <span class="chart-legend-label">Kadaluarsa</span>
        </button>
        <button type="button" id="toggle-rusak" class="chart-legend-btn" title="Klik untuk sembunyikan/tampilkan Rusak">
            <span class="chart-legend-dot" style="background-color: #dc2626;"></span>
            <span class="chart-legend-label">Rusak</span>
        </button>
    </div>
</article>