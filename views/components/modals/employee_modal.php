 <div id="employee-modal" data-modal
     class="modal-backdrop fixed inset-0 z-50 grid hidden place-items-center bg-[#0c1d13]/45 p-4 backdrop-blur-[2px]">
     <div class="modal-panel flex max-h-[92vh] w-full max-w-md flex-col overflow-hidden rounded-2xl border border-border bg-surface shadow-2xl">
         <div class="flex shrink-0 items-start justify-between border-b border-border-subtle px-6 py-5">
             <div>
                 <p class="page-kicker">Form data</p>
                 <h2 id="employee-modal-title" class="mt-1 text-lg font-bold text-ink">Tambah Karyawan</h2>
                 <p class="mt-1 text-xs text-ink-muted">Lengkapi informasi di bawah, lalu simpan perubahan.</p>
             </div>
             <button data-close-employee data-icon="x" data-icon-class="h-4 w-4" aria-label="Tutup"
                 class="rounded-lg p-1.5 text-ink-muted hover:bg-surface-subtle hover:text-ink transition-colors cursor-pointer"></button>
         </div>
         <form id="employee-form" class="flex-1 space-y-4 overflow-y-auto p-6" novalidate>
             <p id="employee-error" class="hidden rounded-lg bg-danger-soft p-3 text-xs font-semibold text-danger"></p>
             <label class="block text-xs font-bold text-ink" for="employee-name">Nama lengkap
                 <input id="employee-name" required name="name" class="form-input" placeholder="Nama karyawan" />
                 <p data-field-error="name" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
             </label>
             <label class="block text-xs font-bold text-ink" for="employee-email">Alamat email
                 <input id="employee-email" required name="email" type="email" class="form-input" placeholder="nama@stokku.id" />
                 <p data-field-error="email" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
             </label>
             <label class="block text-xs font-bold text-ink" for="employee-phone">Nomor telepon
                 <input id="employee-phone" required name="phone_number" class="form-input" placeholder="08xx xxxx xxxx" />
                 <p data-field-error="phone_number" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
             </label>
             <label class="block text-xs font-bold text-ink" for="employee-password">Kata sandi
                 <input id="employee-password" name="password" type="password" class="form-input" placeholder="Minimal 8 karakter" />
                 <p data-field-error="password" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
                 <small class="mt-1 block text-[11px] font-normal text-ink-muted">Saat mengubah akun, kosongkan jika kata sandi tidak diubah.</small>
             </label>
             <div class="flex justify-end gap-2 border-t border-border-subtle pt-4">
                 <button type="button" data-close-employee class="btn-secondary">Batal</button>
                 <button type="submit" class="btn-primary">Simpan Akun</button>
             </div>
         </form>
     </div>
 </div>