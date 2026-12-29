   <div id="category-modal" data-modal
       class="modal-backdrop fixed inset-0 z-50 grid hidden place-items-center bg-[#0c1d13]/45 p-4 backdrop-blur-[2px]">
       <div class="modal-panel flex max-h-[92vh] w-full max-w-md flex-col overflow-hidden rounded-2xl border border-border bg-surface shadow-2xl">
           <div class="flex shrink-0 items-start justify-between border-b border-border-subtle px-6 py-5">
               <div>
                   <p class="page-kicker">Form data</p>
                   <h2 id="category-modal-title" class="mt-1 text-lg font-bold text-ink">Tambah Kategori</h2>
                   <p class="mt-1 text-xs text-ink-muted">Lengkapi informasi di bawah, lalu simpan perubahan.</p>
               </div><button data-close-category data-icon="x" data-icon-class="h-4 w-4"
                   class="rounded-lg p-1.5 text-ink-muted hover:bg-surface-subtle hover:text-ink transition-colors cursor-pointer" aria-label="Tutup"></button>
           </div>
           <form id="category-form" class="flex-1 space-y-4 overflow-y-auto p-6" novalidate>
               <p id="category-error" class="hidden rounded-lg bg-danger-soft p-3 text-xs font-semibold text-danger"></p>

               <div id="category-readonly-fields" class="hidden">
                   <label class="block text-xs font-bold text-ink" for="category-code">Kode kategori
                       <input id="category-code" disabled class="form-input font-mono disabled:cursor-not-allowed disabled:bg-surface-subtle disabled:text-ink-muted" placeholder="Contoh: KTG-001" />
                   </label>
               </div>

               <label class="block text-xs font-bold text-ink" for="category-name">Nama kategori
                   <input id="category-name" required name="category" class="form-input" placeholder="Contoh: Bahan Pokok" autocomplete="off" />
                   <p data-field-error="category" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
               </label>

               <label class="block text-xs font-bold text-ink" for="category-description">Keterangan
                   <textarea id="category-description" name="description" rows="4" class="form-input !h-auto" style="padding: 12px"
                       placeholder="Deskripsi singkat kategori (opsional)"></textarea>
                   <p data-field-error="description" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
               </label>

               <div class="flex justify-end gap-2 border-t border-border-subtle pt-4">
                   <button type="button" data-close-category class="btn-secondary">Batal</button>
                   <button type="submit" class="btn-primary">Simpan</button>
               </div>
           </form>
       </div>
   </div>