<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Info Toko</h1>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
            <div class="card card-primary card-outline">
                <div class="card-body">
                    
                    <?php if($this->session->flashdata('success')): ?>
                        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                    <?php endif; ?>
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                    <?php endif; ?>

                    <?= form_open('seller/store') ?>
                        
                        <div class="form-group">
                            <label>Nama Toko / Kantin <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($store->name) ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($store->description) ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Status</label>
                            <input type="text" class="form-control" value="<?= $store->status == 'active' ? 'Aktif (Beroperasi)' : 'Tidak Aktif' ?>" readonly disabled>
                            <small class="text-muted">Hubungi administrator untuk mengubah status operasional jika Anda ingin menutup toko.</small>
                        </div>

                        <button type="submit" class="btn btn-primary rounded-pill mt-3"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card bg-light">
                <div class="card-body text-center py-5">
                    <i class="fas fa-store-alt fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Pusat Bantuan Partner</h4>
                    <p class="text-muted">Jika Anda memiliki kendala terkait pengelolaan produk atau pesanan, silakan hubungi tim IT RSIG.</p>
                </div>
            </div>
        </div>
    </div>
  </div>
</section>
