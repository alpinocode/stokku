

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/public/assets/css/style.css">
</head>
<body>
    <main>
         <div class="grid min-h-screen bg-[#f3f6f3] lg:grid-cols-[1.05fr_0.95fr]">
      <section class="relative hidden overflow-hidden bg-[#153d28] p-14 text-white lg:flex lg:flex-col">
        <div class="absolute -top-20 -right-20 h-80 w-80 rounded-full border border-white/10"></div>
        <div class="absolute -top-2 -right-2 h-44 w-44 rounded-full border border-white/10"></div>
        <div class="relative flex items-center gap-3">
          <div data-icon="archive" class="grid h-11 w-11 place-items-center rounded-xl bg-white text-[#176b3a]"></div>
          <div><p class="text-xl font-bold">StokKu</p><p class="text-[11px] text-white/60">Inventori dalam satu tempat</p></div>
        </div>
        <div class="relative my-auto max-w-lg">
          <span class="mb-5 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-[11px] font-bold text-[#b9e3c5]"><span data-icon="spark" data-icon-class="h-3.5 w-3.5"></span> Praktis, aman, dan mudah digunakan</span>
          <h1 class="text-5xl leading-[1.12] font-bold tracking-[-0.045em]">Kelola stok tanpa lagi kehilangan kendali.</h1>
          <p class="mt-6 max-w-md text-sm leading-7 text-white/65">Pantau barang, supplier, dan pergerakan inventori langsung dari browser untuk keputusan bisnis yang lebih tepat.</p>
        </div>
        <div class="relative grid grid-cols-3 gap-3">
          <div class="rounded-xl border border-white/10 bg-white/[0.06] p-4"><p class="mb-2 text-lg font-bold text-[#a8ddb7]">01</p><p class="text-xs font-semibold">Stok otomatis</p></div>
          <div class="rounded-xl border border-white/10 bg-white/[0.06] p-4"><p class="mb-2 text-lg font-bold text-[#a8ddb7]">02</p><p class="text-xs font-semibold">Akses berbasis peran</p></div>
          <div class="rounded-xl border border-white/10 bg-white/[0.06] p-4"><p class="mb-2 text-lg font-bold text-[#a8ddb7]">03</p><p class="text-xs font-semibold">Laporan lengkap</p></div>
        </div>
      </section>
      <section class="flex items-center justify-center p-6 md:p-12">
        <div class="w-full max-w-[420px]">
          <div class="mb-10 flex items-center gap-3 lg:hidden"><div data-icon="archive" data-icon-class="h-5 w-5" class="grid h-10 w-10 place-items-center rounded-xl bg-[#176b3a] text-white"></div><p class="text-lg font-bold">StokKu</p></div>
          <p class="mb-2 text-xs font-bold text-[#176b3a]">SELAMAT DATANG</p>
          <h2 class="text-3xl font-bold tracking-[-0.035em]">Masuk ke akun Anda</h2>
          <p class="mt-2 text-sm text-[#7d8680]">Masukkan email dan kata sandi untuk melanjutkan.</p>
          <form id="login-form" action="/login" method="post" class="mt-8 space-y-5">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <label class="block text-xs font-bold" for="email">Alamat email</label>
            <input id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required type="email" autocomplete="username" class="form-input !mt-[-13px]" placeholder="nama@email.com" />
            <label class="block text-xs font-bold" for="password">Kata sandi</label>
            <div class="relative !mt-2">
              <input id="password" name="password" required type="password" autocomplete="current-password" class="form-input pr-14" placeholder="Masukkan kata sandi" />
              <button id="toggle-password" type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#7d8680] hover:text-[#176b3a]" aria-label="Tampilkan kata sandi" aria-pressed="false">Lihat</button>
            </div>
            <?php if ($error !== null): ?>
              <p id="login-error" role="alert" class="rounded-lg bg-red-50 p-3 text-xs font-semibold text-red-700"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <button type="submit" class="h-11 w-full rounded-xl bg-[#176b3a] text-xs font-bold text-white shadow-[0_7px_18px_rgba(23,107,58,0.2)] hover:bg-[#115c31]">Masuk ke StokKu</button>
          </form>
        </div>
      </section>
    </div>
    <script>
      const passwordInput = document.getElementById('password');
      const togglePassword = document.getElementById('toggle-password');

      togglePassword.addEventListener('click', () => {
        const isVisible = passwordInput.type === 'text';
        passwordInput.type = isVisible ? 'password' : 'text';
        togglePassword.textContent = isVisible ? 'Lihat' : 'Sembunyikan';
        togglePassword.setAttribute('aria-pressed', String(!isVisible));
        togglePassword.setAttribute('aria-label', isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
      });
    </script>
    <script src="/assets/icon.js"></script>
    <script>
      document.querySelectorAll('[data-icon]').forEach((element) => {
        element.innerHTML = icon(element.dataset.icon, element.dataset.iconClass || 'h-5 w-5');
      });
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    </main>
</body>
</html>