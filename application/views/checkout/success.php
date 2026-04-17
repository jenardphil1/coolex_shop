<!-- Order Success Page -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">
            <div class="glass-card p-5 text-center shadow-lg">

                <!-- Animated Success Icon -->
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-4"
                     style="width: 90px; height: 90px; background: linear-gradient(135deg, #28a745, #20c997); box-shadow: 0 15px 35px rgba(40,167,69,0.3);">
                    <i class="fas fa-check text-white" style="font-size: 2.5rem;"></i>
                </div>

                <h1 class="fw-black mb-2" style="font-size: clamp(1.8rem, 5vw, 2.5rem);">Order Placed!</h1>
                <p class="text-muted mb-5 px-2">Thank you for your purchase! Your GCash payment is now under review. We'll process your order as soon as it's verified.</p>

                <!-- Order ID Badge -->
                <div class="rounded-3 p-4 mb-5" style="background: linear-gradient(135deg, #f8f9fa, #e9ecef);">
                    <div class="small text-muted fw-bold text-uppercase mb-2" style="font-size: 0.65rem; letter-spacing: 2px;">Tracking ID</div>
                    <div class="fw-black text-dark" style="font-size: 1.8rem; letter-spacing: 2px;">#ORD-<?= str_pad($order_id, 6, "0", STR_PAD_LEFT) ?></div>
                    <div class="small text-muted mt-1">Save this for your records</div>
                </div>

                <!-- What's Next -->
                <div class="text-start mb-5">
                    <div class="small fw-bold text-uppercase text-muted mb-3" style="font-size: 0.65rem; letter-spacing: 2px;">What happens next?</div>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex gap-3 align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background: rgba(40,167,69,0.1);">
                                <i class="fas fa-search text-success small"></i>
                            </div>
                            <div class="small">We'll <strong>verify your GCash payment</strong> within 24 hours.</div>
                        </div>
                        <div class="d-flex gap-3 align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background: rgba(0,123,255,0.1);">
                                <i class="fas fa-box text-primary small"></i>
                            </div>
                            <div class="small">Your order will be <strong>packed and dispatched</strong> once confirmed.</div>
                        </div>
                        <div class="d-flex gap-3 align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background: rgba(229,57,53,0.1);">
                                <i class="fas fa-shipping-fast text-danger small"></i>
                            </div>
                            <div class="small">Track your order status on your <strong>Profile</strong> page.</div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="<?= site_url('Customer/profile') ?>" class="modern-btn modern-btn-primary px-4 py-2 fw-bold">
                        <i class="fas fa-user me-2"></i>View My Orders
                    </a>
                    <a href="<?= site_url('Store') ?>" class="modern-btn py-2 px-4 fw-bold" style="background: transparent; border: 2px solid #333; color: #333;">
                        Continue Shopping
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
