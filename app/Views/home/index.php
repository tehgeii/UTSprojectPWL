<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-home text-primary me-2"></i>Beranda</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
        </div>
    </div>
</div>

<!-- Dashboard Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card card-dashboard bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Mahasiswa</h6>
                        <h3 class="mb-0">12.450</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-dashboard bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Dosen</h6>
                        <h3 class="mb-0">245</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chalkboard-teacher fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-dashboard bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Program Studi</h6>
                        <h3 class="mb-0">8</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-graduation-cap fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Section -->
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-university me-2"></i>Selamat Datang di UDINUS</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <h4>Universitas Dian Nuswantoro</h4>
                <p class="text-muted">
                    UDINUS adalah perguruan tinggi swasta terkemuka di Semarang yang berkomitmen 
                    untuk menghasilkan lulusan berkualitas di bidang teknologi informasi.
                </p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i>Akreditasi Unggul</li>
                    <li><i class="fas fa-check text-success me-2"></i>QS Asia University Rankings 2025</li>
                    <li><i class="fas fa-check text-success me-2"></i>Fasilitas Modern</li>
                    <li><i class="fas fa-check text-success me-2"></i>Kurikulum Berbasis Industri</li>
                </ul>
                <a href="<?= base_url('about') ?>" class="btn btn-primary">
                    <i class="fas fa-arrow-right me-2"></i>Pelajari Lebih Lanjut
                </a>
            </div>
            <div class="col-md-4">
                <img src="https://via.placeholder.com/400x300/1a5276/ffffff?text=UDINUS+Campus" 
                     alt="Kampus UDINUS" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>