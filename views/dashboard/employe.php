<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="/assets/css/style.css" />
</head>
<body>
    <div class="min-h-screen bg-[#f6f7f9] text-[#17211b]">
    <button id="sidebar-backdrop" aria-label="Tutup menu"
      class="fixed inset-0 z-30 hidden bg-black/25 lg:hidden"></button>
    <aside id="sidebar"
      class="fixed inset-y-0 left-0 z-40 flex w-[248px] -translate-x-full flex-col border-r border-[#e7e9e7] bg-white px-4 py-5 transition-transform lg:translate-x-0">
      <div class="mb-8 flex items-center gap-3 px-2">
        <div data-icon="archive" class="grid h-10 w-10 place-items-center rounded-xl bg-[#176b3a] text-white shadow-sm">
        </div>
        <div>
          <p class="text-[17px] font-bold">StokKu</p>
          <p class="text-[11px] text-[#89908b]">Kelola stok lebih mudah</p>
        </div>
      </div>
      <p class="mb-2 px-3 text-[10px] font-bold tracking-[0.13em] text-[#a0a6a2] uppercase">Menu utama</p>
      <nav id="app-navigation" class="space-y-1"></nav>
      <div class="mt-auto border-t border-[#edf0ed] pt-4">
        <div class="flex items-center gap-3 rounded-xl bg-[#f7f8f7] p-3">
          <div id="profile-initials"
            class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#d7eadc] text-xs font-bold text-[#176b3a]">
          </div>
          <div class="min-w-0">
            <p id="profile-name" class="truncate text-xs font-bold"></p>
            <p id="profile-role" class="truncate text-[10px] text-[#8b928e]"></p>
          </div><button id="logout-button" aria-label="Keluar" data-icon="logout" data-icon-class="h-4 w-4"
            class="ml-auto rounded-lg p-1.5 text-[#8b928e]"></button>
        </div>
      </div>
    </aside>
    <main class="min-h-screen lg:ml-[248px]">
      <header
        class="sticky top-0 z-20 flex h-[68px] items-center gap-3 border-b border-[#e7e9e7] bg-white/95 px-5 backdrop-blur md:px-8">
        <button id="open-sidebar" data-icon="menu" aria-label="Buka menu" class="text-[#56605a] lg:hidden"></button>
        <div>
          <p id="page-label" class="text-[13px] font-bold"></p>
          <p class="text-[10px] text-[#8b928e]">StokKu · <span id="user-role"></span></p>
        </div>
        <div class="ml-auto flex items-center gap-2">
          <div
            class="hidden items-center gap-1.5 rounded-xl border border-[#e1e5e2] px-3 py-2 text-[10px] font-semibold text-[#6e7671] sm:flex">
            <span class="h-1.5 w-1.5 rounded-full bg-[#32a05e]"></span>Tersimpan lokal</div>
          <div class="relative"><button id="notification-button" aria-label="Notifikasi stok"
              class="relative grid h-9 w-9 place-items-center rounded-xl border border-[#e1e5e2]"><span data-icon="bell"
                data-icon-class="h-4 w-4"></span><span id="notification-count"
                class="absolute -top-1 -right-1 grid h-4 min-w-4 place-items-center rounded-full bg-[#d25b49] px-1 text-[8px] font-bold text-white"></span></button>
            <div id="notification-panel"
              class="absolute top-12 right-0 hidden w-72 rounded-2xl border border-[#e2e7e3] bg-white p-3 shadow-xl">
            </div>
          </div>
        </div>
      </header>
      <div class="mx-auto max-w-[1440px] p-5 md:p-8">
        <section>
          <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
              <p class="mb-1 text-[10px] font-bold tracking-[0.1em] text-[#176b3a] uppercase">Manajemen inventori</p>
              <h1 class="text-[26px] font-bold tracking-[-0.03em]">Akun Karyawan &amp; Pemilik</h1>
              <p class="mt-1 text-xs text-[#7c847f]">Atur akun dan hak akses anggota tim toko.</p>
            </div><button id="add-employee"
              class="flex h-10 items-center justify-center gap-2 rounded-xl bg-[#176b3a] px-4 text-xs font-bold text-white"><span
                data-icon="plus" data-icon-class="h-4 w-4"></span> Tambah Karyawan</button>
          </div>
          <div class="overflow-hidden rounded-2xl border border-[#e5e9e6] bg-white">
            <div class="border-b border-[#edf0ee] px-5 py-3">
              <div class="relative max-w-xs"><span data-icon="search"
                  data-icon-class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-[#98a09b]"></span><input
                  id="employee-search" placeholder="Cari nama karyawan..."
                  class="h-9 w-full rounded-xl border border-[#e1e5e2] bg-[#f8f9f8] pl-9 pr-4 text-xs outline-none" />
              </div>
            </div>
            <div class="overflow-x-auto">
              <table class="data-table min-w-[720px]">
                <thead>
                  <tr>
                    <th>Karyawan</th>
                    <th>Nomor telepon</th>
                    <th>Hak akses</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody id="employee-rows"></tbody>
              </table>
            </div>
            <div id="employee-empty" class="hidden py-14 text-center text-xs text-[#aab2ac]">Data karyawan tidak
              tersedia.</div>
            <div id="employee-pagination"
              class="flex items-center justify-between border-t border-[#edf0ee] px-5 py-3 text-[11px] text-[#7a827d]">
            </div>
          </div>
        </section>
      </div>
    </main>
    <div id="employee-modal" data-modal
      class="modal-backdrop fixed inset-0 z-50 grid hidden place-items-center bg-[#0c1d13]/40 p-4 backdrop-blur-[2px]">
      <div class="modal-panel max-h-[92vh] w-full max-w-md overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl">
        <div class="mb-5 flex items-start justify-between">
          <div>
            <p class="text-[10px] font-bold tracking-[0.1em] text-[#176b3a] uppercase">Form data</p>
            <h2 id="employee-modal-title" class="mt-1 text-lg font-bold">Tambah Karyawan</h2>
            <p class="mt-1 text-xs text-[#7e8681]">Lengkapi informasi di bawah, lalu simpan perubahan.</p>
          </div><button data-close-employee data-icon="x" data-icon-class="h-4 w-4" aria-label="Tutup"
            class="rounded-lg p-1.5"></button>
        </div>
        <form id="employee-form" class="space-y-4">
          <p id="employee-error" class="hidden rounded-lg bg-red-50 p-3 text-xs font-semibold text-red-700"></p><label
            class="block text-xs font-bold" for="employee-name">Nama lengkap<input id="employee-name" required
              name="name" class="form-input" placeholder="Nama karyawan" /></label><label
            class="block text-xs font-bold" for="employee-email">Alamat email<input id="employee-email" required
              name="email" type="email" class="form-input" placeholder="nama@stokku.id" /></label><label
            class="block text-xs font-bold" for="employee-phone">Nomor telepon<input id="employee-phone" required
              name="phone" class="form-input" placeholder="08xx xxxx xxxx" /></label><label
            class="block text-xs font-bold" for="employee-password">Kata sandi<input
              id="employee-password" name="password" type="password" class="form-input"
              placeholder="Minimal 8 karakter" /><small class="mt-1 block text-[10px] font-normal text-[#8b928e]">Saat
              mengubah akun, kosongkan jika kata sandi tidak diubah.</small></label>
          <div class="flex justify-end gap-2 border-t border-[#edf0ee] pt-4"><button type="button" data-close-employee
              class="rounded-xl border border-[#dde2de] px-4 py-2.5 text-xs font-bold">Batal</button><button
              class="rounded-xl bg-[#176b3a] px-4 py-2.5 text-xs font-bold text-white">Simpan Akun</button></div>
        </form>
      </div>
    </div>
    <div id="confirm-modal" data-modal
      class="modal-backdrop fixed inset-0 z-[60] grid hidden place-items-center bg-[#0c1d13]/40 p-4">
      <div class="modal-panel w-full max-w-sm rounded-2xl bg-white p-6 text-center">
        <h2 data-confirm-title class="text-lg font-bold">Hapus data?</h2>
        <p data-confirm-message class="mt-2 text-xs text-[#747d77]"></p>
        <div class="mt-6 grid grid-cols-2 gap-2"><button data-confirm-cancel
            class="rounded-xl border py-2.5 text-xs font-bold">Tidak</button><button data-confirm-submit
            class="rounded-xl bg-[#c84f42] py-2.5 text-xs font-bold text-white">Ya, Hapus</button></div>
      </div>
    </div>
    <div id="logout-modal" data-modal
      class="modal-backdrop fixed inset-0 z-[60] grid hidden place-items-center bg-[#0c1d13]/40 p-4">
      <div class="modal-panel w-full max-w-sm rounded-2xl bg-white p-6 text-center">
        <div data-icon="logout" class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-red-50 text-red-600">
        </div>
        <h2 class="mt-4 text-lg font-bold">Keluar dari StokKu?</h2>
        <p class="mt-2 text-xs text-[#747d77]">Sesi Anda akan diakhiri dan Anda akan diarahkan ke halaman masuk.</p>
        <div class="mt-6 grid grid-cols-2 gap-2"><button id="cancel-logout"
            class="rounded-xl border py-2.5 text-xs font-bold">Tidak</button><button id="confirm-logout"
            class="rounded-xl bg-[#c84f42] py-2.5 text-xs font-bold text-white">Ya, Keluar</button></div>
      </div>
    </div>
  </div>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/assets/js/dashboard.js"></script>
    <script src="/assets/js/employe.js"></script>
</body>
</html>