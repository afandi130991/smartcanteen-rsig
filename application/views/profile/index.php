<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Profil Saya</h1>
      </div>
    </div>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    
    <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
      <h5><i class="icon fas fa-check"></i> Sukses!</h5>
      <?= $this->session->flashdata('success') ?>
    </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
      <h5><i class="icon fas fa-ban"></i> Error!</h5>
      <?= $this->session->flashdata('error') ?>
    </div>
    <?php endif; ?>

    <div class="row">
      <div class="col-md-4">

        <!-- Profile Image -->
        <div class="card card-primary card-outline">
          <div class="card-body box-profile">
            <div class="text-center">
              <?php if (!empty($user->photo)): ?>
                <img class="profile-user-img img-fluid img-circle"
                     src="<?= base_url($user->photo) ?>"
                     alt="User profile picture" 
                     style="width: 128px; height: 128px; object-fit: cover;">
              <?php else: ?>
                <div class="profile-user-img img-fluid img-circle d-flex justify-content-center align-items-center bg-light" style="width: 128px; height: 128px; margin: 0 auto; border: 3px solid #adb5bd;">
                    <i class="fas fa-user fa-5x text-secondary"></i>
                </div>
              <?php endif; ?>
            </div>

            <h3 class="profile-username text-center"><?= $user->fullname ?></h3>
            <p class="text-muted text-center"><?= $user->role_name ?></p>

            <ul class="list-group list-group-unbordered mb-3">
              <li class="list-group-item">
                <b>Username</b> <a class="float-right"><?= $user->username ?></a>
              </li>
              <li class="list-group-item">
                <b>Bergabung</b> <a class="float-right"><?= date('d F Y', strtotime($user->created_at)) ?></a>
              </li>
            </ul>

            <?= form_open_multipart('profile/update_photo') ?>
                <div class="form-group">
                    <label for="photo">Ganti Foto Profil</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="photo" name="photo" required>
                        <label class="custom-file-label" for="photo">Pilih file</label>
                      </div>
                    </div>
                    <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB</small>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><b>Upload Foto</b></button>
            <?= form_close() ?>
          </div>
        </div>

      </div>
      <!-- /.col -->
      <div class="col-md-8">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Ganti Password</h3>
          </div>
          <?= form_open('profile/change_password', ['class' => 'form-horizontal']) ?>
            <div class="card-body">
              <div class="form-group row">
                <label for="new_password" class="col-sm-3 col-form-label">Password Baru</label>
                <div class="col-sm-9">
                  <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Password Baru" required minlength="6">
                </div>
              </div>
              <div class="form-group row">
                <label for="confirm_password" class="col-sm-3 col-form-label">Konfirmasi Password</label>
                <div class="col-sm-9">
                  <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Ulangi Password Baru" required minlength="6">
                </div>
              </div>
            </div>
            <div class="card-footer">
              <button type="submit" class="btn btn-danger">Ganti Password</button>
            </div>
          <?= form_close() ?>
        </div>
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </div><!-- /.container-fluid -->
</section>

<script>
// File input trigger
$(function () {
  bsCustomFileInput.init();
});
</script>
