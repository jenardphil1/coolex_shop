<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800;900&display=swap" rel="stylesheet">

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
.zoom-hint { position:absolute; bottom:20px; right:20px; background:rgba(0,0,0,0.6); color:#fff; padding:6px 14px; border-radius:50px; font-size:0.75rem; font-weight:700; pointer-events:none; backdrop-filter:blur(8px); z-index:10; }
.thumb-scroll { display:flex; gap:12px; overflow-x:auto; padding:10px 5px; scrollbar-width:none; }
.thumb-scroll::-webkit-scrollbar { display:none; }
.thumb-item { width:75px; height:100px; flex-shrink:0; border-radius:10px; cursor:pointer; border:2px solid transparent; transition:all 0.2s; object-fit:contain; background:#f8f9fa; padding:5px; }
.thumb-item.active, .thumb-item:hover { border-color:var(--coolex-red); box-shadow:0 5px 15px rgba(220,53,69,0.2); transform:translateY(-3px); }

/* ── Info Panel ── */
.badge-rarity { background:rgba(220,53,69,0.1); color:#dc3545; padding:6px 14px; border-radius:50px; font-weight:800; font-size:0.65rem; letter-spacing:1.2px; text-transform:uppercase; }
.price-tag { font-size:3.2rem; font-weight:900; color:var(--coolex-dark); letter-spacing:-1.5px; line-height:1; }
.market-price-box { background:rgba(13,110,253,0.04); border:1.5px solid rgba(13,110,253,0.1); border-radius:1.2rem; padding:1rem 1.4rem; min-width:200px; }
.market-label { font-size:0.65rem; font-weight:800; color:#0d6efd; text-transform:uppercase; letter-spacing:1.5px; margin-bottom:4px; }
.market-value { font-size:1.4rem; font-weight:900; color:#084298; }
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
@media (min-width:768px) { .spec-grid { grid-template-columns:repeat(4,1fr); } }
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
                <a href="<?= site_url('store/pokemon') ?>">Pokémon TCG</a>
                <span class="mx-2 text-muted fw-bold">/</span>
                <a href="<?= site_url('store/pokemon/set/' . $card_info->set_id) ?>"><?= isset($card_info->set_name) ? htmlspecialchars($card_info->set_name) : 'Set' ?></a>
                <span class="mx-2 text-muted fw-bold">/</span>
                <span class="active"><?= htmlspecialchars($card_info->name_en) ?></span>
            </nav>
        </div>

        <!-- ── Product Panel ── -->
        <div class="product-container px-4 px-md-5">

            <div class="row g-5">
                <!-- Left Side: Visuals -->
                <div class="col-lg-5">
                <div class="main-image-card" id="imageArea">
                    <div class="zoom-hint"><i class="fas fa-search-plus me-1"></i> Precise Optical Zoom</div>
                    <?php 
                        $base_img = 'https://images.pokemontcg.io/' . str_replace('-', '/', $card_info->id) . '_hires.png';
                        if (!empty($card_info->custom_image)) $base_img = base_url($card_info->custom_image);
                        elseif (isset($card_info->image) && $card_info->image != '') {
                            if (strpos($card_info->image, 'tcgdex.net') !== false) $base_img = $card_info->image . '/high.webp';
                            elseif (strpos($card_info->image, 'http') === 0) $base_img = $card_info->image;
                            else $base_img = base_url('assets/images/' . $card_info->image);
                        }
                        $first_img = !empty($custom_images) ? base_url($custom_images[0]->image_path) : $base_img;
                    ?>
                    <img id="mainImg" src="<?= $first_img ?>" class="img-fluid" style="max-height: 100%; object-fit: contain; transition: transform 0.1s ease-out; cursor: crosshair;" onerror="this.src='https://tcg.pokemon.com/assets/img/global/tcg-card-back-2x.jpg'">
                </div>

                <?php if (!empty($custom_images) || !empty($card_info->image_url) || !empty($base_img)): ?>
                <div class="thumb-scroll mt-4">
                    <img src="<?= $base_img ?>" class="thumb-item active" onclick="changeImage(this, '<?= $base_img ?>')">
                    <?php foreach($custom_images as $img): ?>
                        <img src="<?= base_url($img->image_path) ?>" class="thumb-item" onclick="changeImage(this, '<?= base_url($img->image_path) ?>')">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                </div>

                <!-- Right Side: Logistics & Info -->
                <div class="col-lg-7">
                    <div class="mb-2"><span class="badge-rarity"><?= isset($card_info->rarity) ? htmlspecialchars($card_info->rarity) : 'Uncommon' ?></span></div>
                    <h1 class="fw-black text-uppercase mb-1" style="font-size:clamp(2rem,4vw,2.8rem); color:var(--coolex-dark); letter-spacing:-1.5px; line-height:1;"><?= strtoupper(htmlspecialchars($card_info->name_en)) ?></h1>
                    <div class="mb-4" style="font-size:1.1rem; font-weight:600; color:#adb5bd; letter-spacing:0.5px;"><?= isset($card_info->set_name) ? htmlspecialchars($card_info->set_name) : 'Pokémon Expansion' ?> · #<?= $card_info->id ?></div>

                    <div class="d-flex align-items-center gap-3 mb-5">
                        <span class="stock-status <?= (isset($card_info->stock) && $card_info->stock > 0) ? 'status-in' : 'status-out' ?>">
                            <i class="fas <?= (isset($card_info->stock) && $card_info->stock > 0) ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                            <?= (isset($card_info->stock) && $card_info->stock > 0) ? ($card_info->stock . ' Unit' . ($card_info->stock != 1 ? 's' : '') . ' Remaining') : 'Out of Stock' ?>
                            <?php if(isset($card_info->stock) && $card_info->stock > 0): ?><span class="ms-1 text-blink">●</span><?php endif; ?>
                        </span>
                    </div>

                    <div class="d-flex flex-wrap align-items-center mb-5" style="gap: 80px;">
                        <div>
                            <div class="text-muted small fw-black text-uppercase mb-1" style="letter-spacing:2px;">Coolex Store Price</div>
                            <div class="price-tag"><?= format_php(isset($card_info->manual_price) && $card_info->manual_price > 0 ? $card_info->manual_price : 0, false) ?></div>
                        </div>
                        <div id="liveMarketPriceContainer" class="d-none">
                            <div class="market-price-box">
                                <div class="market-label" id="livePriceSource">Live Market Data</div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="market-value" id="livePriceValue">...</span>
                                    <div class="spinner-border spinner-border-sm text-primary" role="status" id="livePriceSpinner"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-5">
                        <form action="<?= site_url('Cart/add/pokemon/' . $card_info->id) ?>" method="POST" class="d-flex gap-3 align-items-center">
                            <div class="qty-control">
                                <button type="button" class="qty-btn" onclick="stepQty(-1)">-</button>
                                <input type="number" name="qty" id="qtyInput" value="1" min="1" max="<?= isset($card_info->stock) ? $card_info->stock : 99 ?>" class="qty-input" readonly>
                                <button type="button" class="qty-btn" onclick="stepQty(1)">+</button>
                            </div>
                            <button type="submit" class="btn-add-cart flex-grow-1" <?= (!isset($card_info->stock) || $card_info->stock <= 0) ? 'disabled' : '' ?>>
                                <i class="fas fa-shopping-cart"></i> ADD TO SHOPPING BAG
                            </button>
                        </form>
                        <?php if(!isset($card_info->stock) || $card_info->stock <= 0): ?>
                            <div class="text-danger small fw-bold mt-2"><i class="fas fa-info-circle me-1"></i> We are currently out of stock for this specific card.</div>
                        <?php endif; ?>
                    </div>

                    <!-- POKEMON CARD SPECIFICATIONS -->
                    <h5 class="fw-black mb-3 text-uppercase" style="font-size:0.75rem; letter-spacing:2.5px; color:#adb5bd;">Card Analysis</h5>
                    <div class="spec-grid">
                        <div class="spec-item">
                            <div class="spec-label">Hit Points</div>
                            <div class="spec-value"><?= isset($card_info->hp) && $card_info->hp != '' ? $card_info->hp . ' HP' : 'N/A' ?></div>
                        </div>
                        <div class="spec-item">
                            <div class="spec-label">Stage</div>
                            <div class="spec-value"><?= isset($card_info->stage) && $card_info->stage != '' ? $card_info->stage : 'Basic' ?></div>
                        </div>
                        <div class="spec-item">
                            <div class="spec-label">Card Type</div>
                            <div class="spec-value"><?= isset($card_info->category) && $card_info->category != '' ? $card_info->category : 'Pokemon' ?></div>
                        </div>
                        <div class="spec-item">
                            <div class="spec-label">Set ID</div>
                            <div class="spec-value font-monospace" style="font-size:0.8rem;"><?= htmlspecialchars($card_info->set_id) ?></div>
                        </div>
                    </div>

                    <!-- ARTIST & ILLUSTRATOR -->
                    <div class="bg-light rounded-4 p-4 d-flex align-items-center justify-content-between border border-light">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:45px; height:45px; border-radius:12px; background:#fff; display:flex; align-items:center; justify-content:center; font-size:1.2rem; border:1px solid #eee;">🖌️</div>
                            <div>
                                <div class="spec-label mb-0">Illustrator</div>
                                <div class="fw-bold text-dark"><?= isset($card_info->illustrator) && $card_info->illustrator != '' ? $card_info->illustrator : 'Unknown Artist' ?></div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="spec-label mb-0">Format</div>
                            <div class="fw-bold text-dark">Standard</div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <div style="font-size:5rem; opacity:0.1;" class="mb-4">⚡</div>
            <h2 class="fw-black text-dark">Card Synchronization Error</h2>
            <p class="text-muted">We couldn't locate this card in our live database. It may have been rotated or phased out.</p>
            <a href="<?= site_url('store/pokemon') ?>" class="modern-btn modern-btn-primary px-5 mt-3">Back to PokéDex</a>
        </div>
    <?php endif; ?>
</div>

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
    // Zoom Logic
    const area = document.getElementById('imageArea');
    const img = document.getElementById('mainImg');
    if (area && img) {
        area.addEventListener('mousemove', (e) => {
            const { left, top, width, height } = area.getBoundingClientRect();
            const x = ((e.clientX - left) / width) * 100;
            const y = ((e.clientY - top) / height) * 100;
            img.style.transformOrigin = `${x}% ${y}%`;
            img.style.transform = 'scale(2.5)';
        });
        area.addEventListener('mouseleave', () => {
            img.style.transform = 'scale(1)';
            img.style.transformOrigin = 'center center';
        });
    }

    // Live Market Price Loader
    const cardId = "<?= isset($card_info->id) ? htmlspecialchars($card_info->id, ENT_QUOTES, 'UTF-8') : '' ?>";
    if (!cardId) return;

    const container = document.getElementById('liveMarketPriceContainer');
    const sourceLabel = document.getElementById('livePriceSource');
    const priceValue = document.getElementById('livePriceValue');
    const spinner = document.getElementById('livePriceSpinner');

    container.classList.remove('d-none');

    fetch(`https://api.tcgdex.net/v2/en/cards/${cardId}`)
        .then(response => response.json())
        .then(data => {
            if (data && data.pricing) {
                let livePrice = null;
                let source = 'Market Avg';

                if (data.pricing.tcgplayer) {
                    const tcg = data.pricing.tcgplayer;
                    const possibleVariants = ['normal', 'holofoil', 'reverse-holofoil', '1stEditionHolofoil'];
                    for (const v of possibleVariants) {
                        if (tcg[v] && tcg[v].marketPrice) {
                            livePrice = tcg[v].marketPrice;
                            source = 'TCGPlayer Market';
                            break;
                        }
                    }
                }
                
                if (livePrice === null && data.pricing.cardmarket) {
                    const cm = data.pricing.cardmarket;
                    livePrice = cm.trend || cm.avg || null;
                    if (livePrice) source = 'Cardmarket Trend';
                }

                if (livePrice !== null) {
                    const phpPrice = livePrice * 56.00;
                    priceValue.innerText = `₱${phpPrice.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
                    sourceLabel.innerText = source;
                } else {
                    priceValue.innerHTML = '<span style="font-size:1rem; color:#adb5bd;">NO MARKET DATA</span>';
                }
            } else {
                priceValue.innerHTML = '<span style="font-size:1rem; color:#adb5bd;">UNTRACKED</span>';
            }
        })
        .catch(err => {
            priceValue.innerHTML = '<span style="font-size:0.8rem; color:#dc3545;">API LIMIT REACHED</span>';
        })
        .finally(() => {
            if (spinner) spinner.style.display = 'none';
        });
});
</script>