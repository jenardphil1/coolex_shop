<!-- ── Stable Navigation ── -->
<div class="mb-4">
    <nav class="store-breadcrumb">
        <a href="<?= site_url('store') ?>">Store</a>
        <span class="sep">/</span>
        <a href="<?= site_url('store/lorcana') ?>">Disney Lorcana TCG</a>
        <span class="sep">/</span>
        <span class="current"><?= isset($set_info) ? htmlspecialchars($set_info->name) : 'Set' ?></span>
    </nav>
</div>

<style>
.store-breadcrumb { display: flex; align-items: center; padding: 10px 0; font-size: 0.85rem; font-weight: 600; color: #6c757d; }
.store-breadcrumb a { color: #6c757d; text-decoration: none; transition: color 0.2s; }
.store-breadcrumb a:hover { color: #dc3545; }
.store-breadcrumb .sep { margin: 0 10px; opacity: 0.4; font-weight: normal; }
.store-breadcrumb .current { color: #dc3545; font-weight: 800; }

.lorcana-set-header { background: linear-gradient(135deg, #4B0082 0%, #311b92 100%); border-radius: 1.5rem; padding: 2.5rem; margin-bottom: 2.5rem; color: #fff; position: relative; overflow: hidden; }
.lorcana-set-header::after { content: ''; position: absolute; top: -30px; right: -30px; width: 180px; height: 180px; background: rgba(255,255,255,0.05); border-radius: 50%; }
.card-item { background: #fff; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.06); transition: transform 0.25s ease, box-shadow 0.25s ease; }
.card-item:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(94,53,177,0.15) !important; }
.card-img-container { height: 220px; display: flex; align-items: center; justify-content: center; background: #fdfbff; padding: 15px; overflow: hidden; position: relative; }
.card-img-container img { max-height: 100%; transition: transform 0.3s ease; filter: drop-shadow(0 5px 15px rgba(0,0,0,0.08)); }
.card-item:hover .card-img-container img { transform: scale(1.08) translateY(-5px); }
</style>

<div class="mb-5 pb-3">

    <!-- ── Lorcana Set Header ── -->
    <div class="lorcana-set-header">
        <div class="d-flex justify-content-between align-items-end" style="position: relative; z-index: 5;">
            <div>
                <h1 class="fw-black text-white mb-1 text-uppercase" style="font-size: clamp(1.5rem, 5vw, 2.4rem);">
                    <?= isset($set_info) ? htmlspecialchars($set_info->name) : 'SET CARDS' ?>
                </h1>
                <p class="mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">
                    <?= count($all_cards) ?> unique glimmers found in this chapter
                </p>
            </div>
            <a href="<?= site_url('store/lorcana') ?>" class="btn btn-sm rounded-pill fw-bold px-4 d-none d-md-inline-flex align-items-center gap-2"
               style="background:rgba(255,255,255,0.1); color:#fff; border:1px solid rgba(255,255,255,0.2); font-size:0.78rem;">
                <i class="fas fa-arrow-left"></i> All Sets
            </a>
        </div>
    </div>

    <?php if (!empty($all_cards)): ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4 mt-2">
            <?php foreach ($all_cards as $card): ?>
                <div class="col">
                    <div class="card-item h-100 d-flex flex-column shadow-sm position-relative">
                        <!-- Image Area -->
                        <a href="<?= site_url('store/lorcana/card/' . $card->unique_id) ?>" class="card-img-container">
                            <img src="<?= $card->image_url ?>" 
                                 class="img-fluid"
                                 alt="<?= htmlspecialchars($card->name) ?>"
                                 onerror="this.src='https://m.media-amazon.com/images/I/41-9-uQv8nL._AC_.jpg'">
                        </a>

                        <!-- Info Area -->
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="fw-black text-dark text-truncate mb-1" style="font-size:0.85rem;" title="<?= htmlspecialchars($card->name) ?>">
                                <?= htmlspecialchars($card->name) ?>
                            </div>
                            <div class="mb-3">
                                <span class="badge rounded-pill fw-bold px-2 py-1" style="background:rgba(94,53,177,0.1); color:#5e35b1; font-size:0.6rem; letter-spacing:0.5px;">
                                    <?= strtoupper(htmlspecialchars($card->rarity)) ?>
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                <div>
                                    <div class="fw-black text-dark" style="font-size:1.05rem;"><?= format_php($card->price, false) ?></div>
                                    <div class="text-muted fw-bold" style="font-size: 0.6rem; letter-spacing: 0.5px;">STORE PRICE</div>
                                </div>
                                <form action="<?= site_url('Cart/add/lorcana/' . $card->unique_id) ?>" method="POST" class="m-0">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="btn btn-sm rounded-3 fw-bold px-3 py-2" style="font-size: 0.7rem; border: 1px solid #5e35b1; color: #5e35b1;">
                                        <i class="fas fa-plus me-1"></i> ADD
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
            <h4 class="fw-black text-muted">No Lorcana glimmers found in this set.</h4>
            <a href="<?= site_url('store/lorcana') ?>" class="modern-btn modern-btn-primary mt-3 px-5" style="background:#5e35b1;">Return to Illuminary</a>
        </div>
    <?php endif; ?>
</div>
