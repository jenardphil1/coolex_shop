<!-- ── Stable Navigation ── -->
<div class="mb-4">
    <nav class="store-breadcrumb">
        <a href="<?= site_url('store') ?>">Store</a>
        <span class="sep">/</span>
        <a href="<?= site_url('store/custom') ?>">Custom Merchandise</a>
        <span class="sep">/</span>
        <span class="current"><?= isset($category_name) ? htmlspecialchars($category_name) : 'Category' ?></span>
    </nav>
</div>

<style>
.store-breadcrumb { display: flex; align-items: center; padding: 10px 0; font-size: 0.85rem; font-weight: 600; color: #6c757d; }
.store-breadcrumb a { color: #6c757d; text-decoration: none; transition: color 0.2s; }
.store-breadcrumb a:hover { color: #dc3545; }
.store-breadcrumb .sep { margin: 0 10px; opacity: 0.4; font-weight: normal; }
.store-breadcrumb .current { color: #dc3545; font-weight: 800; }

.custom-cat-header { background: linear-gradient(135deg, #1a1b2e 0%, #16213e 100%); border-radius: 1.5rem; padding: 2.5rem; margin-bottom: 2.5rem; color: #fff; position: relative; overflow: hidden; }
.custom-cat-header::after { content: ''; position: absolute; top: -30px; right: -30px; width: 180px; height: 180px; background: rgba(255,255,255,0.05); border-radius: 50%; }
.product-card { background: #fff; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.06); transition: transform 0.25s ease, box-shadow 0.25s ease; }
.product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.12) !important; }
.prod-img-box { height: 220px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; padding: 15px; overflow: hidden; position: relative; }
.prod-img-box img { max-height: 100%; transition: transform 0.3s ease; filter: drop-shadow(0 5px 15px rgba(0,0,0,0.05)); }
.product-card:hover .prod-img-box img { transform: scale(1.08); }
</style>

<div class="mb-5 pb-5">

    <!-- ── Category Header ── -->
    <div class="custom-cat-header">
        <div class="d-flex justify-content-between align-items-end" style="position: relative; z-index: 5;">
            <div>
                <h1 class="fw-black text-white mb-1 text-uppercase" style="font-size: clamp(1.5rem, 5vw, 2.4rem);">
                    <?= isset($category_name) ? htmlspecialchars($category_name) : 'COLLECTION' ?>
                </h1>
                <p class="mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">
                    Premium merchandise crafted with professional care
                </p>
            </div>
            <a href="<?= site_url('store/custom') ?>" class="btn btn-sm rounded-pill fw-bold px-4 d-none d-md-inline-flex align-items-center gap-2"
               style="background:rgba(255,255,255,0.1); color:#fff; border:1px solid rgba(255,255,255,0.2); font-size:0.78rem;">
                <i class="fas fa-arrow-left"></i> All Sets
            </a>
        </div>
    </div>

    <?php if (!empty($products)): ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4 mt-2">
            <?php foreach ($products as $product): ?>
                <div class="col">
                    <div class="product-card h-100 d-flex flex-column shadow-sm position-relative">
                        <!-- Image Area -->
                        <a href="<?= site_url('store/view_custom_product/' . $product->id) ?>" class="prod-img-box">
                            <?php $img = !empty($product->image_url) ? (strpos($product->image_url, 'http') === 0 ? $product->image_url : base_url($product->image_url)) : 'https://placehold.co/500x500?text=Image+Missing'; ?>
                            <img src="<?= $img ?>" class="img-fluid" alt="<?= htmlspecialchars($product->name) ?>">
                        </a>

                        <!-- Info Area -->
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="fw-black text-dark text-truncate mb-1" style="font-size:0.85rem;" title="<?= htmlspecialchars($product->name) ?>">
                                <?= htmlspecialchars($product->name) ?>
                            </div>
                            <div class="mb-3 d-flex align-items-center gap-2">
                                <span class="badge rounded-pill fw-bold px-2 py-1" style="background:rgba(108,117,125,0.1); color:#6c757d; font-size:0.6rem; letter-spacing:0.5px;">
                                    VERIFIED
                                </span>
                                <?php if($product->stock <= 5 && $product->stock > 0): ?>
                                    <span class="badge rounded-pill fw-bold px-2 py-1 bg-warning text-dark" style="font-size:0.6rem;">ONLY <?= $product->stock ?> LEFT</span>
                                <?php elseif($product->stock <= 0): ?>
                                    <span class="badge rounded-pill fw-bold px-2 py-1 bg-danger text-white" style="font-size:0.6rem;">SOLD OUT</span>
                                <?php endif; ?>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                <div>
                                    <div class="fw-black text-dark" style="font-size:1.05rem;"><?= format_php($product->price, false) ?></div>
                                    <div class="text-muted fw-bold" style="font-size: 0.6rem; letter-spacing: 0.5px;">STORE PRICE</div>
                                </div>
                                <form action="<?= site_url('Cart/add/custom/' . $product->id) ?>" method="POST" class="m-0">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="btn btn-sm btn-danger rounded-3 fw-bold px-3 py-2" style="font-size: 0.7rem;" <?= $product->stock <= 0 ? 'disabled' : '' ?>>
                                        <i class="fas fa-cart-plus me-1"></i> ADD
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <div class="mb-4" style="font-size:4rem; opacity:0.15;"><i class="fas fa-box-open"></i></div>
            <h4 class="fw-black text-muted">No products found in this category.</h4>
            <a href="<?= site_url('store/custom') ?>" class="modern-btn modern-btn-primary mt-3 px-5">Explore Collections</a>
        </div>
    <?php endif; ?>
</div>


