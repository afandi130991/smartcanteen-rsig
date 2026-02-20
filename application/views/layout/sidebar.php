  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?=site_url('dashboard')?>" class="brand-link">
      <img src="<?=base_url('assets/adminLTE/dist/img/logorsi.png')?>" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.8">
      <span class="brand-text font-weight-light" style="font-size: 0.9rem;">Smart Canteen & Marketplace</span>
    </a>

    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            
            <?php 
            $current_url = uri_string();
            ?>
            
            <li class="nav-item">
                <a href="<?= site_url('profile') ?>" class="nav-link <?= ($current_url == 'profile' || $current_url == 'profile/index') ? 'active' : '' ?>">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Profil</p>
                </a>
            </li>

            <?php foreach ($sidebar_menus as $menu): ?>

                <?php if (empty($menu['children'])): ?>
                    <li class="nav-item">
                        <a href="<?= site_url($menu['url']) ?>" class="nav-link <?= ($current_url == $menu['url']) ? 'active' : '' ?>">
                            <i class="nav-icon <?= $menu['icon'] ?>"></i>
                            <p><?= $menu['title'] ?></p>
                        </a>
                    </li>
                <?php else: ?>
                    <?php 
                        // Check if any child is active to open the menu
                        $is_open = false;
                        foreach ($menu['children'] as $child) {
                            if ($current_url == $child['url']) {
                                $is_open = true;
                                break;
                            }
                        }
                    ?>
                    <li class="nav-item <?= $is_open ? 'menu-open' : '' ?>">
                        <a href="#" class="nav-link <?= $is_open ? 'active' : '' ?>">
                            <i class="nav-icon <?= $menu['icon'] ?>"></i>
                            <p>
                                <?= $menu['title'] ?>
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <?php foreach ($menu['children'] as $child): ?>
                            <li class="nav-item">
                                <a href="<?= site_url($child['url']) ?>" class="nav-link <?= ($current_url == $child['url']) ? 'active' : '' ?>">
                                    <i class="nav-icon <?= !empty($child['icon']) && $child['icon']!='far fa-circle' ? $child['icon'] : 'far fa-folder' ?>"></i>
                                    <p><?= $child['title'] ?></p>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endif; ?>

            <?php endforeach; ?>

        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
