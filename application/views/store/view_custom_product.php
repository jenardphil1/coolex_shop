<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800;900&display=swap" rel="stylesheet">

<style>
:root {
    --coolex-red: #dc3545;
    --coolex-dark: #1a1a2e;
    --coolex-glass: rgba(255, 255, 255, 0.9);
}

.product-container { font-family: 'Outfit', sans-serif; background: #f8f9fa; border-radius: 2rem; padding: 3rem; margin-bottom: 5rem; }
.breadcrumb-custom a { color: #6c757d; text-decoration: none; font-weight: 600; transition: color 0.2s; }
.breadcrumb-custom a:hover { color: var(--coolex-red); }
.breadcrumb-custom .active { color: var(--coolex-red); font-weight: 800; }

.main-image-card { background: #fff; border-radius: 2rem; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.05); position: relative; overflow: hidden; height: 500px; display: flex; align-items: center; justify-content: center; }
.zoom-hint { position: absolute; bottom: 20px; right: 20px; background: rgba(0,0,0,0.5); color: #fff; padding: 5px 12px; border-radius: 50px; font-size: 0.7rem; font-weight: 700; pointer-events: none; backdrop-filter: blur(4px); }
.thumb-scroll { display: flex; gap: 12px; overflow-x: auto; padding: 10px 5px; scrollbar-width: none; }
.thumb-scroll::-webkit-scrollbar { display: none; }
.thumb-item { width: 70px; height: 70px; flex-shrink: 0; border-radius: 12px; cursor: pointer; border: 2px solid transparent; transition: all 0.2s; object-fit: cover; }
.thumb-item.active { border-color: var(--coolex-red); box-shadow: 0 4px 10px rgba(220,53,69,0.2); }

.price-tag { font-size: 3rem; font-weight: 900; color: var(--coolex-dark); letter-spacing: -1px; }
.stock-status { display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 50px; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
.status-in { background: #e8f5e9; color: #2e7d32; }
.status-out { background: #ffebee; color: #c62828; }

.spec-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 1.5rem; margin: 2rem 0; }
.spec-item { background: #fff; padding: 1.2rem; border-radius: 1.2rem; border: 1px solid rgba(0,0,0,0.04); transition: transform 0.2s; }
.spec-item:hover { transform: translateY(-3px); border-color: rgba(220,53,69,0.1); }
.spec-label { font-size: 0.65rem; font-weight: 800; color: #adb5bd; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
.spec-value { font-size: 0.95rem; font-weight: 700; color: var(--coolex-dark); }

.desc-card { background: #fff; border-radius: 1.5rem; padding: 2rem; border: 1px solid rgba(0,0,0,0.04); }
.desc-title { font-weight: 900; font-size: 1.1rem; margin-bottom: 1.2rem; display: flex; align-items: center; gap: 10px; color: var(--coolex-dark); }
.desc-text { color: #4a4a4a; line-height: 1.8; font-size: 0.95rem; }

.modern-qty-input { background: #fff; border: 2px solid #edeff2; border-radius: 50px; display: flex; align-items: center; padding: 5px; width: 140px; }
.btn-qty { width: 35px; height: 35px; border-radius: 50%; border: none; background: #f8f9fa; color: #1a1a2e; font-weight: 900; transition: all 0.2s; }
.btn-qty:hover { background: var(--coolex-red); color: white; }
.qty-value { flex-grow: 1; border: none; text-align: center; font-weight: 800; font-size: 1.1rem; outline: none; background: transparent; }

/* Category specific accents */
.badge-custom { background: linear-gradient(90deg, var(--coolex-red), #ff4d5e); color: white; padding: 6px 15px; border-radius: 50px; font-weight: 800; font-size: 0.7rem; letter-spacing: 1px; }

.merch-name { font-weight: 900; font-size: clamp(2rem, 5vw, 2.8rem); line-height: 1; color: var(--coolex-dark); margin-bottom: 0.5rem; }
</style>

<div class="product-container mt-4 animate__animated animate__fadeIn">
    <?php if (!empty($card_info)): ?>
        <!-- Breadcrumbs -->
        <nav class="breadcrumb-custom mb-5">
            <a href="<?= site_url('store') ?>">Store</a>
            <span class="mx-2 text-muted fw-bold">/</span>
            <a href="<?= site_url('store/custom') ?>">Merchandise</a>
            <span class="mx-2 text-muted fw-bold">/</span>
            <a href="<?= site_url('store/custom_category/' . rawurlencode($card_info->category)) ?>"><?= htmlspecialchars($card_info->category) ?></a>
            <span class="mx-2 text-muted fw-bold">/</span>
            <span class="active"><?= htmlspecialchars($card_info->name) ?></span>
        </nav>

        <div class="row g-5">
            <!-- Left Side: Visuals -->
            <div class="col-lg-5">
                <div class="main-image-card" id="imageArea">
                    <div class="zoom-hint"><i class="fas fa-search-plus me-1"></i> Hover to Zoom</div>
                    <?php 
                        $base_img = !empty($card_info->image_url) ? (strpos($card_info->image_url, 'http') === 0 ? $card_info->image_url : base_url($card_info->image_url)) : 'https://placehold.co/800x800?text=Image+Missing';
                        $first_img = !empty($custom_images) ? base_url($custom_images[0]->image_path) : $base_img;
                    ?>
                    <img id="mainImg" src="<?= $first_img ?>" class="img-fluid" style="max-height: 100%; object-fit: contain; transition: transform 0.1s ease-out; cursor: crosshair;">
                </div>

                <?php if (!empty($custom_images) || !empty($card_info->image_url)): ?>
                <div class="thumb-scroll mt-3">
                    <img src="<?= $base_img ?>" class="thumb-item active" onclick="changeImage(this, '<?= $base_img ?>')">
                    <?php foreach($custom_images as $img): ?>
                        <img src="<?= base_url($img->image_path) ?>" class="thumb-item" onclick="changeImage(this, '<?= base_url($img->image_path) ?>')">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Right Side: Logistics & Info -->
            <div class="col-lg-7">
                <div class="mb-2"><span class="badge-custom"><?= strtoupper(htmlspecialchars($card_info->category)) ?></span></div>
                <h1 class="merch-name"><?= strtoupper(htmlspecialchars($card_info->name)) ?></h1>
                
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="stock-status <?= $card_info->stock > 0 ? 'status-in' : 'status-out' ?>">
                        <i class="fas <?= $card_info->stock > 0 ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                        <?= $card_info->stock > 0 ? $card_info->stock . ' Units Available' : 'Currently Sold Out' ?>
                    </span>
                    <span class="text-muted fw-bold small text-uppercase" style="letter-spacing: 1px;">ID: #<?= $card_info->card_id ?></span>
                </div>

                <div class="mb-4">
                    <div class="price-tag"><?= format_php($card_info->manual_price, false) ?></div>
                    <div class="text-muted small fw-bold mt-1"><i class="fas fa-shipping-fast text-success me-1"></i> Shipping: Cash on Delivery available</div>
                </div>

                <!-- ADD TO CART SECTION -->
                <div class="glass-card p-4 mb-5" style="border: 1px solid rgba(220,53,69,0.1); background: rgba(220,53,69,0.02);">
                    <form action="<?= site_url('Cart/add/custom/' . $card_info->card_id) ?>" method="POST">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($card_info->card_id) ?>">
                        <input type="hidden" name="name" value="<?= htmlspecialchars($card_info->name) ?>">
                        <input type="hidden" name="price" value="<?= $card_info->manual_price ?>">
                        <input type="hidden" name="category" value="custom">

                        <div class="d-flex flex-wrap gap-3 align-items-center">
                            <div class="modern-qty-input">
                                <button type="button" class="btn-qty" onclick="this.parentNode.querySelector('input').stepDown()">-</button>
                                <input type="number" name="qty" value="1" min="1" max="<?= $card_info->stock ?>" class="qty-value" readonly>
                                <button type="button" class="btn-qty" onclick="this.parentNode.querySelector('input').stepUp()">+</button>
                            </div>
                            <button type="submit" class="modern-btn modern-btn-primary flex-grow-1 py-3 px-5 fs-5 fw-black" <?= $card_info->stock <= 0 ? 'disabled' : '' ?>>
                                <i class="fas fa-shopping-cart me-2"></i> ADD TO CART
                            </button>
                        </div>
                    </form>
                </div>

                <!-- PRODUCT SPECIFICATIONS (Improved as requested) -->
                <h5 class="fw-black mb-3 text-uppercase" style="font-size: 0.8rem; letter-spacing: 2px; color: #adb5bd;">Product Specifications</h5>
                <div class="spec-grid">
                    <div class="spec-item text-center">
                        <div class="spec-label">Condition</div>
                        <div class="spec-value text-success"><?= htmlspecialchars($card_info->product_condition) ?></div>
                    </div>
                    <div class="spec-item text-center">
                        <div class="spec-label">Internal ID</div>
                        <div class="spec-value font-monospace"><?= htmlspecialchars($card_info->card_id) ?></div>
                    </div>
                    <div class="spec-item text-center">
                        <div class="spec-label">Merch Type</div>
                        <div class="spec-value"><?= htmlspecialchars($card_info->category) ?></div>
                    </div>
                    <div class="spec-item text-center">
                        <div class="spec-label">Authenticity</div>
                        <div class="spec-value text-primary">Coolex Verified</div>
                    </div>
                </div>

                <!-- DESCRIPTION -->
                <div class="desc-card mt-4">
                    <div class="desc-title">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(220,53,69,0.1); color: var(--coolex-red); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-info" style="font-size: 0.8rem;"></i>
                        </div>
                        Product Story & Details
                    </div>
                    <div class="desc-text">
                        <?php if(!empty($card_info->description)): ?>
                            <?= nl2br(htmlspecialchars($card_info->description)) ?>
                        <?php else: ?>
                            This premium piece of Coolex merchandise is expertly crafted and maintained in our store inventory. Guaranteed authenticity and handled with professional care before shipping.
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-ghost fa-4x mb-4 text-muted opacity-25"></i>
            <h2 class="fw-black text-dark">Merchandise Not Found</h2>
            <p class="text-muted">The product you're looking for might have been retired or moved.</p>
            <a href="<?= site_url('store/custom') ?>" class="modern-btn modern-btn-primary px-5 mt-3">Back to Collection</a>
        </div>
    <?php endif; ?>
</div>

<script>
function changeImage(el, src) {
    document.getElementById('mainImg').src = src;
    document.querySelectorAll('.thumb-item').forEach(img => img.classList.remove('active'));
    el.classList.add('active');
}

document.addEventListener('DOMContentLoaded', function() {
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
});
</script>
