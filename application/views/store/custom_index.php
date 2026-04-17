<!-- ── Stable Navigation ── -->
<div class="mb-4">
    <nav class="store-breadcrumb">
        <a href="<?= site_url('store') ?>">Store</a>
        <span class="sep">/</span>
        <span class="current">Custom Merchandise</span>
    </nav>
</div>

<style>
.store-breadcrumb { display: flex; align-items: center; padding: 10px 0; font-size: 0.85rem; font-weight: 600; color: #6c757d; }
.store-breadcrumb a { color: #6c757d; text-decoration: none; transition: color 0.2s; }
.store-breadcrumb a:hover { color: #dc3545; }
.store-breadcrumb .sep { margin: 0 10px; opacity: 0.4; font-weight: normal; }
.store-breadcrumb .current { color: #dc3545; font-weight: 800; }

.merch-hero { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%); padding: 3rem 0 2.5rem; margin-bottom: 2.5rem; border-radius: 1.5rem; overflow: hidden; position: relative; }
.merch-hero::before { content: ''; position: absolute; top: -40px; right: -40px; width: 280px; height: 280px; background: radial-gradient(circle, rgba(220,53,69,0.2) 0%, transparent 70%); border-radius: 50%; }
.cat-card { background: #fff; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.06); transition: transform 0.25s ease, box-shadow 0.25s ease; cursor: pointer; }
.cat-card:hover { transform: translateY(-8px); box-shadow: 0 24px 48px rgba(0,0,0,0.12) !important; }
.cat-icon-box { height: 165px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #1a1a2e, #2d2d44); position: relative; overflow: hidden; }
.cat-icon-box::after { content: ''; position: absolute; bottom: -20px; right: -20px; width: 100px; height: 100px; background: rgba(220,53,69,0.15); border-radius: 50%; }
.cat-icon-box .icon-main { font-size: 3.5rem; z-index: 1; }
.merch-breadcrumb a { color: rgba(255,255,255,0.6) !important; text-decoration: none; font-size: 0.82rem; } 
.merch-breadcrumb a:hover { color: #fff !important; }
.merch-breadcrumb .sep { color: rgba(255,255,255,0.3); margin: 0 6px; font-size: 0.75rem; }
.merch-breadcrumb .current { color: #fff; font-size: 0.82rem; font-weight: 700; }
</style>

<div class="mb-5 pb-3">

    <!-- ── Hero Banner ── -->
    <div class="merch-hero px-4 px-md-5 mb-5">

        <div class="row align-items-center g-4">
            <div class="col-md-7">
                <div class="badge rounded-pill mb-3 px-3 py-2 fw-bold" style="background:rgba(220,53,69,0.2); color:#ff6b7a; font-size:0.7rem; letter-spacing:1px;">
                    <i class="fas fa-store me-1"></i> COOLEX OFFICIAL MERCH
                </div>
                <h1 class="fw-black text-white mb-2" style="font-size: clamp(1.8rem, 5vw, 3rem); line-height:1.1;">
                    CUSTOM<br><span style="color:#dc3545;">MERCHANDISE</span>
                </h1>
                <p class="mb-0" style="color:rgba(255,255,255,0.6); font-size:0.95rem;">
                    Exclusive Coolex gear — keychains, apparel, accessories & more.<br>
                    Browse by category below.
                </p>
            </div>
            <div class="col-md-5 text-center d-none d-md-block">
                <div style="font-size: 6rem; opacity: 0.15; line-height:1;">🛍️</div>
            </div>
        </div>
    </div>

    <!-- ── Flash Error / Empty State ── -->
    <?php if (empty($categories)): ?>
    <div class="text-center py-5">
        <div class="mb-4" style="font-size: 4rem; opacity: 0.15;"><i class="fas fa-box-open"></i></div>
        <h4 class="fw-black text-muted mb-2">No Merchandise Available</h4>
        <p class="text-muted small">Check back later — new items are coming soon!</p>
        <a href="<?= site_url('store') ?>" class="modern-btn modern-btn-primary mt-2 px-5 fw-bold">
            <i class="fas fa-arrow-left me-2"></i>Back to Store
        </a>
    </div>
    <?php else: ?>

    <!-- ── Category Count ── -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-black m-0" style="font-size: 1.2rem;">Browse Categories</h2>
            <div class="text-muted small"><?= count($categories) ?> categor<?= count($categories) != 1 ? 'ies' : 'y' ?> available</div>
        </div>
    </div>

    <!-- ── Category Grid ── -->
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
        <?php
        $merch_icons = ['🧸','🎮','🎒','🎴','👕','📿','🖼️','🎁','🏷️','🧢'];
        $i = 0;
        foreach ($categories as $cat):
        $icon = $merch_icons[$i % count($merch_icons)];
        $i++;
        ?>
        <div class="col">
            <a href="<?= site_url('store/custom_category/' . rawurlencode($cat->category)) ?>" class="text-decoration-none">
                <div class="cat-card shadow-sm h-100">
                    <!-- Icon Area -->
                    <div class="cat-icon-box">
                        <span class="icon-main"><?= $icon ?></span>
                    </div>

                    <!-- Info Area -->
                    <div class="p-3 d-flex flex-column gap-1">
                        <div class="fw-black text-dark text-uppercase" style="font-size: 0.9rem; letter-spacing: 0.5px;">
                            <?= htmlspecialchars($cat->category) ?>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <span class="badge rounded-pill fw-bold px-3 py-2"
                                  style="background:rgba(220,53,69,0.1); color:#dc3545; font-size:0.65rem; letter-spacing:0.5px;">
                                <i class="fas fa-box me-1"></i><?= $cat->product_count ?> item<?= $cat->product_count != 1 ? 's' : '' ?>
                            </span>
                            <span class="text-muted fw-bold" style="font-size:0.65rem; letter-spacing:1px; text-transform:uppercase;">
                                Shop Now <i class="fas fa-arrow-right ms-1"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>
</div>
