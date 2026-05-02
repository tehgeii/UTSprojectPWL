<?= $this->extend('layout_clear') ?>

<?= $this->section('content') ?>

<div class="login-container">
    <div class="login-header">
        <div class="mb-3">
            <i class="fas fa-university fa-4x text-primary"></i>
        </div>
        <h3>UDINUS Web Profile</h3>
        <p class="text-muted">Sistem Informasi - Pemrograman Web Lanjut</p>
    </div>

    <form action="<?= base_url('login') ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="username" name="username" 
                   placeholder="Username" required autofocus
                   value="<?= old('username') ?>">
            <label for="username"><i class="fas fa-user me-2"></i>Username</label>
        </div>
        
        <div class="form-floating mb-4">
            <input type="password" class="form-control" id="password" name="password" 
                   placeholder="Password" required>
            <label for="password"><i class="fas fa-lock me-2"></i>Password</label>
        </div>
        
        <div class="d-grid">
            <button type="submit" class="btn btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>Login
            </button>
        </div>
    </form>

    <div class="mt-4 text-center">
        <small class="text-muted">
            <i class="fas fa-info-circle me-1"></i>
            Default: <strong>admin</strong> / <strong>admin123</strong>
        </small>
    </div>
    
    <hr class="my-4">
    
    <div class="text-center">
        <small class="text-muted">
            &copy; 2026 UDINUS - Fakultas Ilmu Komputer<br>
            Kelompok A11.4404
        </small>
    </div>
</div>

<?= $this->endSection() ?>