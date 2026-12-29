<div id="logout-modal" data-modal
    class="modal-backdrop fixed inset-0 z-[60] hidden place-items-center bg-[#0c1d13]/45 p-4 backdrop-blur-[2px]">
    <div class="modal-panel w-full max-w-sm rounded-2xl border border-border bg-surface p-6 text-center shadow-2xl">
        <div data-icon="logout" data-icon-class="h-5 w-5"
            class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-danger-soft text-danger"></div>
        <h2 class="mt-4 text-lg font-bold text-ink">Keluar dari StokKu?</h2>
        <p class="mt-2 text-xs leading-5 text-ink-muted">Sesi Anda akan diakhiri dan Anda akan diarahkan ke halaman masuk.</p>
        <form action="/logout" method="POST" class="mt-6">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
            <div class="grid grid-cols-2 gap-2">
                <button type="button" id="cancel-logout"
                    class="btn-secondary py-2.5">Tidak</button>
                <button type="submit" id="confirm-logout"
                    class="btn-danger py-2.5 shadow-xs">Ya, Keluar</button>
            </div>
        </form>
    </div>
</div>