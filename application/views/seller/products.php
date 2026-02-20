<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Kelola Produk Saya</h1>
      </div>
      <div class="col-sm-6 text-right">
          <a href="<?= site_url('seller/add_product') ?>" class="btn btn-primary rounded-pill"><i class="fas fa-plus mr-1"></i> Tambah Produk</a>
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
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($products)): ?>
                        <?php foreach($products as $p): ?>
                        <tr>
                            <td>
                                <?php if($p->image): ?>
                                    <img src="<?= base_url('uploads/'.$p->image) ?>" width="50" class="img-thumbnail">
                                <?php else: ?>
                                    <div class="bg-secondary text-center text-white rounded" style="width: 50px; height: 50px; line-height: 50px;"><i class="fas fa-box"></i></div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($p->name) ?></strong></td>
                            <td><span class="badge badge-info"><?= $p->category_name ?></span></td>
                            <td class="text-success font-weight-bold">Rp <?= number_format($p->price, 0, ',', '.') ?></td>
                            <td><?= $p->stock ?></td>
                            <td>
                                <?php if($p->stock > 0): ?>
                                    <span class="badge badge-success">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Habis</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= site_url('seller/edit_product/'.$p->id) ?>" class="btn btn-sm btn-info" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="<?= site_url('seller/delete_product/'.$p->id) ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada produk.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</section>
