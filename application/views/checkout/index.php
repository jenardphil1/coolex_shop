<!-- Checkout Page -->
<style> .hover-underline:hover { text-decoration: underline !important; color: #dc3545 !important; } </style>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">

            <!-- Page Header -->
            <div class="mb-5">
                <a href="<?= site_url('Cart/view') ?>" class="text-muted small text-decoration-none">
                    <i class="fas fa-arrow-left me-1"></i> Back to Cart
                </a>
                <h1 class="fw-black mt-2" style="font-size: clamp(1.5rem, 4vw, 2.2rem);">Checkout</h1>
            </div>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4 fw-bold">
                    <i class="fas fa-exclamation-triangle me-2"></i><?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>

            <?= form_open('Checkout/place_order', ['class' => 'needs-validation', 'id' => 'checkout-form']); ?>
            <div class="row g-4">

                <!-- Left: Shipping Info -->
                <div class="col-lg-7">
                    <div class="glass-card p-4 p-md-5">
                        <h5 class="fw-black mb-1">Delivery Information</h5>
                        <p class="text-muted small mb-4">Where should we send your order?</p>

                        <?php
                            $has_saved = !empty($trainer->address) && !empty($trainer->state);
                            $saved_street   = $trainer->address  ?? '';
                            $saved_city     = $trainer->city     ?? '';
                            $saved_province = $trainer->state    ?? '';
                            $saved_zip      = $trainer->zip_code ?? '';
                            $saved_phone    = $trainer->phone    ?? '';
                        ?>

                        <!-- ── Address Source Toggle ── -->
                        <?php if ($has_saved): ?>
                        <div class="d-flex gap-2 mb-4">
                            <button type="button" id="btn-use-saved" class="btn btn-sm fw-bold rounded-3 px-3 py-2 active"
                                    style="background: rgba(220,53,69,0.1); border: 1.5px solid #dc3545; color: #dc3545; font-size: 0.75rem; letter-spacing: 0.5px; transition: all 0.2s;">
                                <i class="fas fa-map-marker-alt me-1"></i> Use Saved Address
                            </button>
                            <button type="button" id="btn-custom" class="btn btn-sm fw-bold rounded-3 px-3 py-2"
                                    style="background: transparent; border: 1.5px solid #dee2e6; color: #6c757d; font-size: 0.75rem; letter-spacing: 0.5px; transition: all 0.2s;">
                                <i class="fas fa-pen me-1"></i> Enter Different Address
                            </button>
                        </div>
                        <?php endif; ?>

                        <!-- ── Saved Address Panel ── -->
                        <?php if ($has_saved): ?>
                        <div id="panel-saved">
                            <input type="hidden" name="use_saved_address" id="use_saved_flag" value="1">
                            <input type="hidden" name="co_province" value="<?= htmlspecialchars($saved_province) ?>">
                            <input type="hidden" name="co_city"     value="<?= htmlspecialchars($saved_city) ?>">

                            <div class="p-4 rounded-3 mb-4" style="background: rgba(220,53,69,0.04); border: 1.5px solid rgba(220,53,69,0.15);">
                                <div class="d-flex gap-3 align-items-start">
                                    <i class="fas fa-map-marker-alt text-danger mt-1"></i>
                                    <div>
                                        <div class="fw-black mb-1"><?= htmlspecialchars($saved_street) ?></div>
                                        <div class="text-muted small"><?= htmlspecialchars($saved_city) ?>, <?= htmlspecialchars($saved_province) ?> <?= htmlspecialchars($saved_zip) ?></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden fields carry the full saved address string -->
                            <input type="hidden" name="shipping_address" id="saved_address_field"
                                   value="<?= htmlspecialchars($saved_street . ', ' . $saved_city . ', ' . $saved_province . ($saved_zip ? ' '.$saved_zip : '')) ?>">

                            <div>
                                <label class="form-label fw-bold small text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">Contact Phone Number</label>
                                <input type="tel" name="phone_number" class="form-control rounded-3 shadow-sm" required
                                    placeholder="0917 XXX XXXX" value="<?= htmlspecialchars($saved_phone) ?>">
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- ── Custom Address Panel ── -->
                        <div id="panel-custom" <?= $has_saved ? 'style="display:none;"' : '' ?>>
                            <input type="hidden" name="co_province" id="co_province_hidden">
                            <input type="hidden" name="co_city"     id="co_city_hidden">

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">Street / Barangay / House No.</label>
                                <input type="text" name="co_street" id="co_street" class="form-control rounded-3 shadow-sm"
                                       placeholder="e.g. 123 Rizal St, Brgy. San Jose"
                                       <?= $has_saved ? '' : 'required' ?>>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">Province</label>
                                    <select id="co_province" class="form-control rounded-3 shadow-sm" <?= $has_saved ? '' : 'required' ?>>
                                        <option value="">— Province —</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">City / Municipality</label>
                                    <select id="co_city" class="form-control rounded-3 shadow-sm" <?= $has_saved ? '' : 'required' ?>>
                                        <option value="">— City —</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">Zip Code <span class="text-muted fw-normal text-lowercase">(optional)</span></label>
                                <input type="text" name="co_zip" class="form-control rounded-3 shadow-sm" placeholder="e.g. 3022">
                            </div>

                            <!-- Hidden combined shipping_address built by JS -->
                            <input type="hidden" name="shipping_address" id="custom_address_field">

                            <?php if (!$has_saved): ?>
                            <div>
                                <label class="form-label fw-bold small text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">Contact Phone Number</label>
                                <input type="tel" name="phone_number" class="form-control rounded-3 shadow-sm" required
                                    placeholder="0917 XXX XXXX" value="<?= htmlspecialchars($saved_phone) ?>">
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Phone number shown only in custom panel when saved address exists -->
                        <?php if ($has_saved): ?>
                        <div id="custom-phone-row" style="display:none; margin-top: 1rem;">
                            <label class="form-label fw-bold small text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">Contact Phone Number</label>
                            <input type="tel" name="phone_number_alt" class="form-control rounded-3 shadow-sm"
                                placeholder="0917 XXX XXXX" value="<?= htmlspecialchars($saved_phone) ?>">
                        </div>
                        <?php endif; ?>

                        <!-- Save address tip (only shown for users with no saved address) -->
                        <?php if (!$has_saved): ?>
                        <div class="mt-3 p-3 rounded-3 d-flex align-items-center gap-2" style="background: rgba(23,162,184,0.06); border: 1px dashed rgba(23,162,184,0.3);">
                            <i class="fas fa-info-circle text-info" style="font-size: 0.8rem;"></i>
                            <span class="text-muted" style="font-size: 0.72rem;">This address will be saved to your profile for faster checkout next time.</span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Right: Order Summary -->
                <div class="col-lg-5">
                    <div class="glass-card p-4 sticky-top" style="top: 90px;">
                        <h5 class="fw-bold mb-4">Order Summary</h5>

                        <div class="d-flex flex-column gap-3 mb-4">
                            <?php foreach ($this->cart->contents() as $item): ?>
                                <?php
                                    $cat = $item['options']['category'] ?? 'pokemon';
                                    $detail_url = '#';
                                    if ($cat === 'pokemon') $detail_url = site_url('Store/view_card/' . $item['id']);
                                    elseif ($cat === 'magic') $detail_url = site_url('Store/view_mtg_card/' . $item['id']);
                                    elseif ($cat === 'lorcana') $detail_url = site_url('Store/view_lorcana_card/' . $item['id']);
                                    elseif ($cat === 'onepiece') $detail_url = site_url('Store/view_onepiece_card/' . $item['id']);
                                    elseif ($cat === 'custom') $detail_url = site_url('Store/view_custom_product/' . $item['id']);
                                ?>
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div class="flex-grow-1">
                                        <div class="fw-bold small">
                                            <a href="<?= $detail_url ?>" class="text-dark text-decoration-none hover-underline">
                                                <?= htmlspecialchars($item['name']) ?>
                                            </a>
                                        </div>
                                        <div class="text-muted" style="font-size: 0.65rem;">Qty: <?= $item['qty'] ?></div>
                                    </div>
                                    <div class="fw-bold text-dark small flex-shrink-0">₱<?= $this->cart->format_number($item['subtotal']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <hr class="opacity-10">

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small">Subtotal</span>
                            <span class="fw-bold small">₱<?= $this->cart->format_number($this->cart->total()) ?></span>
                        </div>

                        <!-- Dynamic COD Shipping Estimate -->
                        <div id="shipping-box" class="mb-3 p-3 rounded-3" style="background: rgba(220,53,69,0.06); border: 1px dashed rgba(220,53,69,0.3);">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="fas fa-truck text-danger flex-shrink-0" style="font-size: 0.8rem;"></i>
                                <div class="small fw-bold text-danger text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">Shipping — Cash on Delivery</div>
                            </div>
                            <div id="shipping-estimate-text" class="text-muted" style="font-size: 0.72rem; padding-left: 1.2rem;">
                                Paid to courier upon delivery. Select your province to see the estimated rate.
                            </div>
                        </div>

                        <div class="rounded-3 p-3 d-flex justify-content-between align-items-center mb-4" style="background: linear-gradient(135deg, #1a1a1a 0%, #333 100%);">
                            <span class="text-white fw-bold small">Total (Cards Only)</span>
                            <span class="text-danger fw-black fs-4">₱<?= $this->cart->format_number($this->cart->total()) ?></span>
                        </div>

                        <button class="modern-btn modern-btn-primary w-100 fw-bold py-3 fs-6" type="submit" id="place-btn">
                            <i class="fas fa-lock me-2"></i>Place Secure Order
                        </button>
                        <a href="<?= site_url('Cart/view') ?>" class="d-block text-center mt-3 text-muted small text-decoration-none">
                            Cancel and return to cart
                        </a>
                    </div>
                </div>

            </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/js/ph_provinces.js') ?>"></script>
<script>
(function() {

    // ── Saved Province for estimate on page load ──────────────────────────
    const savedProvince = <?= json_encode($saved_province ?? '') ?>;
    const hasSaved      = <?= json_encode($has_saved) ?>;

    // ── DOM Refs ──────────────────────────────────────────────────────────
    const btnSaved       = document.getElementById('btn-use-saved');
    const btnCustom      = document.getElementById('btn-custom');
    const panelSaved     = document.getElementById('panel-saved');
    const panelCustom    = document.getElementById('panel-custom');
    const coProvSel      = document.getElementById('co_province');
    const coCitySel      = document.getElementById('co_city');
    const coProvHidden   = document.getElementById('co_province_hidden');
    const coCityHidden   = document.getElementById('co_city_hidden');
    const coStreet       = document.getElementById('co_street');
    const shippingEstTxt = document.getElementById('shipping-estimate-text');
    const customAddrFld  = document.getElementById('custom_address_field');
    const customPhoneRow = document.getElementById('custom-phone-row');

    // ── Populate Province Dropdown ────────────────────────────────────────
    if (coProvSel && typeof PH_PROVINCES !== 'undefined') {
        Object.keys(PH_PROVINCES)
            .sort((a,b) => PH_PROVINCES[a].label.localeCompare(PH_PROVINCES[b].label))
            .forEach(key => {
                const o = document.createElement('option');
                o.value = PH_PROVINCES[key].label;
                o.textContent = PH_PROVINCES[key].label;
                coProvSel.appendChild(o);
            });
    }

    // ── Populate Cities on Province Change ───────────────────────────────
    function populateCities(sel, citySelect, provinceName, savedCity) {
        citySelect.innerHTML = '<option value="">— City —</option>';
        if (!provinceName) return;
        const key = Object.keys(PH_PROVINCES).find(k =>
            PH_PROVINCES[k].label.toLowerCase() === provinceName.toLowerCase()
        );
        if (!key) return;
        PH_PROVINCES[key].cities.sort().forEach(city => {
            const o = document.createElement('option');
            o.value = city; o.textContent = city;
            if (savedCity && city.toLowerCase() === savedCity.toLowerCase()) o.selected = true;
            citySelect.appendChild(o);
        });
    }

    // ── Update Shipping Estimate ─────────────────────────────────────────
    function updateShippingEstimate(provinceName) {
        if (!provinceName || typeof PH_PROVINCES === 'undefined') {
            shippingEstTxt.innerHTML = 'Paid to courier upon delivery. Select your province to see the estimated rate.';
            return;
        }
        const key = Object.keys(PH_PROVINCES).find(k =>
            PH_PROVINCES[k].label.toLowerCase() === provinceName.toLowerCase()
        );
        if (!key) return;
        const fee = PH_PROVINCES[key].fee;
        shippingEstTxt.innerHTML =
            `Est. rate for <strong>${PH_PROVINCES[key].label}</strong>: <strong class="text-danger">${fee}</strong><br>
            <span style="font-size:0.67rem;opacity:0.7;">Paid directly to J&amp;T / LBC courier upon delivery. Final rate may vary.</span>`;
    }

    if (coProvSel) {
        coProvSel.addEventListener('change', function() {
            const prov = this.value;
            populateCities(this, coCitySel, prov, '');
            if (coProvHidden) coProvHidden.value = prov;
            updateShippingEstimate(prov);
        });
    }
    if (coCitySel) {
        coCitySel.addEventListener('change', function() {
            if (coCityHidden) coCityHidden.value = this.value;
            buildCustomAddress();
        });
    }

    // ── Build combined address string into hidden field ──────────────────
    function buildCustomAddress() {
        if (!customAddrFld) return;
        const street   = coStreet   ? coStreet.value.trim()   : '';
        const province = coProvSel  ? coProvSel.value.trim()  : '';
        const city     = coCitySel  ? coCitySel.value.trim()  : '';
        const zip      = document.querySelector('[name="co_zip"]');
        const zipVal   = zip ? zip.value.trim() : '';
        let parts = [street, city, province].filter(Boolean);
        if (zipVal) parts.push(zipVal);
        customAddrFld.value = parts.join(', ');
    }

    if (coStreet) coStreet.addEventListener('input', buildCustomAddress);

    // ── Toggle Panels (Saved ↔ Custom) ───────────────────────────────────
    function activateSaved() {
        if (!btnSaved || !btnCustom) return;
        panelSaved.style.display = '';
        panelCustom.style.display = 'none';
        if (customPhoneRow) customPhoneRow.style.display = 'none';
        document.getElementById('use_saved_flag').value = '1';
        // Remove required from custom fields
        [coStreet, coProvSel, coCitySel].forEach(el => { if(el) el.removeAttribute('required'); });
        btnSaved.style.cssText  = 'background:rgba(220,53,69,0.1);border:1.5px solid #dc3545;color:#dc3545;font-size:0.75rem;letter-spacing:0.5px;transition:all 0.2s;';
        btnCustom.style.cssText = 'background:transparent;border:1.5px solid #dee2e6;color:#6c757d;font-size:0.75rem;letter-spacing:0.5px;transition:all 0.2s;';
        updateShippingEstimate(savedProvince);
    }

    function activateCustom() {
        if (!btnSaved || !btnCustom) return;
        panelSaved.style.display = 'none';
        panelCustom.style.display = '';
        if (customPhoneRow) customPhoneRow.style.display = '';
        document.getElementById('use_saved_flag').value = '0';
        // Restore required
        [coStreet, coProvSel, coCitySel].forEach(el => { if(el) el.setAttribute('required','required'); });
        btnCustom.style.cssText = 'background:rgba(220,53,69,0.1);border:1.5px solid #dc3545;color:#dc3545;font-size:0.75rem;letter-spacing:0.5px;transition:all 0.2s;';
        btnSaved.style.cssText  = 'background:transparent;border:1.5px solid #dee2e6;color:#6c757d;font-size:0.75rem;letter-spacing:0.5px;transition:all 0.2s;';
        updateShippingEstimate(coProvSel ? coProvSel.value : '');
    }

    if (btnSaved) btnSaved.addEventListener('click', activateSaved);
    if (btnCustom) btnCustom.addEventListener('click', activateCustom);

    // ── On Submit: build shipping_address if custom panel is active ──────
    document.getElementById('checkout-form').addEventListener('submit', function(e) {
        const useSaved = document.getElementById('use_saved_flag');
        if (!useSaved || useSaved.value === '0') {
            buildCustomAddress();
            if (!customAddrFld.value.trim()) {
                e.preventDefault();
                alert('Please fill in all address fields.');
            }
        }
    });

    // ── Init: show shipping estimate for saved province on load ──────────
    if (savedProvince) {
        updateShippingEstimate(savedProvince);
    }

})();
</script>

