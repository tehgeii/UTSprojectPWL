<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-cogs text-warning me-2"></i>Layanan Kami</h1>
</div>

<div class="row">
    <?php foreach ($services as $service): ?>
    <div class="col-md-4 mb-4">
        <div class="card card-dashboard h-100">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <i class="fas <?= esc($service['icon']) ?> fa-3x text-primary"></i>
                </div>
                <h5 class="card-title"><?= esc($service['title']) ?></h5>
                <p class="card-text text-muted"><?= esc($service['desc']) ?></p>
                <a href="#" class="btn btn-outline-primary btn-sm">Detail Layanan</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="card shadow-sm mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-handshake me-2"></i>Kerjasama Industri</h5>
    </div>
    <div class="card-body">
        <p>UDINUS telah menjalin kerjasama dengan berbagai perusahaan teknologi terkemuka:</p>
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-3">
                <div class="p-3 border rounded">
                    <i class="fab fa-google fa-2x text-danger mb-2"></i>
                    <div>Google</div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="p-3 border rounded">
                    <i class="fab fa-microsoft fa-2x text-primary mb-2"></i>
                    <div>Microsoft</div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="p-3 border rounded">
                    <i class="fab fa-aws fa-2x text-warning mb-2"></i>
                    <div>Amazon AWS</div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="p-3 border rounded">
                    <i class="fab fa-oracle fa-2x text-danger mb-2"></i>
                    <div>Oracle</div>
                </div>
            </div>
        </div>
    </div>
</div>