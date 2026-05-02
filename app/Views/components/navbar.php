<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= base_url('home') ?>">
            <i class="fas fa-university me-2"></i>
            UDINUS Profile
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <!-- Menu Umum (Admin & User) -->
                <li class="nav-item <?= ($page ?? '') === 'home' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('home') ?>">
                        <i class="fas fa-home me-1"></i> Beranda
                    </a>
                </li>
                <li class="nav-item <?= ($page ?? '') === 'about' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('about') ?>">
                        <i class="fas fa-info-circle me-1"></i> Tentang
                    </a>
                </li>
                <li class="nav-item <?= ($page ?? '') === 'services' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('services') ?>">
                        <i class="fas fa-cogs me-1"></i> Layanan
                    </a>
                </li>
                <li class="nav-item <?= ($page ?? '') === 'contact' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('contact') ?>">
                        <i class="fas fa-envelope me-1"></i> Kontak
                    </a>
                </li>

                <!-- ====== MENU KHUSUS ADMIN ====== -->
                <?php if (($user['role'] ?? '') === 'admin'): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-shield-alt me-1"></i> Admin
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item <?= ($page ?? '') === 'admin-dashboard' ? 'active' : '' ?>" 
                               href="<?= base_url('admin/dashboard') ?>">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?= ($page ?? '') === 'admin-users' ? 'active' : '' ?>" 
                               href="<?= base_url('admin/users') ?>">
                                <i class="fas fa-users me-2"></i>Kelola User
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?= ($page ?? '') === 'admin-settings' ? 'active' : '' ?>" 
                               href="<?= base_url('admin/settings') ?>">
                                <i class="fas fa-cog me-2"></i>Pengaturan
                            </a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?>

                <!-- ====== MENU KHUSUS USER (NON-ADMIN) ====== -->
                <?php if (($user['role'] ?? '') === 'user'): ?>
                <li class="nav-item <?= ($page ?? '') === 'profile' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('profile') ?>">
                        <i class="fas fa-id-card me-1"></i> Profile Saya
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            
            <!-- User Info & Logout -->
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i>
                        <?= esc($user['name'] ?? 'User') ?>
                        <!-- Badge Role -->
                        <?php if (($user['role'] ?? '') === 'admin'): ?>
                            <span class="badge bg-danger ms-1">ADMIN</span>
                        <?php else: ?>
                            <span class="badge bg-info text-dark ms-1">USER</span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="dropdown-item-text">
                            <small class="text-muted"><?= esc($user['email'] ?? '') ?></small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="<?= base_url('logout') ?>">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>