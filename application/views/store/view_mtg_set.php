<!-- ── Stable Navigation ── -->
<div class="px-4 px-md-5 mb-4">
    <nav class="store-breadcrumb">
        <a href="<?= site_url('store') ?>">Store</a>
        <span class="sep">/</span>
        <a href="<?= site_url('store/magic') ?>">Magic: The Gathering TCG</a>
        <span class="sep">/</span>
        <span class="current"><?= isset($set_info) ? htmlspecialchars($set_info->name_en) : 'Set' ?></span>
    </nav>
</div>

<style>
.store-breadcrumb { display: flex; align-items: center; padding: 10px 0; font-size: 0.85rem; font-weight: 600; color: #6c757d; }
.store-breadcrumb a { color: #6c757d; text-decoration: none; transition: color 0.2s; }
.store-breadcrumb a:hover { color: #dc3545; }
.store-breadcrumb .sep { margin: 0 10px; opacity: 0.4; font-weight: normal; }
.store-breadcrumb .current { color: #dc3545; font-weight: 800; }

.mtg-set-header { background: linear-gradient(135deg, #2c3e50 0%, #1a1a2e 100%); border-radius: 1.5rem; padding: 2.5rem; margin-bottom: 2.5rem; color: #fff; position: relative; overflow: hidden; }
.mtg-set-header::after { content: ''; position: absolute; top: -30px; right: -30px; width: 180px; height: 180px; background: rgba(255,255,255,0.05); border-radius: 50%; }
.card-item { background: #fff; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.06); transition: transform 0.25s ease, box-shadow 0.25s ease; }
.card-item:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.12) !important; }
.card-img-container { height: 220px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; padding: 15px; overflow: hidden; position: relative; }
.card-img-container img { max-height: 100%; transition: transform 0.3s ease; filter: drop-shadow(0 5px 15px rgba(0,0,0,0.08)); }
.card-item:hover .card-img-container img { transform: scale(1.08) translateY(-5px); }
</style>

<div class="mb-5 pb-3">

    <!-- ── MTG Set Header ── -->
    <div class="mtg-set-header px-4 px-md-5">
        <div class="d-flex justify-content-between align-items-end" style="position: relative; z-index: 5;">
            <div>
                <h1 class="fw-black text-white mb-1 text-uppercase" style="font-size: clamp(1.5rem, 5vw, 2.4rem);">
                    <?= isset($set_info) ? htmlspecialchars($set_info->name_en) : 'SET CARDS' ?>
                </h1>
                <p class="mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">
                    <?= count($all_cards) ?> unique plane-shifted cards found
                </p>
            </div>
            <a href="<?= site_url('store/magic') ?>" class="btn btn-sm rounded-pill fw-bold px-4 d-none d-md-inline-flex align-items-center gap-2"
               style="background:rgba(255,255,255,0.1); color:#fff; border:1px solid rgba(255,255,255,0.2); font-size:0.78rem;">
                <i class="fas fa-arrow-left"></i> All Sets
            </a>
        </div>
    </div>

    <?php if (!empty($all_cards)): ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4 mt-2">
            <?php foreach ($all_cards as $card): ?>
                <?php
                $img_src = 'https://api.scryfall.com/cards/named?exact=' . urlencode($card->name) . '&set=' . strtolower($card->setCode) . '&format=image';
                ?>
                <div class="col">
                    <div class="card-item h-100 d-flex flex-column shadow-sm position-relative">
                        <!-- Image Area -->
                        <a href="<?= site_url('store/magic/card/' . $card->uuid) ?>" class="card-img-container">
                            <img src="<?= $img_src ?>" 
                                 class="img-fluid"
                                 alt="<?= htmlspecialchars($card->name) ?>"
                                 onerror="this.src='https://static.wikia.nocookie.net/mtg/images/f/f8/Magic_card_back.jpg'">
                        </a>

                        <!-- Info Area -->
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="fw-black text-dark text-truncate mb-1" style="font-size:0.85rem;" title="<?= htmlspecialchars($card->name) ?>">
                                <?= htmlspecialchars($card->name) ?>
                            </div>
                            <div class="mb-3">
                                <span class="badge rounded-pill fw-bold px-2 py-1" style="background:rgba(108,117,125,0.1); color:#6c757d; font-size:0.6rem; letter-spacing:0.5px;">
                                    <?= isset($card->rarity) ? strtoupper(htmlspecialchars($card->rarity)) : 'COMMON' ?>
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                <div>
                                    <div class="fw-black text-dark" style="font-size:1.05rem;"><?= format_php(isset($card->manual_price) && $card->manual_price > 0 ? $card->manual_price : 0, false) ?></div>
                                    <div class="text-muted fw-bold" style="font-size: 0.6rem; letter-spacing: 0.5px;">STORE PRICE</div>
                                </div>
                                <form action="<?= site_url('Cart/add/magic/' . $card->uuid) ?>" method="POST" class="m-0">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="btn btn-sm btn-outline-dark rounded-3 fw-bold px-3 py-2" style="font-size: 0.7rem;">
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
            <h4 class="fw-black text-muted">No MTG cards found in this expansion.</h4>
            <a href="<?= site_url('store/magic') ?>" class="modern-btn modern-btn-primary mt-3 px-5">Return to Archive</a>
        </div>
    <?php endif; ?>
</div>

</div>
