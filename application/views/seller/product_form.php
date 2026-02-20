<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1><?= $title ?></h1>
      </div>
      <div class="col-sm-6 text-right">
          <a href="<?= site_url('seller/products') ?>" class="btn btn-default rounded-pill"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <div class="card card-primary card-outline">
        <div class="card-body">
            
            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
            <?php endif; ?>

            <?php 
                $is_edit = isset($product); 
                $action_url = $is_edit ? 'seller/edit_product/'.$product->id : 'seller/add_product';
            ?>
            <?= form_open_multipart($action_url) ?>
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="<?= $is_edit ? htmlspecialchars($product->name) : '' ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="description" class="form-control" rows="4"><?= $is_edit ? htmlspecialchars($product->description) : '' ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Kategori <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach($categories as $c): ?>
                                        <option value="<?= $c->id ?>" <?= $is_edit && $product->category_id == $c->id ? 'selected' : '' ?>><?= $c->name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="price" class="form-control" value="<?= $is_edit ? $product->price : '' ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control" value="<?= $is_edit ? $product->stock : 0 ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Foto Produk</label>
                            <input type="file" name="image" class="form-control-file" accept="image/*">
                            <?php if($is_edit && $product->image): ?>
                                <div class="mt-2">
                                    <img src="<?= base_url('uploads/'.$product->image) ?>" class="img-thumbnail" style="max-height: 150px;">
                                    <p class="text-muted small">Biarkan kosong jika tidak ingin mengubah foto.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="card bg-light mt-4">
                            <div class="card-body">
                                <h6><strong>Pengaturan Pre-Order</strong></h6>
                                <div class="custom-control custom-switch mb-3">
                                    <input type="checkbox" class="custom-control-input" id="isPreorderSwitch" name="is_preorder" value="1" <?= $is_edit && $product->is_preorder ? 'checked' : '' ?>>
                                    <label class="custom-control-label" for="isPreorderSwitch">Aktifkan Pre-Order</label>
                                </div>
                                <div class="form-group" id="preorderTimeInput" <?= $is_edit && $product->is_preorder ? '' : 'style="display:none;"' ?>>
                                    <label>Batas Waktu Pesan (Misal: 10:00)</label>
                                    <input type="time" name="preorder_time" class="form-control" value="<?= $is_edit ? $product->preorder_time : '' ?>">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success btn-block btn-lg rounded-pill mt-4"><i class="fas fa-save mr-1"></i> Simpan Produk</button>
                    </div>
                </div>

            <?= form_close() ?>
        </div>
    </div>
  </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var isPreorderSwitch = document.getElementById('isPreorderSwitch');
    var preorderTimeInput = document.getElementById('preorderTimeInput');

    isPreorderSwitch.addEventListener('change', function() {
        if(this.checked) {
            preorderTimeInput.style.display = 'block';
        } else {
            preorderTimeInput.style.display = 'none';
        }
    });
});
</script>
