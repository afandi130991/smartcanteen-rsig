<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($title) ? $title . ' - Checklist Bidang Umum' : 'Checklist Bidang Umum' ?></title>
  
  <!-- Google Font: Inter -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- AdminLTE core -->
  <link rel="stylesheet" href="<?=base_url('assets/adminLTE/plugins/fontawesome-free/css/all.min.css')?>">
  <link rel="stylesheet" href="<?=base_url('assets/adminLTE/dist/css/adminlte.min.css')?>">
  <link rel="stylesheet" href="<?=base_url('assets/adminLTE/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')?>">
  <link rel="stylesheet" href="<?=base_url('assets/adminLTE/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')?>">
  <link rel="stylesheet" href="<?=base_url('assets/style.css?v=1.0')?>">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block"><a href="<?=site_url('dashboard')?>" class="nav-link">Dashboard</a></li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-user-circle"></i>
          <span class="ml-1"><?= $user->fullname ?? 'Guest' ?></span>
        </a>
        <div class="dropdown-menu dropdown-menu-right">
            <span class="dropdown-item-text text-muted small">
                Role: <b><?= $user->role_name ?? '-' ?></b>
            </span>
          <div class="dropdown-divider"></div>
          <a href="<?=site_url('profile')?>" class="dropdown-item">
            <i class="fas fa-user mr-2"></i> Profil
          </a>
          <div class="dropdown-divider"></div>
          <a href="<?=site_url('auth/logout')?>" class="dropdown-item">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
          </a>
        </div>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->
