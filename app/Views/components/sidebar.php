<nav class="col-md-3 col-lg-2 d-md-block sidebar collapse pt-3">
    <div class="position-sticky">
        <div class="text-center mb-4">
            <div class="mb-2">
                <?php if (($user['role'] ?? '') === 'admin'): ?>
                    <i class="fas fa-user-shield fa-3x text-danger"></i>
                <?php else: ?>
                    <i class="fas fa-user fa-3x text-info"></i>
                <?php endif; ?>
            </div>
            <h6 class="fw-bold"><?= esc($user['name'] ?? 'User') ?></h6>
            <small class="text-muted"><?= esc($user['email'] ?? '') ?></small>
            <div class="mt-2">
                <?php if (($user['role'] ?? '') === 'admin'): ?>
                    <span class="badge bg-danger">Administrator</span>
                <?php else: ?>
                    <span class="badge bg-info text-dark">Mahasiswa</span>
                <?php endif; ?>
            </div>
        </div>
        
        <h6 class="sidebar-heading px-3 mt-4 mb-1 text-muted">
            <span>Menu Utama</span>
        </h6>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= ($page ?? '') === 'home' ? 'active' : '' ?>" href="<?= base_url('home') ?>">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($page ?? '') === 'about' ? 'active' : '' ?>" href="<?= base_url('about') ?>">
                    <i class="fas fa-building me-2"></i>Profil Instansi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($page ?? '') === 'services' ? 'active' : '' ?>" href="<?= base_url('services') ?>">
                    <i class="fas fa-briefcase me-2"></i>Layanan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($page ?? '') === 'contact' ? 'active' : '' ?>" href="<?= base_url('contact') ?>">
                    <i class="fas fa-address-book me-2"></i>Kontak
                </a>
            </li>
        </ul>

        <!-- ====== MENU KHUSUS ADMIN ====== -->
        <?php if (($user['role'] ?? '') === 'admin'): ?>
        <h6 class="sidebar-heading px-3 mt-4 mb-1 text-muted">
            <span>Admin Panel</span>
        </h6>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= ($page ?? '') === 'admin-dashboard' ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                    <i class="fas fa-chart-line me-2"></i>Dashboard Admin
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($page ?? '') === 'admin-users' ? 'active' : '' ?>" href="<?= base_url('admin/users') ?>">
                    <i class="fas fa-users-cog me-2"></i>Kelola User
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($page ?? '') === 'admin-settings' ? 'active' : '' ?>" href="<?= base_url('admin/settings') ?>">
                    <i class="fas fa-cogs me-2"></i>Pengaturan
                </a>
            </li>
        </ul>
        <?php endif; ?>

        <!-- ====== MENU KHUSUS USER ====== -->
        <?php if (($user['role'] ?? '') === 'user'): ?>
        <h6 class="sidebar-heading px-3 mt-4 mb-1 text-muted">
            <span>Akun Saya</span>
        </h6>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= ($page ?? '') === 'profile' ? 'active' : '' ?>" href="<?= base_url('profile') ?>">
                    <i class="fas fa-id-card me-2"></i>Profile Saya
                </a>
            </li>
        </ul>
        <?php endif; ?>
        
        <hr>
        
        <div class="px-3">
            <small class="text-muted">Sistem Informasi</small>
            <div class="progress mt-2" style="height: 5px;">
                <div class="progress-bar bg-success" style="width: 75%"></div>
            </div>
            <small class="text-muted">Server Load: 75%</small>
        </div>
    </div>
</nav>