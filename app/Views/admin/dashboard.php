<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-shield-alt text-danger me-2"></i>Dashboard Admin</h1>
</div>

<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <strong>Area Khusus Admin!</strong> Anda memiliki akses penuh ke sistem.
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-dashboard bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total User</h6>
                        <h3 class="mb-0"><?= $total_users ?? 0 ?></h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-dashboard bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Kunjungan</h6>
                        <h3 class="mb-0"><?= $total_visits ?? 0 ?></h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-eye fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-dashboard bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Admin Online</h6>
                        <h3 class="mb-0">1</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-shield fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-dashboard bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">User Online</h6>
                        <h3 class="mb-0">2</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0"><i class="fas fa-tools me-2"></i>Tools Admin</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-danger w-100 py-3">
                    <i class="fas fa-users-cog fa-2x mb-2"></i><br>
                    Kelola User
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="<?= base_url('admin/settings') ?>" class="btn btn-outline-warning w-100 py-3">
                    <i class="fas fa-cogs fa-2x mb-2"></i><br>
                    Pengaturan
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <button class="btn btn-outline-info w-100 py-3">
                    <i class="fas fa-chart-bar fa-2x mb-2"></i><br>
                    Laporan
                </button>
            </div>
        </div>
    </div>
</div>