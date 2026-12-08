<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="mb-4">
    <a href="<?= base_url('/admin/events') ?>" class="text-decoration-none small">&larr; Kembali ke Daftar Acara</a>
    <h3 class="fw-bold mt-1"><?= $event ? 'Edit Acara' : 'Tambah Acara Baru' ?></h3>
</div>

<div class="card stat-card p-4 bg-white">
    <form action="<?= $event ? base_url('/admin/events/' . $event['id'] . '/update') : base_url('/admin/events') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-medium">Nama Acara</label>
                <input type="text" name="event_name" class="form-control" value="<?= esc(old('event_name', $event['event_name'] ?? '')) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Kategori Acara</label>
                <select name="category_id" class="form-select" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (old('category_id', $event['category_id'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                            <?= esc($c['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Tanggal Acara</label>
                <input type="date" name="event_date" class="form-control" value="<?= esc(old('event_date', $event['event_date'] ?? '')) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Waktu Mulai</label>
                <input type="time" name="start_time" class="form-control" value="<?= esc(old('start_time', isset($event['start_time']) ? substr($event['start_time'], 0, 5) : '09:00')) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Waktu Selesai</label>
                <input type="time" name="end_time" class="form-control" value="<?= esc(old('end_time', isset($event['end_time']) ? substr($event['end_time'], 0, 5) : '17:00')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Nama Lokasi / Venue</label>
                <input type="text" name="venue" class="form-control" value="<?= esc(old('venue', $event['venue'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Alamat Lengkap</label>
                <input type="text" name="address" class="form-control" value="<?= esc(old('address', $event['address'] ?? '')) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-medium">Deskripsi Acara</label>
                <textarea name="description" class="form-control" rows="4"><?= esc(old('description', $event['description'] ?? '')) ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Poster Acara (JPG/PNG/WEBP, maks 2MB)</label>
                <input type="file" name="poster" class="form-control" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Status Publikasi</label>
                <select name="status" class="form-select">
                    <?php foreach (['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'] as $k => $v): ?>
                        <option value="<?= $k ?>" <?= (old('status', $event['status'] ?? 'published') === $k) ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if (session()->get('user_role') === 'super_admin' && ! empty($organizers)): ?>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Penyelenggara (Organizer)</label>
                    <select name="organizer_id" class="form-select">
                        <?php foreach ($organizers as $org): ?>
                            <option value="<?= (int) $org['id'] ?>" <?= (old('organizer_id', $event['organizer_id'] ?? '') == $org['id']) ? 'selected' : '' ?>>
                                <?= esc($org['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured" <?= ! empty($event['is_featured']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="isFeatured">Tampilkan sebagai Event Populer di Beranda</label>
                </div>
            </div>

            <?php if (! empty($officers)): ?>
                <div class="col-12">
                    <label class="form-label fw-medium">Tugaskan Ticket Officer (Validasi QR di Lokasi)</label>
                    <div class="d-flex flex-wrap gap-3">
                        <?php foreach ($officers as $off): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="officer_ids[]" value="<?= (int) $off['id'] ?>" id="off_<?= $off['id'] ?>"
                                    <?= in_array($off['id'], $assigned, false) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="off_<?= $off['id'] ?>"><?= esc($off['name']) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-tiketin px-4">Simpan Acara</button>
            <a href="<?= base_url('/admin/events') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
