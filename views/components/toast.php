<div id="toast-container" class="fixed top-5 right-5 z-[9999] flex flex-col gap-2.5 pointer-events-none max-w-sm w-full px-4 sm:px-0" aria-live="polite"></div>

<?php if (session_status() === PHP_SESSION_ACTIVE): ?>
    <?php if (!empty($_SESSION['success'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (typeof showToast === 'function') {
                    showToast(<?= json_encode((string) $_SESSION['success'], JSON_UNESCAPED_UNICODE) ?>, 'success');
                }
            });
        </script>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['error'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (typeof showToast === 'function') {
                    showToast(<?= json_encode((string) $_SESSION['error'], JSON_UNESCAPED_UNICODE) ?>, 'error');
                }
            });
        </script>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
<?php endif; ?>
