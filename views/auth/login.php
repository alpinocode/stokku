<?php
$title = "Masuk | StokKu";
ob_start();
?>

<section class="relative hidden overflow-hidden bg-sidebar p-14 text-white lg:flex lg:flex-col">
  <div class="absolute -top-20 -right-20 h-80 w-80 rounded-full border border-white/10"></div>
  <div class="absolute -top-2 -right-2 h-44 w-44 rounded-full border border-white/10"></div>
  <div class="relative flex items-center gap-3">
    <img src="assets/img/logo.png" alt="Stokku" class="grid h-11 w-11 place-items-center rounded-xl bg-white p-0.5">
    <div>
      <p class="text-xl font-bold">StokKu</p>
      <p class="text-[11px] text-white/60">Inventori dalam satu tempat</p>
    </div>
  </div>
  <div class="relative my-auto max-w-lg">
    <span
      class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-[11px] font-bold text-[#b9e3c5]"><span
        data-icon="check" data-icon-class="h-3.5 w-3.5"></span> Sistem inventori operasional toko</span>
    <h1 class="text-5xl leading-[1.12] font-bold tracking-[-0.045em]">Kelola stok tanpa lagi kehilangan kendali.
    </h1>
    <p class="mt-6 max-w-md text-sm leading-7 text-white/65">Pantau produk, supplier, dan pergerakan inventori
      langsung dari browser untuk keputusan bisnis yang lebih tepat.</p>
  </div>
  <div class="relative grid grid-cols-3 gap-3">
    <div class="rounded-xl border border-white/10 bg-white/[0.06] p-4">
      <p class="mb-2 font-mono text-lg font-bold text-[#a8ddb7]">01</p>
      <p class="text-xs font-semibold">Stok otomatis</p>
    </div>
    <div class="rounded-xl border border-white/10 bg-white/[0.06] p-4">
      <p class="mb-2 font-mono text-lg font-bold text-[#a8ddb7]">02</p>
      <p class="text-xs font-semibold">Akses berbasis peran</p>
    </div>
    <div class="rounded-xl border border-white/10 bg-white/[0.06] p-4">
      <p class="mb-2 font-mono text-lg font-bold text-[#a8ddb7]">03</p>
      <p class="text-xs font-semibold">Laporan lengkap</p>
    </div>
  </div>
</section>
<section class="flex items-center justify-center bg-surface p-6 md:p-12">
  <div class="w-full max-w-[420px]">
    <div class="mb-10 flex items-center gap-3 lg:hidden">
      <div data-icon="archive" data-icon-class="h-5 w-5"
        class="grid h-10 w-10 place-items-center rounded-xl bg-brand text-white"></div>
      <p class="text-lg font-bold">StokKu</p>
    </div>
    <p class="mb-2 text-xs font-bold tracking-[0.06em] text-brand uppercase">Selamat datang</p>
    <h2 class="text-3xl font-bold tracking-[-0.035em] text-ink">Masuk ke akun Anda</h2>
    <p class="mt-2 text-sm text-ink-muted">Masukkan email dan kata sandi untuk melanjutkan.</p>
    <form id="login-form" action="/login" method="post" class="mt-8 space-y-4">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
      <div>
        <label class="block text-xs font-bold text-ink" for="email">Alamat email</label>
        <input id="email" name="email" required type="email" class="form-input"
          placeholder="nama@email.com" value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>" />
      </div>
      <div>
        <label class="block text-xs font-bold text-ink" for="password">Kata sandi</label>
        <div class="relative">
          <input id="password" name="password" required type="password" autocomplete="current-password"
            class="form-input pr-10" placeholder="Masukkan kata sandi" />
          <button id="toggle-password" type="button" data-icon="eye" data-icon-class="h-4 w-4"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-muted hover:text-brand cursor-pointer"
            aria-label="Tampilkan kata sandi"></button>
        </div>
      </div>
      <?php if (!empty($error)): ?>
        <p id="login-error" role="alert" class="rounded-lg bg-danger-soft p-3 text-xs font-semibold text-danger">
          <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
      <?php endif; ?>
      <button
        class="h-11 w-full rounded-xl cursor-pointer bg-brand text-xs font-bold text-white shadow-[0_7px_18px_rgba(23,107,58,0.2)] transition hover:bg-brand-hover">Masuk
        ke StokKu</button>
    </form>
  </div>
</section>

<?php
$content = ob_get_clean();

include __DIR__ . "/../layout/auth.php";
?>