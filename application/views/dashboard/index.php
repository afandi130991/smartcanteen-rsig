<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Dashboard</h1>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    
    <div class="row">
      <!-- Admin View -->
      <?php if(isset($stats['total_users'])): ?>
      <div class="col-12 col-sm-6 col-md-4">
        <div class="info-box">
          <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Pengguna</span>
            <span class="info-box-number"><?= $stats['total_users'] ?></span>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-md-4">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Penjualan (Seluruh Toko)</span>
            <span class="info-box-number"><?= $stats['total_orders'] ?></span>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-md-4">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-box text-white"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Produk</span>
            <span class="info-box-number"><?= $stats['total_products'] ?></span>
          </div>
        </div>
      </div>
      
      <!-- Seller View -->
      <?php elseif($this->session->userdata('role') == 2): ?>
        <?php if(empty($stats)): ?>
        <div class="col-12">
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle mr-2"></i> Anda belum memiliki toko. Silakan hubungi admin untuk membuka toko Anda.
            </div>
        </div>
        <?php else: ?>
        <div class="col-12 col-sm-6 col-md-6">
            <div class="info-box mb-3">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-box"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Produk Anda</span>
                <span class="info-box-number"><?= $stats['total_products'] ?></span>
            </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-6">
            <div class="info-box mb-3">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-receipt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pesanan Masuk</span>
                <span class="info-box-number"><?= $stats['total_orders'] ?></span>
            </div>
            </div>
        </div>
        <?php endif; ?>

      <!-- Buyer View -->
      <?php elseif(isset($stats['my_orders'])): ?>
      <div class="col-12 col-sm-6 col-md-6">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-receipt"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Pesanan Saya</span>
            <span class="info-box-number"><?= $stats['my_orders'] ?></span>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-md-6">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-success elevation-1"><i class="fas fa-wallet"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Saldo Internal (Payroll)</span>
            <span class="info-box-number">Rp <?= number_format($user->balance, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>
      
      <div class="col-12 mt-4 text-center">
          <img src="https://cdn-icons-png.flaticon.com/512/3081/3081559.png" alt="Welcome" style="width: 200px; opacity:0.8; margin-bottom: 20px;">
          <h3 class="text-muted">Selamat Datang Canteen & Marketplace!</h3>
          <p class="text-muted">Gunakan menu di sebelah kiri untuk mulai memesan makanan atau melihat produk marketplace.</p>
          <a href="<?= site_url('canteen') ?>" class="btn btn-primary btn-lg rounded-pill px-4 mt-2 shadow-sm mr-2"><i class="fas fa-utensils mr-2"></i> Ke Smart Canteen</a>
          <a href="<?= site_url('marketplace') ?>" class="btn btn-warning btn-lg rounded-pill px-4 mt-2 shadow-sm"><i class="fas fa-store mr-2"></i> Ke Marketplace</a>
      </div>

      <?php endif; ?>
    </div>

  </div>
</section>
