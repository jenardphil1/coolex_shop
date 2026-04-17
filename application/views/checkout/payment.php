<!-- GCash Payment Page -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            
            <!-- Page Header -->
            <div class="mb-5 text-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-4 shadow" 
                     style="width: 80px; height: 80px; background: linear-gradient(135deg, #007bff, #0056b3); border: 4px solid #fff;">
                    <i class="fas fa-mobile-alt text-white fs-2"></i>
                </div>
                <h1 class="fw-black display-6 mb-2">COMPLETE YOUR PAYMENT</h1>
                <p class="text-muted fs-5">Order <span class="bg-light px-2 rounded fw-bold text-dark">#<?= str_pad($order->id, 5, '0', STR_PAD_LEFT) ?></span> — Total: <strong class="text-danger"><?= format_php($order->total_amount, false) ?></strong></p>
            </div>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 fw-bold p-3">
                    <i class="fas fa-exclamation-triangle me-2"></i><?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- Left: QR Code -->
                <div class="col-md-5 col-lg-4">
                    <div class="glass-card p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center border-0">
                        <div class="small fw-bold text-uppercase text-muted mb-4" style="font-size: 0.65rem; letter-spacing: 2px;">Scan to Pay with GCash</div>
                        <div class="p-3 bg-white rounded-4 shadow-sm border d-inline-block mb-4" style="border-style: dashed !important; border-width: 2px !important;">
                            <?php
                                $qr_path = 'assets/images/gcash_qr.png';
                                $qr_url = file_exists('./' . $qr_path) ? base_url($qr_path) . '?v=' . time() : 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=GCashPayment';
                            ?>
                            <img src="<?= $qr_url ?>" alt="GCash QR Code" style="width: 100%; max-width: 200px; height: auto; display: block;">
                        </div>
                        <div class="fw-black h5 mb-1 italicized">JUAN DELA CRUZ</div>
                        <div class="text-muted small fw-bold mb-4">0917-000-0000</div>
                        <div class="badge bg-white text-dark border p-3 rounded-4 shadow-sm w-100">
                            <i class="fas fa-shield-alt me-2 text-success"></i> 
                            <span class="small fw-bold text-uppercase" style="letter-spacing: 0.5px;">Verified Merchant</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Upload Section -->
                <div class="col-md-7 col-lg-8">
                    <div class="glass-card p-4 p-md-5 h-100 border-0">
                        <h5 class="fw-black mb-1">PAYMENT DETAILS</h5>
                        <p class="text-muted small mb-5">Please follow the steps below to confirm your transfer.</p>

                        <?= form_open_multipart('Checkout/confirm_payment'); ?>
                        <input type="hidden" name="order_id" value="<?= $order->id ?>">

                        <!-- Steps guide -->
                        <div class="d-flex flex-column gap-4 mb-5">
                            <div class="d-flex gap-3 align-items-start">
                                <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center fw-black flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.8rem; box-shadow: 0 4px 10px rgba(220,53,69,0.3);">1</div>
                                <div class="small pt-1">Scan the QR code or send exactly <strong class="text-danger"><?= format_php($order->total_amount, false) ?></strong> to the number listed.</div>
                            </div>
                            <div class="d-flex gap-3 align-items-start">
                                <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center fw-black flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.8rem; box-shadow: 0 4px 10px rgba(220,53,69,0.3);">2</div>
                                <div class="small pt-1">Copy the <strong>13-digit Reference Number</strong> from your GCash confirmation SMS or app screen.</div>
                            </div>
                            <div class="d-flex gap-3 align-items-start">
                                <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center fw-black flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.8rem; box-shadow: 0 4px 10px rgba(220,53,69,0.3);">3</div>
                                <div class="small pt-1">Enter the No. below and upload a screenshot of your receipt for faster verification.</div>
                            </div>
                        </div>

                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted mb-2" style="font-size: 0.65rem; letter-spacing: 1.5px;">GCash Reference Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="fas fa-hashtag text-muted small"></i></span>
                                    <input type="text" name="payment_ref_no" class="form-control border-start-0 rounded-end-4 p-2 fw-bold" required
                                        placeholder="e.g. 9012 3456 78901" maxlength="20">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted mb-2" style="font-size: 0.65rem; letter-spacing: 1.5px;">Receipt Screenshot</label>
                                <input type="file" name="receipt" class="form-control rounded-4 shadow-sm p-2 small" accept="image/*">
                            </div>
                        </div>

                        <button class="modern-btn modern-btn-primary w-100 py-3 fw-black fs-5 shadow" type="submit">
                            <i class="fas fa-paper-plane me-2"></i>SUBMIT PAYMENT
                        </button>
                        
                        <div class="text-center mt-4">
                            <p class="text-muted" style="font-size: 0.75rem;">
                                <i class="fas fa-info-circle me-1"></i> Your order status will update to <span class="badge bg-light text-dark">Pending Verification</span> after submission.
                            </p>
                        </div>
                        <?= form_close(); ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
v>