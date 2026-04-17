<!-- Profile Page -->
<div class="container py-5">

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 shadow-sm mb-4" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if (isset($customer->is_verified) && $customer->is_verified == 0): ?>
    <div class="mb-4" style="background: linear-gradient(135deg, rgba(255,152,0,0.12), rgba(255,152,0,0.06)); border: 1px solid rgba(255,152,0,0.4); border-radius: 14px; padding: 22px 26px;">
        <div class="d-flex align-items-start gap-3 flex-wrap">
            <div style="font-size: 1.8rem; line-height:1;">⚠️</div>
            <div class="flex-grow-1">
                <div class="fw-bold mb-1" style="color:#ff9800; font-size: 1rem;">Email Not Verified</div>
                <div class="text-muted small mb-3">Enter the 6-digit code sent to <strong><?= htmlspecialchars($customer->email) ?></strong> to verify your account and unlock checkout.</div>
                <form action="<?= site_url('Customer/submit_code') ?>" method="POST" class="d-flex align-items-center gap-2 flex-wrap">
                    <input type="text" name="verification_code"
                           maxlength="6" minlength="6" pattern="\d{6}" required
                           placeholder="######"
                           class="form-control rounded-3 text-center fw-bold px-2 py-1 shadow-none"
                           style="max-width: 80px; font-size: 0.75rem; letter-spacing: 1px; height: 32px; border: 1.5px solid rgba(255,152,0,0.4);">
                    <button type="submit" class="modern-btn modern-btn-sm fw-bold px-3" style="background:#ff9800; color:#fff; border:none; height: 32px; font-size: 0.75rem; line-height: 1;">
                        <i class="fas fa-check me-1"></i> Verify
                    </button>
                    <a href="<?= site_url('Customer/resend_verification') ?>" class="btn btn-link btn-sm text-muted p-0 ms-1" style="text-decoration:underline; font-size:0.8rem;">
                        Resend code
                    </a>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Page Header -->
    <div class="d-flex flex-row justify-content-between align-items-center mb-5 gap-3">
        <div class="d-flex align-items-center gap-3 overflow-hidden">
            <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                 style="width: 54px; height: 54px; box-shadow: 0 8px 20px rgba(229,57,53,0.25) !important;">
                <span class="fs-3 fw-bold text-white"><?= strtoupper(substr($customer->first_name, 0, 1)) ?></span>
            </div>
            <div class="overflow-hidden">
                <h1 class="fw-black m-0 text-truncate" style="font-size: clamp(1.1rem, 3vw, 1.6rem); line-height: 1.1;">
                    <?php 
                        $fullName = trim($customer->first_name . ' ' . $customer->last_name);
                        if ($customer->first_name === $customer->last_name) {
                            $fullName = $customer->first_name;
                        }
                        echo htmlspecialchars($fullName);
                    ?>
                </h1>
                <span class="badge bg-danger rounded-pill px-3 py-1 mt-1 small fw-bold" style="font-size: 0.6rem;">TRAINER LEVEL 1</span>
            </div>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
            <button type="button" class="modern-btn modern-btn-sm modern-btn-primary" data-toggle="modal" data-target="#editProfileModal">
                <i class="fas fa-edit d-md-inline-block d-none"></i> Edit
            </button>
            <a href="<?= site_url('Customer/logout') ?>" class="modern-btn modern-btn-sm" style="background: transparent; border: 2px solid #e53935; color: #e53935;">
                Sign Out
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left: Info Cards -->
        <div class="col-lg-4">
            <!-- Account Info -->
            <div class="glass-card p-4 mb-4">
                <h6 class="fw-bold text-uppercase opacity-50 mb-3" style="font-size: 0.7rem; letter-spacing: 2px;">Account Info</h6>
                
                <div class="mb-3">
                    <div class="small text-muted fw-bold text-uppercase mb-1" style="font-size: 0.65rem; letter-spacing: 1px;">Email</div>
                    <div class="fw-bold"><?= htmlspecialchars($customer->email) ?></div>
                </div>
                
                <div class="mb-3">
                    <div class="small text-muted fw-bold text-uppercase mb-1" style="font-size: 0.65rem; letter-spacing: 1px;">Phone Number</div>
                    <div class="<?= empty($customer->phone) ? 'text-muted fst-italic opacity-50' : 'fw-bold' ?>">
                        <?= !empty($customer->phone) ? htmlspecialchars($customer->phone) : 'No phone linked' ?>
                    </div>
                </div>
                
                <div class="mb-1">
                    <div class="small text-muted fw-bold text-uppercase mb-1" style="font-size: 0.65rem; letter-spacing: 1px;">Member Since</div>
                    <div class="fw-bold"><?= isset($customer->created_at) ? date('M d, Y', strtotime($customer->created_at)) : 'Legacy Trainer' ?></div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="glass-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-uppercase opacity-50 m-0" style="font-size: 0.7rem; letter-spacing: 2px;">Default Address</h6>
                </div>
                
                <?php if (!empty($customer->address)): ?>
                    <div class="d-flex gap-3 align-items-start">
                        <div class="text-danger mt-1"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <div class="fw-bold"><?= htmlspecialchars($customer->address) ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($customer->city) ?>, <?= htmlspecialchars($customer->state) ?> <?= htmlspecialchars($customer->zip_code) ?></div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 opacity-50">
                        <i class="fas fa-map-marker-alt text-muted mb-2 d-block" style="font-size: 1.5rem;"></i>
                        <div class="small text-muted fst-italic">No address saved yet</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right: Order History -->
        <div class="col-lg-8">
            <div class="glass-card p-4 p-md-5">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h5 class="fw-black m-0">Order History</h5>
                        <div class="small text-muted mt-1"><?= count($orders) ?> total orders</div>
                    </div>
                    <a href="<?= site_url('Store') ?>" class="modern-btn modern-btn-primary py-2 px-4 small fw-bold">
                        <i class="fas fa-plus me-1"></i> Shop More
                    </a>
                </div>

                <?php if (empty($orders)): ?>
                    <div class="text-center py-5 opacity-60">
                        <div class="display-4 mb-3">📭</div>
                        <h5 class="fw-bold mb-2">No orders yet</h5>
                        <p class="text-muted small">Start exploring the store and add some cards to your collection!</p>
                        <a href="<?= site_url('Store') ?>" class="modern-btn modern-btn-primary px-5 mt-2">Explore Store</a>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($orders as $index => $order):
                            $status = strtolower($order->status);
                            $badgeClass = 'bg-secondary';
                            $badgeIcon = 'fa-clock';
                            if (strpos($status, 'paid') !== false || strpos($status, 'completed') !== false || strpos($status, 'shipped') !== false) {
                                $badgeClass = 'bg-success'; $badgeIcon = 'fa-check-circle';
                            }
                            if (strpos($status, 'pay') !== false || strpos($status, 'pending') !== false) {
                                $badgeClass = 'bg-warning text-dark'; $badgeIcon = 'fa-hourglass-half';
                            }
                            if (strpos($status, 'cancelled') !== false) {
                                $badgeClass = 'bg-danger'; $badgeIcon = 'fa-times-circle';
                            }
                        ?>
                        <div class="border rounded-3 overflow-hidden" style="background: rgba(255,255,255,0.5);">
                            <!-- Order Header -->
                            <button class="btn btn-block w-100 text-start p-4 shadow-none border-0 bg-transparent"
                                    type="button" data-toggle="collapse" data-target="#collapse<?= $order->id ?>"
                                    aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div>
                                        <div class="text-muted small fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">Order #<?= str_pad($order->id, 5, '0', STR_PAD_LEFT) ?></div>
                                        <div class="fw-bold mt-1"><?= date('F j, Y', strtotime($order->created_at)) ?></div>
                                    </div>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="badge <?= $badgeClass ?> rounded-pill px-3 py-2 fw-bold">
                                            <i class="fas <?= $badgeIcon ?> me-1"></i>
                                            <?= htmlspecialchars(strtoupper($order->status)) ?>
                                        </span>
                                        <div class="text-end">
                                            <div class="small text-muted fw-bold text-uppercase" style="font-size: 0.6rem;">Total</div>
                                            <div class="fw-black text-danger fs-5"><?= format_php($order->total_amount, false) ?></div>
                                        </div>
                                        <i class="fas fa-chevron-down text-muted order-chevron" style="transition: transform 0.3s;"></i>
                                    </div>
                                </div>
                            </button>

                            <!-- Order Details -->
                            <div id="collapse<?= $order->id ?>" class="collapse <?= $index === 0 ? 'show' : '' ?>">
                                <div class="px-4 pb-4 pt-0">
                                    <div class="border-top pt-3">
                                        <!-- Shipping Info -->
                                        <div class="bg-light rounded-3 p-3 mb-3 d-flex gap-3 align-items-start">
                                            <i class="fas fa-shipping-fast text-primary mt-1"></i>
                                            <div>
                                                <div class="small text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Shipping To</div>
                                                <div class="fw-bold small"><?= htmlspecialchars($order->shipping_address) ?></div>
                                                <div class="text-muted small"><i class="fas fa-phone me-1"></i><?= htmlspecialchars($order->phone_number) ?></div>
                                            </div>
                                        </div>

                                        <!-- Items -->
                                        <div class="small fw-bold text-muted text-uppercase mb-2" style="font-size: 0.6rem; letter-spacing: 1px;">Items Ordered</div>
                                        <div class="d-flex flex-column gap-2">
                                            <?php foreach ($order->items as $item):
                                                $catIcon = 'fas fa-ghost text-primary';
                                                if($item->category == 'magic') $catIcon = 'fas fa-khanda text-danger';
                                                if($item->category == 'lorcana') $catIcon = 'fas fa-star text-warning';
                                                if($item->category == 'onepiece') $catIcon = 'fas fa-skull-crossbones text-dark';
                                            ?>
                                            <div class="d-flex align-items-center gap-3 p-2 rounded-2" style="background: rgba(0,0,0,0.03);">
                                                <div class="flex-grow-1 ms-1">
                                                    <div class="fw-bold small"><?= htmlspecialchars($item->name) ?></div>
                                                    <div class="text-muted" style="font-size: 0.65rem;"><?= strtoupper(htmlspecialchars($item->category)) ?></div>
                                                </div>
                                                <div class="text-end">
                                                    <div class="fw-bold small"><?= format_php($item->price * $item->quantity, false) ?></div>
                                                    <div class="text-muted" style="font-size: 0.65rem;">x<?= $item->quantity ?></div>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- EDIT PROFILE MODAL -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.5rem;">
            <div class="modal-header border-0 p-4 pb-2">
                <h5 class="modal-title fw-bold fs-4">Update Your Profile</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= site_url('Customer/update_profile_action') ?>" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">First Name</label>
                            <input type="text" name="first_name" class="form-control rounded-3 shadow-sm" value="<?= htmlspecialchars($customer->first_name) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Last Name</label>
                            <input type="text" name="last_name" class="form-control rounded-3 shadow-sm" value="<?= htmlspecialchars($customer->last_name) ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Phone Number</label>
                            <input type="text" name="phone" class="form-control rounded-3 shadow-sm" value="<?= htmlspecialchars($customer->phone) ?>" placeholder="0917 XXX XXXX">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Street / Barangay / House No.</label>
                            <textarea name="address" class="form-control rounded-3 shadow-sm" rows="2" placeholder="e.g. 123 Rizal St, Brgy 1"><?= htmlspecialchars($customer->address) ?></textarea>
                        </div>

                        <!-- Province Dropdown -->
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Province / Region</label>
                            <select id="profile_province" name="state" class="form-control rounded-3 shadow-sm" required>
                                <option value="">— Select Province —</option>
                                <?php
                                // Render initial option from saved data
                                $saved_state = htmlspecialchars($customer->state ?? '');
                                ?>
                            </select>
                        </div>

                        <!-- City Dropdown -->
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">City / Municipality</label>
                            <select id="profile_city" name="city" class="form-control rounded-3 shadow-sm" required>
                                <option value="">— Select City —</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Zip Code</label>
                            <input type="text" name="zip_code" class="form-control rounded-3 shadow-sm" value="<?= htmlspecialchars($customer->zip_code) ?>" placeholder="3022">
                        </div>

                        <!-- Shipping Fee Reminder -->
                        <div class="col-12" id="shipping_fee_reminder" style="display:none;">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background: rgba(220,53,69,0.06); border: 1px solid rgba(220,53,69,0.2);">
                                <i class="fas fa-truck text-danger fs-5 flex-shrink-0"></i>
                                <div>
                                    <div class="small fw-bold text-uppercase text-danger mb-0" style="font-size: 0.65rem; letter-spacing: 1px;">J&T Express — Estimated COD Shipping Fee</div>
                                    <div class="fw-black" id="shipping_fee_value" style="font-size: 1rem;"></div>
                                    <div class="text-muted" style="font-size: 0.7rem;">This is a general estimate. Final rate may vary based on exact location and parcel weight.</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-2">
                    <button type="button" class="btn btn-light rounded-pill fw-bold px-4" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="modern-btn modern-btn-sm modern-btn-primary px-4 fw-bold">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/js/ph_provinces.js') ?>"></script>
