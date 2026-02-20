<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Kelola User</h1>
      </div>
      <div class="col-sm-6 text-right">
          <a href="<?= site_url('admin/add_user') ?>" class="btn btn-primary rounded-pill"><i class="fas fa-plus mr-1"></i> Tambah User Baru</a>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <div class="card card-primary card-outline">
        <div class="card-body p-0">
            <table class="table table-striped table-hover">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Saldo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $u): ?>
                    <tr>
                        <td><?= $u->id ?></td>
                        <td><?= htmlspecialchars($u->name) ?></td>
                        <td><?= htmlspecialchars($u->username) ?></td>
                        <td><?= htmlspecialchars($u->email) ?></td>
                        <td>
                            <?php 
                                if($u->role == 1) echo '<span class="badge badge-danger">Admin</span>';
                                elseif($u->role == 2) echo '<span class="badge badge-warning">Seller</span>';
                                else echo '<span class="badge badge-success">Buyer/Employee</span>';
                            ?>
                        </td>
                        <td>Rp <?= number_format($u->balance, 0, ',', '.') ?></td>
                        <td>
                            <?php if($u->is_active): ?>
                                <span class="badge badge-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Non-Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($u->id != $this->session->userdata('user_id')): ?>
                                <a href="<?= site_url('admin/toggle_user_status/'.$u->id) ?>" class="btn btn-sm btn-<?= $u->is_active ? 'warning' : 'success' ?>" title="Ubah Status">
                                    <i class="fas fa-power-off"></i> <?= $u->is_active ? 'Nonaktifkan' : 'Aktifkan' ?>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</section>
