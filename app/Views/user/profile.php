<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-id-card text-info me-2"></i>Profile Saya</h1>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm text-center p-4">
            <div class="mb-3">
                <i class="fas fa-user-circle fa-6x text-info"></i>
            </div>
            <h4><?= esc($user['name']) ?></h4>
            <p class="text-muted"><?= esc($user['email']) ?></p>
            <span class="badge bg-info text-dark">Mahasiswa</span>
            
            <hr>
            
            <div class="d-grid gap-2">
                <button class="btn btn-outline-info btn-sm">
                    <i class="fas fa-edit me-2"></i>Edit Profile
                </button>
                <button class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-key me-2"></i>Ganti Password
                </button>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Pribadi</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="30%"><strong>Username</strong></td>
                        <td>: <?= esc($user['username']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Nama Lengkap</strong></td>
                        <td>: <?= esc($user['name']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td>: <?= esc($user['email']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Role</strong></td>
                        <td>: <span class="badge bg-info text-dark">User (Mahasiswa)</span></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Data Akademik</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="30%"><strong>NIM</strong></td>
                        <td>: <?= esc($biodata['nim']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Jurusan</strong></td>
                        <td>: <?= esc($biodata['jurusan']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Angkatan</strong></td>
                        <td>: <?= esc($biodata['angkatan']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Alamat</strong></td>
                        <td>: <?= esc($biodata['alamat']) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>