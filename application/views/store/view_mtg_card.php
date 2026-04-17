<style>
:root {
    --coolex-red: #dc3545;
    --coolex-dark: #1a1a2e;
}

/* ── Breadcrumb ── */
.breadcrumb-custom { display: flex; align-items: center; flex-wrap: wrap; gap: 2px; font-family: 'Outfit', sans-serif; }
.breadcrumb-custom a { color: #6c757d; text-decoration: none; font-weight: 600; transition: color 0.2s; font-size: 0.85rem; }
.breadcrumb-custom a:hover { color: var(--coolex-red); }
.breadcrumb-custom .active { color: var(--coolex-red); font-weight: 800; font-size: 0.85rem; }

/* ── Product Panel ── */
.product-container { font-family:'Outfit',sans-serif; background:#fff; border-radius:1.5rem; margin-bottom:5rem; border:1px solid rgba(0,0,0,0.05); box-shadow:0 20px 60px rgba(0,0,0,0.04); position:relative; }
@media (min-width: 768px) { .product-container { padding: 4rem; } }
@media (max-width: 767px) { .product-container { padding: 2rem 1.5rem; } }

/* ── Image Viewer ── */
.main-image-card { background:#f8f9fa; border-radius:2rem; padding:2.5rem; position:relative; overflow:hidden; height:520px; display:flex; align-items:center; justify-content:center; }
.zoom-hint { position:absolute; bottom:20px; right:20px; background:rgba(0,0,0,0.6); color:#fff; font-size:0.65rem; font-weight:800; padding:6px 12px; border-radius:50px; backdrop-filter:blur(5px); z-index:10; text-transform:uppercase; letter-spacing:1px; pointer-events:none; }

.thumb-item { width:70px; height:85px; border-radius:0.8rem; border:2px solid transparent; cursor:pointer; transition:all 0.2s; object-fit:cover; padding:3px; background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.05); }
.thumb-item:hover, .thumb-item.active { border-color:var(--coolex-red); transform:translateY(-3px); }
.thumb-scroll { display:flex; gap:12px; overflow-x:auto; padding:10px 0; scrollbar-width:none; }

/* ── Typography & Badges ── */
.badge-rarity { display:inline-block; background:rgba(220,53,69,0.1); color:var(--coolex-red); font-size:0.75rem; font-weight:900; padding:6px 16px; border-radius:50px; letter-spacing:1.5px; text-transform:uppercase; margin-bottom:1rem; }
.price-tag { font-size:clamp(2.5rem,5vw,3.5rem); font-weight:900; color:var(--coolex-dark); letter-spacing:-2px; line-height:1; }

/* ── Market Data Box ── */
.price-row { display:flex; flex-wrap:wrap; align-items:flex-end; gap:1.5rem 2.5rem; }
.price-row .store-price-block { flex-shrink:0; min-width:0; }
.price-row .market-price-block { flex-shrink:1; min-width:0; }
.market-price-box { background:#f0f7ff; border-radius:1.2rem; padding:clamp(0.6rem,1.5vw,1.2rem) clamp(0.8rem,1.8vw,1.8rem); border:1px solid #d0e3ff; display:inline-block; }
.market-label { font-size:clamp(0.5rem,1vw,0.65rem); font-weight:800; color:#0d6efd; text-transform:uppercase; letter-spacing:1.5px; margin-bottom:4px; white-space:nowrap; }
.market-value { font-size:clamp(0.9rem,2vw,1.4rem); font-weight:900; color:#084298; white-space:nowrap; }

.stock-status { display:inline-flex; align-items:center; gap:8px; padding:8px 18px; border-radius:50px; font-weight:800; font-size:0.75rem; text-transform:uppercase; letter-spacing:1.2px; }
.status-in { background:#e8f5e9; color:#1b5e20; }
.status-out { background:#ffebee; color:#b71c1c; }
.text-blink { animation:blinker 1.5s linear infinite; }
@keyframes blinker { 50% { opacity:0; } }

/* ── Quantity & Cart ── */
.qty-control { display:flex; align-items:center; background:#f8f9fa; border-radius:1rem; padding:6px; border:1px solid #dee2e6; height:60px; width:160px; flex-shrink:0; }
.qty-btn { width:45px; height:45px; border-radius:12px; border:none; background:#fff; color:var(--coolex-dark); font-weight:900; transition:all 0.2s; box-shadow:0 2px 5px rgba(0,0,0,0.05); display:flex; align-items:center; justify-content:center; }
.qty-btn:hover { background:var(--coolex-red); color:#fff; }
.qty-input { flex-grow:1; border:none; text-align:center; font-weight:900; font-size:1.3rem; outline:none; background:transparent; width:50px; }
.btn-add-cart { background:var(--coolex-red); color:#fff; border:none; border-radius:1rem; height:60px; padding:0 2rem; font-weight:900; font-size:1.1rem; transition:all 0.3s; flex-grow:1; display:flex; align-items:center; justify-content:center; gap:12px; }
.btn-add-cart:hover { background:#1a1a2e; transform:translateY(-3px); box-shadow:0 15px 30px rgba(26,26,46,0.25); color:#fff; }
.btn-add-cart:disabled { background:#e9ecef; color:#adb5bd; transform:none; box-shadow:none; cursor:not-allowed; }

/* ── Specs ── */
.spec-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:1rem; margin:2rem 0; }
@media (min-width:768px) { .spec-grid { grid-template-columns:repeat(2,1fr); } }
@media (min-width:992px) { .spec-grid { grid-template-columns:repeat(4,1fr); } }
.spec-item { background:#fdfdfd; padding:1.2rem; border-radius:1.2rem; border:1px solid rgba(0,0,0,0.05); transition:border-color 0.2s; text-align:center; }
.spec-item:hover { border-color:var(--coolex-red); }
.spec-label { font-size:0.6rem; font-weight:800; color:#adb5bd; text-transform:uppercase; letter-spacing:1.2px; margin-bottom:6px; }
.spec-value { font-size:1rem; font-weight:800; color:var(--coolex-dark); }
</style>

<div class="mt-4 mb-5" style="font-family:'Outfit',sans-serif;">
    <?php if (!empty($card_info)): ?>
        <!-- ── Breadcrumb (Globally Aligned) ── -->
        <div class="px-4 px-md-5 mb-4">
            <nav class="breadcrumb-custom">
                <a href="<?= site_url('store') ?>">Store</a>
                <span class="mx-2 text-muted fw-bold">/</span>
                <a href="<?= site_url('store/magic') ?>">Magic: The Gathering</a>
                <span class="mx-2 text-muted fw-bold">/</span>
                <a href="<?= site_url('store/magic/set/' . $card_info->setCode) ?>"><?= isset($card_info->set_name) ? htmlspecialchars($card_info->set_name) : 'Set' ?></a>
                <span class="mx-2 text-muted fw-bold">/</span>
                <span class="active"><?= htmlspecialchars($card_info->name) ?></span>
            </nav>
        </div>

        <!-- ── Product Panel ── -->
        <div class="product-container px-4 px-md-5">
            <div class="row g-5">
                <!-- Left Side: Visuals -->
                <div class="col-lg-5">
                    <?php 
                        $base_img_src = 'https://api.scryfall.com/cards/named?exact=' . urlencode($card_info->name) . '&set=' . strtolower($card_info->setCode) . '&format=image';
                        if (!empty($card_info->custom_image)) $base_img_src = base_url($card_info->custom_image);
                        $active_main_image = (!empty($custom_images)) ? base_url($custom_images[0]->image_path) : $base_img_src;
                    ?>
                    <div class="main-image-card" id="imageArea">
                        <div class="zoom-hint"><i class="fas fa-search-plus me-1"></i> Precise Optical Zoom</div>
                        <img id="mainImg" src="<?= $active_main_image ?>" class="img-fluid" style="max-height: 100%; object-fit: contain; transition: transform 0.1s ease-out; cursor: crosshair;" onerror="this.src='https://static.wikia.nocookie.net/mtg/images/f/f8/Magic_card_back.jpg'">
                    </div>

                    <div class="thumb-scroll mt-4">
                        <img src="<?= $base_img_src ?>" class="thumb-item active" onclick="changeImage(this, '<?= $base_img_src ?>')">
                        <?php if(!empty($custom_images)): foreach($custom_images as $img): ?>
                            <img src="<?= base_url($img->image_path) ?>" class="thumb-item" onclick="changeImage(this, '<?= base_url($img->image_path) ?>')">
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- Right Side: Logistics & Info -->
                <div class="col-lg-7">
                    <div class="mb-2"><span class="badge-rarity"><?= isset($card_info->rarity) ? htmlspecialchars($card_info->rarity) : 'Rare' ?></span></div>
                    <h1 class="fw-black text-uppercase mb-1" style="font-size:clamp(2rem,4vw,2.8rem); color:var(--coolex-dark); letter-spacing:-1.5px; line-height:1;"><?= strtoupper(htmlspecialchars($card_info->name)) ?></h1>
                    <div class="mb-4" style="font-size:1.1rem; font-weight:600; color:#adb5bd; letter-spacing:0.5px;"><?= isset($card_info->set_name) ? htmlspecialchars($card_info->set_name) : 'Magic Expansion' ?> · #<?= $card_info->setCode ?></div>

                    <div class="d-flex align-items-center gap-3 mb-5">
                        <span class="stock-status <?= (isset($card_info->stock) && $card_info->stock > 0) ? 'status-in' : 'status-out' ?>">
                            <i class="fas <?= (isset($card_info->stock) && $card_info->stock > 0) ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                            <?= (isset($card_info->stock) && $card_info->stock > 0) ? ($card_info->stock . ' IN STOCK') : 'Out of Stock' ?>
                            <?php if(isset($card_info->stock) && $card_info->stock > 0): ?><span class="ms-1 text-blink">●</span><?php endif; ?>
                        </span>
                    </div>

                    <div class="price-row mb-5">
                        <div class="store-price-block">
                            <div class="text-muted small fw-black text-uppercase mb-1" style="letter-spacing:2px;">Coolex Store Price</div>
                            <div class="price-tag"><?= format_php(isset($card_info->manual_price) && $card_info->manual_price > 0 ? $card_info->manual_price : 0, false) ?></div>
                        </div>
                        <div id="liveMarketPriceContainer" class="d-none market-price-block">
                            <div class="market-price-box">
                                <div class="market-label" id="livePriceSource">Live Market Price</div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="market-value" id="livePriceValue">...</span>
                                    <div class="spinner-border spinner-border-sm text-primary" role="status" id="livePriceSpinner"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-5">
                        <form action="<?= site_url('Cart/add/magic/' . $card_info->uuid) ?>" method="POST" class="d-flex flex-wrap gap-3 align-items-center">
                            <div class="qty-control">
                                <button type="button" class="qty-btn" onclick="stepQty(-1)">-</button>
                                <input type="number" name="qty" id="qtyInput" value="1" min="1" max="<?= isset($card_info->stock) ? $card_info->stock : 99 ?>" class="qty-input" readonly>
                                <button type="button" class="qty-btn" onclick="stepQty(1)">+</button>
                            </div>
                            <button type="submit" class="btn-add-cart flex-grow-1" <?= (!isset($card_info->stock) || $card_info->stock <= 0) ? 'disabled' : '' ?>>
                                <i class="fas fa-shopping-cart"></i> ADD TO SHOPPING BAG
                            </button>
                        </form>
                    </div>

                    <h5 class="fw-black mb-3 text-uppercase" style="font-size:0.75rem; letter-spacing:2.5px; color:#adb5bd;">Magic Analysis</h5>
                    <div class="spec-grid">
                        <div class="spec-item">
                            <div class="spec-label">Mana Cost</div>
                            <div class="spec-value"><?= isset($card_info->manaCost) ? htmlspecialchars($card_info->manaCost) : 'None' ?></div>
                        </div>
                        <div class="spec-item">
                            <div class="spec-label">Type</div>
                            <div class="spec-value" style="font-size:0.8rem; overflow-wrap:break-word;"><?= isset($card_info->type) ? htmlspecialchars($card_info->type) : 'N/A' ?></div>
                        </div>
                        <div class="spec-item">
                            <div class="spec-label">Power / Toughness</div>
                            <div class="spec-value"><?= isset($card_info->power) ? htmlspecialchars($card_info->power) . '/' . htmlspecialchars($card_info->toughness) : 'N/A' ?></div>
                        </div>
                        <div class="spec-item">
                            <div class="spec-label">Layout</div>
                            <div class="spec-value"><?= isset($card_info->layout) ? ucfirst(htmlspecialchars($card_info->layout)) : 'Normal' ?></div>
                        </div>
                    </div>

                    <div class="bg-light rounded-4 p-4 mt-auto border border-light">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="spec-label mb-1">Illustrator</div>
                                <div class="fw-bold"><?= isset($card_info->artist) ? htmlspecialchars($card_info->artist) : 'Original Artist' ?></div>
                            </div>
                            <i class="fas fa-quill text-muted fs-4"></i>
                        </div>
                        <hr class="my-3 opacity-10">
                        <div class="fst-italic text-muted small" style="white-space: pre-line; line-height: 1.6;">
                            <?= isset($card_info->text) ? htmlspecialchars($card_info->text) : 'No ability text available.' ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="glass-card text-center py-5">
            <h2 class="fw-bold text-danger">🚨 CARD NOT FOUND</h2>
            <p class="text-muted">The MTG card you are looking for does not exist in our database.</p>
            <a href="<?= site_url('store/magic') ?>" class="modern-btn modern-btn-primary px-5 mt-3">RETURN TO SHOP</a>
        </div>
    <?php endif; ?>
</div>

<style>
.transition-hover { transition: transform 0.2s; }
.bg-soft-danger { background-color: #f8d7da33; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cardName = "<?= isset($card_info->name) ? htmlspecialchars($card_info->name, ENT_QUOTES, 'UTF-8') : '' ?>";
    const setCode = "<?= isset($card_info->setCode) ? strtolower(htmlspecialchars($card_info->setCode, ENT_QUOTES, 'UTF-8')) : '' ?>";
    if (!cardName || !setCode) return;

    const container = document.getElementById('liveMarketPriceContainer');
    const sourceLabel = document.getElementById('livePriceSource');
    const priceValue = document.getElementById('livePriceValue');
    const spinner = document.getElementById('livePriceSpinner');

    const fetchPrice = (queryName) => {
        return fetch(`https://api.scryfall.com/cards/named?fuzzy=${encodeURIComponent(queryName)}&set=${setCode}`)
            .then(response => response.json())
            .then(data => {
                if (data && data.prices && (data.prices.usd || data.prices.usd_foil)) {
                    const lp = data.prices.usd || data.prices.usd_foil;
                    const conversionRate = 56.00;
                    const phpPrice = parseFloat(lp) * conversionRate;
                    const formattedPrice = phpPrice.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                    priceValue.innerText = `₱${formattedPrice}`;
                    sourceLabel.innerText = `Live Market Price`;
                    return true;
                }
                return false;
            });
    };

    container.classList.remove('d-none');

    fetchPrice(cardName).then(success => {
        if (!success && cardName.includes('//')) {
            const firstFace = cardName.split('//')[0].trim();
            fetchPrice(firstFace).then(stillNo => {
                if (!stillNo) {
                    priceValue.innerHTML = '<span class="text-muted fs-6" style="white-space:nowrap;">N/A (No Market Data)</span>';
                    sourceLabel.innerText = `Live Market Price`;
                }
            });
        } else if (!success) {
            priceValue.innerHTML = '<span class="text-muted fs-6" style="white-space:nowrap;">N/A (No Market Data)</span>';
            sourceLabel.innerText = `Live Price (Not Priced)`;
        }
    }).catch(err => {
        console.error("Error fetching Scryfall price:", err);
        priceValue.innerHTML = '<span class="text-muted fs-6">Error</span>';
    }).finally(() => {
        if (spinner) spinner.style.display = 'none';
    });
});
</script>

<script>
function changeImage(el, src) {
    document.getElementById('mainImg').src = src;
    document.querySelectorAll('.thumb-item').forEach(img => img.classList.remove('active'));
    el.classList.add('active');
}

function stepQty(amount) {
    const input = document.getElementById('qtyInput');
    const newVal = parseInt(input.value) + amount;
    if (newVal >= parseInt(input.min) && newVal <= parseInt(input.max)) {
        input.value = newVal;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const area = document.getElementById('imageArea');
    const img = document.getElementById('mainImg');
    
    if (area && img) {
        area.addEventListener('mousemove', function(e) {
            const rect = area.getBoundingClientRect();
            const xPercent = ((e.clientX - rect.left) / rect.width) * 100;
            const yPercent = ((e.clientY - rect.top) / rect.height) * 100;
            
            img.style.transformOrigin = `${xPercent}% ${yPercent}%`;
            img.style.transform = 'scale(2.2)';
        });

        area.addEventListener('mouseleave', function() {
            img.style.transform = 'scale(1)';
            img.style.transformOrigin = 'center center';
        });
    }
});
</script>
