<div class="row g-0">
    <div class="col-md-3 col-lg-2 d-none d-md-block">
        <?php $this->load->view('admin/sidebar'); ?>
    </div>

    <div class="col-md-9 col-lg-10 p-4 p-xl-5 min-vh-100 bg-light">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="display-5 fw-bold text-dark"><i class="fas fa-qrcode text-primary me-2"></i> Payment Settings</h1>
                <p class="text-muted fs-5">Upload the official GCash QR code used for customer checkouts.</p>
            </div>
        </div>

        <!-- Global notifications handled in header.php -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger fw-bold shadow-sm rounded-4 border-0 py-3 px-4 mb-4">🚨 <?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-dark text-white fw-bold py-3">
                        Active GCash QR Code
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="bg-light p-4 d-inline-block rounded-4 border shadow-sm mb-4">
                            <?php 
                                $qr_path = 'assets/images/gcash_qr.png';
                                $qr_url = file_exists('./' . $qr_path) ? base_url($qr_path) . '?v=' . time() : 'https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg'; 
                            ?>
                            <img src="<?= $qr_url ?>" alt="GCash QR Code" class="img-fluid" style="max-width: 250px;">
                        </div>

                        <?= form_open_multipart('Admin/payment_settings_action'); ?>
                            <div class="mb-4 text-start">
                                <label class="form-label fw-bold">Upload New QR Code Image</label>
                                <input class="form-control form-control-lg" type="file" name="qr_image" accept="image/*" required>
                                <small class="text-muted d-block mt-2">Recommended size: 500x500px. JPG/PNG supported.</small>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-pill">Update Global QR Code</button>
                        <?= form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
