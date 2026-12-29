<?php
$title = "Karyawan | StokKu";
$pageLabel = "Karyawan";
$pageScript = "pages/employee.js";

$rawEmployees = isset($employees) && is_iterable($employees) ? $employees : [];

$normalized = [];
foreach ($rawEmployees as $row) {
  $row = (array) $row;

  $role = strtolower(trim((string) ($row['role'] ?? '')));

  $normalized[] = [
    'id'      => $row['user_id'] ?? $row['id'] ?? null,
    'name'    => (string) ($row['name'] ?? $row['full_name'] ?? ''),
    'email'   => (string) ($row['email'] ?? ''),
    'phone'   => (string) ($row['phone'] ?? $row['phone_number'] ?? ''),
    'role'    => $role,
    'roleLabel' => format_role($role),
    'isOwner' => in_array($role, ['owner', 'pemilik'], true),
  ];
}

$search = trim((string) ($_GET['q'] ?? ''));

if (!isset($pagination)) {
  $pagination = stokku_paginate($normalized, 'employee-pagination', 'karyawan');
  $employees  = $pagination['items'];
} else {
  $employees = $normalized;
}

ob_start();
?>

<section>
  <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
      <p class="page-kicker">Manajemen Akses</p>
      <h1 class="page-title">Akun Karyawan &amp; Pemilik</h1>
      <p class="page-subtitle">Atur akun dan hak akses anggota tim toko.</p>
    </div><button id="add-employee" type="button" class="btn-primary"><span
        data-icon="plus" data-icon-class="h-4 w-4"></span> Tambah Karyawan</button>
  </div>
  <div class="card overflow-hidden">
    <div class="border-b border-border-subtle px-5 py-3.5">
      <form method="get" class="relative max-w-xs"><span data-icon="search"
          data-icon-class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-ink-muted"></span><input
          id="employee-search" name="q" value="<?= e($search) ?>" placeholder="Cari nama atau email karyawan..."
          class="search-input" />
      </form>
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
        <tbody id="employee-rows">
          <?php foreach ($employees as $employee): ?>
            <tr>
              <td>
                <div class="flex items-center gap-3">
                  <div class="grid h-[34px] w-[34px] shrink-0 place-items-center rounded-[9px] bg-brand-soft text-brand">
                    <span data-icon="users" data-icon-class="h-4 w-4"></span>
                  </div>
                  <div>
                    <b><?= e($employee['name']) ?></b>
                    <small><?= e($employee['email']) ?></small>
                  </div>
                </div>
              </td>
              <td><?= e($employee['phone'] !== '' ? $employee['phone'] : '-') ?></td>
              <td>
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold <?= $employee['isOwner'] ? 'bg-brand-soft text-brand' : 'bg-surface-subtle text-ink-secondary' ?>">
                  <?= e($employee['roleLabel']) ?>
                </span>
              </td>
              <td>
                <div class="flex gap-2">
                  <button type="button" data-edit="<?= e($employee['id']) ?>"
                    data-employee="<?= e(json_encode([
                                      'id'    => $employee['id'],
                                      'name'  => $employee['name'],
                                      'email' => $employee['email'],
                                      'phone' => $employee['phone'],
                                      'role'  => $employee['role'],
                                    ], JSON_UNESCAPED_UNICODE)) ?>"
                    class="btn-table-edit">Ubah</button>
                  <?php if (!$employee['isOwner']): ?>
                    <button type="button" data-delete="<?= e($employee['id']) ?>"
                      data-name="<?= e($employee['name']) ?>"
                      class="btn-table-delete">Hapus</button>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div id="employee-empty" class="<?= empty($employees) ? '' : 'hidden' ?> py-14 text-center text-xs <?= !empty($employeeError) ? 'font-semibold text-danger' : 'text-ink-muted' ?>">
      <?php if (!empty($employeeError)): ?>
        <?= e($employeeError) ?>
      <?php else: ?>
        <?= $search !== '' ? 'Data karyawan tidak ditemukan.' : 'Data karyawan tidak tersedia.' ?>
      <?php endif; ?>
    </div>
    <?php require __DIR__ . '/../components/pagination.php'; ?>
  </div>
</section>

<?php require __DIR__ . '/../components/modals/employee_modal.php'; ?>
<?php require __DIR__ . '/../components/modals/confirm_modal.php'; ?>

<?php
$content = ob_get_clean();

include __DIR__ . "/../layout/app.php";
?>