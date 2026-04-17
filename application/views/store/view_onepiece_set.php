<!-- ── Stable Navigation ── -->
<div class="mb-4">
    <nav class="store-breadcrumb">
        <a href="<?= site_url('store') ?>">Store</a>
        <span class="sep">/</span>
        <a href="<?= site_url('store/onepiece') ?>">One Piece TCG</a>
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

.op-set-header { background: linear-gradient(135deg, #b71c1c 0%, #0d47a1 100%); border-radius: 1.5rem; padding: 2.5rem; margin-bottom: 2.5rem; color: #fff; position: relative; overflow: hidden; }
.op-set-header::after { content: ''; position: absolute; top: -30px; right: -30px; width: 180px; height: 180px; background: rgba(255,255,255,0.05); border-radius: 50%; }
.card-item { background: #fff; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.06); transition: transform 0.25s ease, box-shadow 0.25s ease; }
.card-item:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(183,28,28,0.12) !important; }
.card-img-container { height: 220px; display: flex; align-items: center; justify-content: center; background: #fafafa; padding: 15px; overflow: hidden; position: relative; }
.card-img-container img { max-height: 100%; transition: transform 0.3s ease; filter: drop-shadow(0 5px 15px rgba(0,0,0,0.1)); }
.card-item:hover .card-img-container img { transform: scale(1.08) translateY(-5px); }
.op-wave-divider { position: absolute; bottom: 0; left: 0; width: 100%; height: 20px; background: url('https://www.transparenttextures.com/patterns/waves.png'); opacity: 0.05; }
</style>

<div class="mb-5 pb-3">

    <!-- ── One Piece Set Header ── -->
    <div class="op-set-header">
        <div class="op-wave-divider"></div>
        <div class="d-flex justify-content-between align-items-end" style="position: relative; z-index: 5;">
            <div>
                <h1 class="fw-black text-white mb-1 text-uppercase" style="font-size: clamp(1.5rem, 5vw, 2.4rem);">
                    <?= isset($set_info) ? htmlspecialchars($set_info->name) : 'SET CARDS' ?>
                </h1>
                <p class="mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">
                    <?= count($all_cards) ?> unique cards from the Grand Line
                </p>
            </div>
            <a href="<?= site_url('store/onepiece') ?>" class="btn btn-sm rounded-pill fw-bold px-4 d-none d-md-inline-flex align-items-center gap-2"
               style="background:rgba(255,255,255,0.1); color:#fff; border:1px solid rgba(255,255,255,0.2); font-size:0.78rem;">
                <i class="fas fa-arrow-left"></i> All Sets
            </a>
        </div>
    </div>

    <?php if (!empty($all_cards)): ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4 mt-2">
            <?php foreach ($all_cards as $card): ?>
                <?php 
                    $color_class = 'bg-secondary text-white';
                    if (stripos($card->color, 'Red') !== false) $color_class = 'bg-danger';
                    elseif (stripos($card->color, 'Blue') !== false) $color_class = 'bg-primary';
                    elseif (stripos($card->color, 'Green') !== false) $color_class = 'bg-success';
                    elseif (stripos($card->color, 'Purple') !== false) $color_class = 'bg-dark'; // No standard purple
                    elseif (stripos($card->color, 'Black') !== false) $color_class = 'bg-dark';
                    elseif (stripos($card->color, 'Yellow') !== false) $color_class = 'bg-warning text-dark';
                ?>
                <div class="col">
                    <div class="card-item h-100 d-flex flex-column shadow-sm position-relative">
                        <!-- Image Area -->
                        <a href="<?= site_url('store/onepiece/card/' . $card->card_id) ?>" class="card-img-container">
                            <img src="<?= $card->image_url ?>" 
                                 class="img-fluid"
                                 alt="<?= htmlspecialchars($card->name) ?>"
                                 onerror="this.src='https://en.onepiece-cardgame.com/images/common/card_back.png'">
                        </a>

                        <!-- Info Area -->
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="fw-black text-dark text-truncate mb-1" style="font-size:0.85rem;" title="<?= htmlspecialchars($card->name) ?>">
                                <?= htmlspecialchars($card->name) ?>
                            </div>
                            <div class="mb-3">
                                <span class="badge <?= $color_class ?> rounded-pill fw-bold px-2 py-1" style="font-size:0.6rem; letter-spacing:0.5px;">
                                    <?= strtoupper(htmlspecialchars($card->color)) ?>
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                <div>
                                    <div class="fw-black text-dark" style="font-size:1.05rem;"><?= format_php($card->price, false) ?></div>
                                    <div class="text-muted fw-bold" style="font-size: 0.6rem; letter-spacing: 0.5px;">STORE PRICE</div>
                                </div>
                                <form action="<?= site_url('Cart/add/onepiece/' . $card->card_id) ?>" method="POST" class="m-0">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 fw-bold px-3 py-2" style="font-size: 0.7rem;">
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
            <h4 class="fw-black text-muted">No One Piece cards found in this set.</h4>
            <a href="<?= site_url('store/onepiece') ?>" class="modern-btn modern-btn-primary mt-3 px-5">Return to Harbor</a>
        </div>
    <?php endif; ?>
</div>
