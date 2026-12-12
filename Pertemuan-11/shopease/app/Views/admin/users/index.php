<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
  <div>
    <h1 class="h3 mb-1">Manajemen Pengguna &amp; RBAC</h1>
    <p class="text-muted small mb-0">Atur peran akses (`customer`, `operator`, `administrator`) dan status aktif akun.</p>
  </div>
</div>

<div class="se-card overflow-hidden">
  <div class="table-responsive">
    <table class="se-table">
      <thead>
        <tr>
          <th>Pengguna</th>
          <th>Email</th>
          <th>Status</th>
          <th>Role (RBAC)</th>
          <th class="text-end">Aksi Akun</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <?php $isSelf = (int) $u['id'] === (int) ($currentUser['id'] ?? 0); ?>
          <tr>
            <td class="fw-semibold">
              <?= esc($u['name']) ?>
              <?php if ($isSelf): ?><span class="small text-muted fw-normal">(Anda)</span><?php endif; ?>
            </td>
            <td class="se-mono small text-muted"><?= esc($u['email']) ?></td>
            <td>
              <span class="se-status <?= (int) $u['is_active'] ? 'se-status-active' : 'se-status-inactive' ?>">
                <span class="se-status-dot"></span><?= (int) $u['is_active'] ? 'Aktif' : 'Dibekukan' ?>
              </span>
            </td>
            <td>
              <form method="post" action="<?= site_url('admin/users/' . $u['id'] . '/role') ?>" class="d-flex gap-1 align-items-center">
                <?= csrf_field() ?>
                <select name="role" class="form-select form-select-sm" style="width:145px;" <?= $isSelf ? 'disabled' : '' ?>>
                  <?php foreach (['customer', 'operator', 'administrator'] as $r): ?>
                    <option value="<?= $r ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
                  <?php endforeach; ?>
                </select>
                <?php if (! $isSelf): ?>
                  <button type="submit" class="se-btn se-btn-secondary se-btn-sm">Ubah</button>
                <?php endif; ?>
              </form>
            </td>
            <td class="text-end">
              <?php if (! $isSelf): ?>
                <form method="post" action="<?= site_url('admin/users/' . $u['id'] . '/toggle') ?>">
                  <?= csrf_field() ?>
                  <button type="submit" class="se-btn <?= (int) $u['is_active'] ? 'se-btn-danger' : 'se-btn-secondary' ?> se-btn-sm">
                    <?= (int) $u['is_active'] ? 'Bekukan' : 'Aktifkan' ?>
                  </button>
                </form>
              <?php else: ?>
                <span class="small text-muted">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
