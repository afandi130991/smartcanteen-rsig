<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Kelola Toko & Kantin</h1>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <div class="card card-warning card-outline">
        <div class="card-body p-0">
            <table class="table table-striped table-hover">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Toko</th>
                        <th>Pemilik</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($stores as $s): ?>
                    <tr>
                        <td><?= $s->id ?></td>
                        <td><strong><?= htmlspecialchars($s->name) ?></strong><br><small class="text-muted"><?= htmlspecialchars($s->description) ?></small></td>
                        <td><?= htmlspecialchars($s->owner_name) ?></td>
                        <td><i class="fas fa-star text-warning"></i> <?= $s->rating ?></td>
                        <td>
                            <?php if($s->status == 'active'): ?>
                                <span class="badge badge-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Non-Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= site_url('admin/toggle_store_status/'.$s->id) ?>" class="btn btn-sm btn-<?= $s->status == 'active' ? 'warning' : 'success' ?>" title="Ubah Status">
                                <i class="fas fa-power-off"></i> <?= $s->status == 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</section>
