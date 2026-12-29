<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$user = $_SESSION['user'] ?? null;
$userName = $user['name'] ?? 'Pengguna';
$userRole = ucfirst($user['role'] ?? 'User');
$isEmployee = ($_SESSION['user']['role'] ?? '') === 'employee';

$words = explode(' ', trim($userName));
$initials = '';
foreach (array_slice($words, 0, 2) as $w) {
    $initials .= strtoupper(substr($w, 0, 1));
}
$initials = $initials ?: 'U';

$navLinks = [
    ['label' => 'Dashboard',   'icon' => 'grid',       'route' => '/dashboard'],
    ['label' => 'Produk',      'icon' => 'box',        'route' => '/products'],
    ['label' => 'Kategori',    'icon' => 'tag',        'route' => '/categories'],
    ['label' => 'Stok Masuk',  'icon' => 'arrow-down', 'route' => '/stock-in'],
    ['label' => 'Stok Keluar', 'icon' => 'arrow-up',   'route' => '/stock-out'],
    ['label' => 'Supplier',    'icon' => 'truck',      'route' => '/suppliers'],
    ['label' => 'Karyawan',    'icon' => 'users',      'route' => '/employees'],
    ['label' => 'Laporan',     'icon' => 'chart',      'route' => '/laporan'],
];

if ($isEmployee) {
    $navLinks = array_filter($navLinks, function ($item) {
        return !in_array($item['route'], ['/employees', '/laporan'], true);
    });
}
?>

<button id="sidebar-backdrop" aria-label="Tutup menu"
    class="fixed inset-0 z-30 hidden bg-black/35 lg:hidden"></button>
<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-[248px] -translate-x-full flex-col border-r border-white/10 bg-sidebar px-4 py-5 text-white transition-transform lg:translate-x-0">
    <div class="mb-7 flex items-center gap-3 px-2">
        <img src="/assets/img/logo.png" alt="Stokku" class="grid h-10 w-10 place-items-center rounded-xl bg-white p-0.5 shadow-sm">

        <div>
            <p class="text-[17px] font-bold tracking-[-0.02em] text-white">StokKu</p>
            <p class="text-[11px] font-medium text-white/60">Kelola stok lebih mudah</p>
        </div>
    </div>
    <p class="mb-2 px-3 text-[10px] font-bold tracking-[0.13em] text-white/45 uppercase">Menu utama</p>
    <nav id="app-navigation" class="space-y-1">
        <?php foreach ($navLinks as $item):
            $active = ($currentUri === $item['route']) ||
                ($item['route'] !== '/dashboard' && $item['route'] !== '/' && str_starts_with($currentUri, $item['route']));

            $linkClass = 'flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-[13px] font-semibold transition ' .
                ($active
                    ? 'bg-sidebar-active text-white shadow-[inset_3px_0_0_#74d498]'
                    : 'text-white/70 hover:bg-sidebar-hover hover:text-white');
        ?>
            <a href="<?= $item['route'] ?>" class="<?= $linkClass ?>">
                <span data-icon="<?= $item['icon'] ?>" data-icon-class="h-5 w-5 <?= $active ? 'text-[#8ce0aa]' : 'text-white/60' ?>"></span>
                <span><?= $item['label'] ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="mt-auto border-t border-white/10 pt-4">
        <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.06] p-3">
            <div id="profile-initials" class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#2b6b48] text-xs font-bold text-[#c6f2d5]">
                <?= htmlspecialchars($initials) ?>
            </div>
            <div class="min-w-0">
                <p id="profile-name" class="truncate text-xs font-bold text-white"><?= htmlspecialchars($userName) ?></p>
                <p id="profile-role" class="truncate text-[11px] text-white/60"><?= htmlspecialchars($userRole) ?></p>
            </div>

            <button id="logout-button" aria-label="Keluar" title="Keluar" data-icon="logout"
                data-icon-class="h-4 w-4"
                class="ml-auto rounded-lg p-1.5 text-white/60 transition hover:bg-white/10 hover:text-[#ff9b8e] cursor-pointer"></button>
        </div>
    </div>
</aside>