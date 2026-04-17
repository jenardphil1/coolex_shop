<style>
    .hover-red:hover { color: #dc3545 !important; text-decoration: underline !important; }
</style>
<div class="container py-5">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <div class="small fw-bold text-uppercase text-muted mb-1" style="font-size: 0.65rem; letter-spacing: 2px;">Review your items</div>
            <h1 class="fw-black m-0" style="font-size: clamp(1.5rem, 4vw, 2.2rem);">YOUR CART</h1>
        </div>
        <a href="<?= site_url('store') ?>" class="modern-btn fw-bold d-flex align-items-center gap-2">
            <i class="fas fa-arrow-left"></i>
            <span class="d-none d-sm-inline">Continue Shopping</span>
        </a>
    </div>

    <?php if ($this->cart->contents()): ?>
        <div class="row g-4">

            <!-- Left: Cart Items -->
            <div class="col-lg-8">
                <div class="glass-card border-0 overflow-hidden">
                    <div class="px-4 py-3 d-flex justify-content-between align-items-center border-bottom" style="background: rgba(0,0,0,0.02);">
                        <span class="fw-bold small text-uppercase" style="font-size: 0.7rem; letter-spacing: 1.5px; opacity: 0.5;">
                            <?= count($this->cart->contents()) ?> Item<?= count($this->cart->contents()) > 1 ? 's' : '' ?> in Cart
                        </span>
                        <a href="<?= site_url('Cart/empty') ?>"
                           class="btn btn-link text-danger small fw-bold p-0 text-decoration-none"
                           style="font-size: 0.75rem;"
                           onclick="return confirm('Are you sure you want to clear your entire cart?');">
                            <i class="fas fa-trash-alt me-1"></i> Clear All
                        </a>
                    </div>

                    <?= form_open('Cart/update'); ?>
                    <div class="d-flex flex-column">
                        <?php $i = 1; ?>
                        <?php foreach ($this->cart->contents() as $items): ?>
                            <div class="d-flex align-items-center gap-3 px-4 py-4 border-bottom" style="background: #fff; transition: background 0.2s;" onmouseover="this.style.background='#fafafa'" onmouseout="this.style.background='#fff'">

                                <!-- Card Thumbnail Placeholder -->
                                <div class="rounded-3 flex-shrink-0 d-flex align-items-center justify-content-center fw-black text-white"
                                     style="width: 50px; height: 50px; background: linear-gradient(135deg, #dc3545, #a71d2a); font-size: 0.7rem; letter-spacing: 1px; box-shadow: 0 4px 10px rgba(220,53,69,0.25);">
                                    <?php
                                    $cat = $items['options']['category'] ?? 'PKM';
                                    $catMap = ['pokemon'=>'PKM','magic'=>'MTG','lorcana'=>'LOR','onepiece'=>'ONE','custom'=>'CUS'];
                                    echo strtoupper($catMap[$cat] ?? substr($cat,0,3));
                                    ?>
                                </div>

                                <!-- Item Info -->
                                <div class="flex-grow-1 min-width-0">
                                    <?php
                                        $detail_url = '#';
                                        if ($cat === 'pokemon') $detail_url = site_url('Store/view_card/' . $items['id']);
                                        elseif ($cat === 'magic') $detail_url = site_url('Store/view_mtg_card/' . $items['id']);
                                        elseif ($cat === 'lorcana') $detail_url = site_url('Store/view_lorcana_card/' . $items['id']);
                                        elseif ($cat === 'onepiece') $detail_url = site_url('Store/view_onepiece_card/' . $items['id']);
                                        elseif ($cat === 'custom') $detail_url = site_url('Store/view_custom_product/' . $items['id']);
                                    ?>
                                    <div class="fw-bold text-truncate" style="font-size: 0.95rem; max-width: 280px;" title="<?= htmlspecialchars($items['name']) ?>">
                                        <a href="<?= $detail_url ?>" class="text-dark text-decoration-none hover-red" style="transition: color 0.15s ease;">
                                            <?= htmlspecialchars($items['name']) ?>
                                        </a>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.65rem; letter-spacing: 1px;">
                                        <?= strtoupper($cat) ?> · ₱<?= $this->cart->format_number($items['price']) ?> each
                                    </div>
                                </div>

                                <!-- Quantity Control -->
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <?= form_hidden('items['.$i.'][rowid]', $items['rowid']); ?>
                                    <div class="input-group" style="width: 110px;">
                                        <input type="number"
                                               name="items[<?= $i ?>][qty]"
                                               value="<?= $items['qty'] ?>"
                                               min="1"
                                               max="<?= isset($items['options']['max_stock']) ? $items['options']['max_stock'] : 99 ?>"
                                               class="js-qty-input form-control text-center fw-bold border-0 rounded-3 shadow-sm"
                                               style="background: #f8f9fa; font-size: 0.9rem;">
                                    </div>
                                </div>

                                <!-- Subtotal -->
                                <div class="text-end flex-shrink-0" style="min-width: 80px;">
                                    <div class="fw-black text-dark" style="font-size: 1.05rem;">
                                        <span id="subtotal-<?= $items['rowid'] ?>">₱<?= $this->cart->format_number($items['subtotal']); ?></span>
                                    </div>
                                </div>

                                <!-- Remove -->
                                <a href="<?= site_url('Cart/remove/' . $items['rowid']) ?>"
                                   class="btn btn-sm flex-shrink-0 rounded-3 border"
                                   style="width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; color: #dc3545; border-color: rgba(220,53,69,0.3) !important; background: rgba(220,53,69,0.05); transition: all 0.2s;"
                                   onmouseover="this.style.background='#dc3545';this.style.color='#fff'"
                                   onmouseout="this.style.background='rgba(220,53,69,0.05)';this.style.color='#dc3545'"
                                   title="Remove item">
                                    <i class="fas fa-times" style="font-size: 0.75rem;"></i>
                                </a>
                            </div>
                            <?php $i++; ?>
                        <?php endforeach; ?>
                    </div>
                    <?= form_close(); ?>
                </div>
            </div>

            <!-- Right: Order Summary -->
            <div class="col-lg-4">
                <div class="glass-card p-4 border-0 sticky-top" style="top: 90px;">
                    <h6 class="fw-black text-uppercase mb-4" style="font-size: 0.75rem; letter-spacing: 2px; opacity: 0.5;">Order Summary</h6>

                    <!-- Subtotal -->
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small">Subtotal (<?= count($this->cart->contents()) ?> items)</span>
                        <span class="fw-bold small" id="cart-subtotal">₱<?= $this->cart->format_number($this->cart->total()); ?></span>
                    </div>

                    <!-- COD Notice -->
                    <div class="d-flex align-items-start gap-2 p-3 rounded-3 mb-4" style="background: rgba(220,53,69,0.06); border: 1px dashed rgba(220,53,69,0.3);">
                        <i class="fas fa-truck text-danger mt-1 flex-shrink-0" style="font-size: 0.8rem;"></i>
                        <div>
                            <div class="fw-bold text-danger text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">Shipping — Cash on Delivery</div>
                            <div class="text-muted" style="font-size: 0.7rem; line-height: 1.4; margin-top: 2px;">Shipping fee is paid directly to the J&T / LBC courier upon delivery. Rate depends on your province.</div>
                        </div>
                    </div>

                    <hr class="opacity-10 mb-4">

                    <!-- Total -->
                    <div class="d-flex justify-content-between align-items-end mb-5">
                        <span class="fw-bold text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Cards Total</span>
                        <span class="fw-black text-danger" style="font-size: 1.6rem;" id="cart-grand-total">₱<?= $this->cart->format_number($this->cart->total()); ?></span>
                    </div>

                    <!-- Primary CTA -->
                    <a href="<?= site_url('Checkout') ?>" class="modern-btn modern-btn-primary w-100 fw-black py-3 text-center d-block mb-3" style="font-size: 1rem; letter-spacing: 1px;">
                        <i class="fas fa-lock me-2"></i> PROCEED TO CHECKOUT
                    </a>

                    <!-- Secondary CTA -->
                    <a href="<?= site_url('store') ?>" class="btn w-100 fw-bold rounded-3 border py-2 text-muted small" style="letter-spacing: 0.5px;">
                        <i class="fas fa-store me-2"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- Empty Cart State -->
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="glass-card text-center py-5 px-4 border-0">
                    <div class="mb-4" style="font-size: 4rem; opacity: 0.2;">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3 class="fw-black mb-2">Your Cart is Empty</h3>
                    <p class="text-muted mb-5">Browse our collection and add some cards to get started.</p>
                    <a href="<?= site_url('store') ?>" class="modern-btn modern-btn-primary px-5 py-3 fw-bold">
                        <i class="fas fa-store me-2"></i> EXPLORE THE STORE
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
/**
 * Real-time quantity updates via AJAX
 */
document.querySelectorAll('.js-qty-input').forEach(input => {
    input.addEventListener('change', function() {
        const rowid    = this.closest('.d-flex').querySelector('input[name*="rowid"]').value;
        const qty      = this.value;
        const el       = this;

        el.style.opacity = '0.4';

        $.post('<?= site_url("Cart/ajax_update") ?>', { rowid, qty }, function(response) {
            if (response.status === 'success') {
                const subtotalEl = document.getElementById('subtotal-' + rowid);
                if (subtotalEl) subtotalEl.innerText = response.item_subtotal;

                document.getElementById('cart-subtotal').innerText    = response.cart_subtotal;
                document.getElementById('cart-grand-total').innerText = response.cart_subtotal;

                const badge = document.querySelector('a[href*="Cart/view"] .badge');
                if (badge) {
                    badge.innerText = response.total_items;
                    if (response.total_items == 0) badge.remove();
                } else if (response.total_items > 0) {
                    location.reload();
                }
            } else {
                alert('Cart update failed. Please refresh the page.');
                location.reload();
            }
        }, 'json').always(() => { el.style.opacity = '1'; });
    });

    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') { e.preventDefault(); this.blur(); }
    });
});
</script>