<script>
// ─── Accordion Chevrons ───────────────────────────────────────────────────────
document.querySelectorAll('[data-toggle="collapse"]').forEach(btn => {
    btn.addEventListener('click', function() {
        const chevron = this.querySelector('.order-chevron');
        const target = document.querySelector(this.getAttribute('data-target'));
        if (chevron && target) {
            chevron.style.transform = target.classList.contains('show') ? 'rotate(0deg)' : 'rotate(180deg)';
        }
    });
});
document.querySelectorAll('.collapse.show').forEach(el => {
    const btn = document.querySelector(`[data-target="#${el.id}"]`);
    if (btn) {
        const chevron = btn.querySelector('.order-chevron');
        if (chevron) chevron.style.transform = 'rotate(180deg)';
    }
});

// ─── Province / City Dropdowns ────────────────────────────────────────────────
(function() {
    const savedProvince = <?= json_encode($customer->state ?? '') ?>;
    const savedCity     = <?= json_encode($customer->city ?? '') ?>;

    const provinceSelect = document.getElementById('profile_province');
    const citySelect     = document.getElementById('profile_city');
    const feeReminder    = document.getElementById('shipping_fee_reminder');
    const feeValue       = document.getElementById('shipping_fee_value');

    // 1. Populate provinces alphabetically
    const keys = Object.keys(PH_PROVINCES).sort((a, b) => PH_PROVINCES[a].label.localeCompare(PH_PROVINCES[b].label));
    keys.forEach(key => {
        const opt = document.createElement('option');
        opt.value = PH_PROVINCES[key].label;
        opt.textContent = PH_PROVINCES[key].label;
        // Pre-select saved province
        if (savedProvince && PH_PROVINCES[key].label.toLowerCase() === savedProvince.toLowerCase()) {
            opt.selected = true;
        }
        provinceSelect.appendChild(opt);
    });

    // 2. Populate cities based on selected province
    function populateCities(provinceName) {
        citySelect.innerHTML = '<option value="">— Select City —</option>';
        feeReminder.style.display = 'none';

        if (!provinceName) return;

        // Find the key matching the selected label
        const key = Object.keys(PH_PROVINCES).find(k =>
            PH_PROVINCES[k].label.toLowerCase() === provinceName.toLowerCase()
        );

        if (!key) return;

        const province = PH_PROVINCES[key];

        // Show shipping fee reminder
        feeValue.textContent = province.fee;
        feeReminder.style.display = 'block';

        // Populate cities
        province.cities.sort().forEach(city => {
            const opt = document.createElement('option');
            opt.value = city;
            opt.textContent = city;
            if (savedCity && city.toLowerCase() === savedCity.toLowerCase()) {
                opt.selected = true;
            }
            citySelect.appendChild(opt);
        });
    }

    // 3. On province change
    provinceSelect.addEventListener('change', function() {
        populateCities(this.value);
    });

    // 4. Pre-populate on modal open if saved province exists
    document.getElementById('editProfileModal').addEventListener('show.bs.modal', function() {
        populateCities(provinceSelect.value);
    });
    // Bootstrap 4 fallback
    document.getElementById('editProfileModal').addEventListener('shown.bs.modal', function() {
        if (provinceSelect.value) populateCities(provinceSelect.value);
    });
    // Also fire immediately in case modal is already open
    if (provinceSelect.value) populateCities(provinceSelect.value);
})();
</script>
