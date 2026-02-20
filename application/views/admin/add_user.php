<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Tambah User Baru</h1>
      </div>
      <div class="col-sm-6 text-right">
          <a href="<?= site_url('admin/users') ?>" class="btn btn-default rounded-pill"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card card-primary card-outline">
                <div class="card-body">
                    
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                    <?php endif; ?>

                    <?= form_open('admin/add_user') ?>
                        
                        <div class="form-group">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Budi Santoso" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control" placeholder="Hanya huruf dan angka tanpa spasi" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" placeholder="Password untuk login" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Role (Peran) <span class="text-danger">*</span></label>
                                <select name="role" class="form-control" required>
                                    <option value="">-- Pilih Role --</option>
                                    <option value="1">Admin (Full Access)</option>
                                    <option value="2">Seller / Tenant (Bisa Buka Toko)</option>
                                    <option value="3">Buyer / Karyawan (Hanya Pembeli)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle mr-2"></i> <strong>Catatan:</strong> Jika Anda memilih role <strong>Seller</strong>, sistem akan otomatis membuatkan profil Toko kosong (dengan status Aktif) yang dapat diedit sendiri oleh Seller bersangkutan setelah mereka login.
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg rounded-pill mt-4"><i class="fas fa-user-plus mr-1"></i> Buat Akun User</button>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
  </div>
</section>
