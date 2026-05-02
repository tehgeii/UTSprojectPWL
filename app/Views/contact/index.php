<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-envelope text-success me-2"></i>Kontak Kami</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-address-card me-2"></i>Informasi Kontak</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6><i class="fas fa-map-marker-alt text-danger me-2"></i>Alamat</h6>
                    <p class="text-muted"><?= esc($contact_info['alamat']) ?></p>
                </div>
                <div class="mb-3">
                    <h6><i class="fas fa-phone text-success me-2"></i>Telepon</h6>
                    <p class="text-muted"><?= esc($contact_info['telepon']) ?></p>
                </div>
                <div class="mb-3">
                    <h6><i class="fas fa-envelope text-primary me-2"></i>Email</h6>
                    <p class="text-muted"><?= esc($contact_info['email']) ?></p>
                </div>
                <div class="mb-3">
                    <h6><i class="fas fa-globe text-info me-2"></i>Website</h6>
                    <p class="text-muted"><?= esc($contact_info['website']) ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-paper-plane me-2"></i>Kirim Pesan</h5>
            </div>
            <div class="card-body">
                <form action="#" method="post">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan</label>
                        <textarea class="form-control" id="pesan" name="pesan" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-send me-2"></i>Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>