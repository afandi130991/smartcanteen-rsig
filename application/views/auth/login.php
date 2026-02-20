<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Smart Canteen & Marketplace</title>
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?=base_url('assets/adminLTE/plugins/fontawesome-free/css/all.min.css')?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?=base_url('assets/adminLTE/dist/css/adminlte.min.css')?>">
  <!-- Google Font: Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      height: 100vh;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      background: url('<?= base_url('assets/adminLTE/dist/img/bg-image.jpg') ?>') no-repeat center center fixed;
      background-size: cover;
    }

    /* Optional: Overlay to darken background for readability */
    body::before {
      content: "";
      position: absolute;
      top: 0; 
      left: 0;
      width: 100%; 
      height: 100%;
      background: rgba(0, 0, 0, 0.4); /* Dark overlay */
      /* backdrop-filter: blur(5px); Removed as requested */
      z-index: 0;
    }

    .login-box {
      width: 400px;
      z-index: 1; /* Above overlay */
      position: relative;
    }

    .card {
      background: rgba(255, 255, 255, 0.9); /* Semi-transparent white */
      border: none;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.3);
      overflow: hidden;
    }

    .card-header {
      background: transparent;
      border-bottom: none;
      padding-top: 30px;
      text-align: center;
    }

    .card-header img {
      max-width: 100px;
      margin-bottom: 10px;
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
    }

    .app-title {
      font-weight: 700;
      font-size: 1.5rem;
      color: #333;
      margin-bottom: 0;
      letter-spacing: 0.5px;
    }

    .app-subtitle {
      font-size: 0.9rem;
      color: #666;
      margin-bottom: 20px;
    }

    .form-control {
      border-radius: 10px;
      height: 45px;
      border: 1px solid #ddd;
      padding-left: 15px;
      background: #f8f9fa;
      transition: all 0.3s;
    }

    .form-control:focus {
      background: #fff;
      border-color: #28a745; /* RS Green */
      box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }
    
    .input-group-text {
      background: transparent;
      border: none;
      color: #aaa;
    }
    
    .btn-login {
       background: linear-gradient(135deg, #28a745 0%, #218838 100%); /* Green Gradient */
       border: none;
       border-radius: 10px;
       height: 45px;
       font-weight: 600;
       letter-spacing: 0.5px;
       box-shadow: 0 4px 6px rgba(40, 167, 69, 0.3);
       transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(40, 167, 69, 0.4);
        background: linear-gradient(135deg, #34ce57 0%, #28a745 100%);
    }

    .login-footer {
        text-align: center;
        margin-top: 20px;
        color: #777;
        font-size: 0.8rem;
    }
    
    /* Input Group tweak for internal icons if needed, 
       but standard AdminLTE uses append/prepend. 
       Let's keep clean input style. 
    */
    .input-group-append .input-group-text {
        border-radius: 0 10px 10px 0;
        border: 1px solid #ddd;
        border-left: none;
        background: #f8f9fa;
    }
    
    .input-group > .form-control {
        border-right: none;
    }

  </style>
</head>
<body>

<div class="login-box">
  <div class="card">
    <div class="card-header">
      <!-- Logo RS -->
      <img src="<?= base_url('assets/adminLTE/dist/img/logorsi.png') ?>" alt="Logo RS">
      <div class="app-title">SMART CANTEEN & MARKETPLACE</div>
      <div class="app-subtitle">Sistem Pemesanan Internal Komunitas RSIG</div>
    </div>
    
    <div class="card-body login-card-body px-4 pb-4">
      
      <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 10px;">
            <i class="fas fa-exclamation-circle mr-1"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
      <?php endif; ?>

      <?= form_open('auth/login') ?>
        
        <div class="form-group mb-3">
            <div class="input-group">
                <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
                <div class="input-group-append">
                    <div class="input-group-text">
                    <span class="fas fa-user"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group mb-4">
            <div class="input-group">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
                <div class="input-group-append">
                    <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block btn-login">
                <i class="fas fa-sign-in-alt mr-2"></i> Masuk Aplikasi
            </button>
          </div>
        </div>
      <?= form_close() ?>
      
      <div class="login-footer">
          &copy; <?= date('Y') ?> RS Islam Gondanglegi. All rights reserved.
      </div>

    </div>
  </div>
</div>

<!-- jQuery -->
<script src="<?=base_url('assets/adminLTE/plugins/jquery/jquery.min.js')?>"></script>
<!-- Bootstrap 4 -->
<script src="<?=base_url('assets/adminLTE/plugins/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
</body>
</html>
