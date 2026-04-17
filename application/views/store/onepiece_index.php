<!-- ── Stable Navigation ── -->
<div class="mb-4">
    <nav class="store-breadcrumb">
        <a href="<?= site_url('store') ?>">Store</a>
        <span class="sep">/</span>
        <span class="current">One Piece TCG</span>
    </nav>
</div>

<style>
.store-breadcrumb { display: flex; align-items: center; padding: 10px 0; font-size: 0.85rem; font-weight: 600; color: #6c757d; }
.store-breadcrumb a { color: #6c757d; text-decoration: none; transition: color 0.2s; }
.store-breadcrumb a:hover { color: #dc3545; }
.store-breadcrumb .sep { margin: 0 10px; opacity: 0.4; font-weight: normal; }
.store-breadcrumb .current { color: #dc3545; font-weight: 800; }

.op-hero { background: linear-gradient(135deg, #b71c1c 0%, #1a1a2e 60%, #0d47a1 100%); padding: 3rem 0 2.5rem; margin-bottom: 2.5rem; border-radius: 1.5rem; overflow: hidden; position: relative; }
.op-hero::before { content: ''; position: absolute; top: -50px; right: -50px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%); border-radius: 50%; }
.set-card { background: #fff; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.06); transition: transform 0.25s ease, box-shadow 0.25s ease; cursor: pointer; }
.set-card:hover { transform: translateY(-8px); box-shadow: 0 24px 48px rgba(0,0,0,0.12) !important; }
.set-logo-box { height: 165px; display: flex; align-items: center; justify-content: center; background: #000; position: relative; overflow: hidden; padding: 0; }
.set-logo-box .set-icon { font-size: 3.5rem; color: #fff; filter: drop-shadow(0 0 10px rgba(255,255,255,0.2)); transition: transform 0.3s ease; }
.set-card:hover .set-logo-box .set-icon { transform: scale(1.2) rotate(5deg); }
.op-waves { position: absolute; bottom: 0; left: 0; width: 100%; height: 40px; background: url('https://www.transparenttextures.com/patterns/waves.png'); opacity: 0.1; }
</style>

<div class="mb-5 pb-3">

    <!-- ── Hero Banner ── -->
    <div class="op-hero px-4 px-md-5 mb-5 shadow-lg">
        <div class="op-waves"></div>
        <div class="row align-items-center g-4">
            <div class="col-md-7">
                <div class="badge rounded-pill mb-3 px-3 py-2 fw-bold" style="background:rgba(255,255,255,0.1); color:#fff; font-size:0.7rem; letter-spacing:1.5px;">
                    <i class="fas fa-anchor me-1"></i> JOIN THE CREW
                </div>
                <h1 class="fw-black text-white mb-2 text-uppercase" style="font-size: clamp(1.8rem, 5vw, 3rem); line-height:1; letter-spacing:-1px;">
                    ONE PIECE<br><span style="color:#ffeb3b;">CARD GAME</span>
                </h1>
                <p class="mb-0" style="color:rgba(255,255,255,0.7); font-size:0.95rem;">
                    The ultimate treasure awaits. Battle with legendary pirates<br>
                    and marines in the high-stakes TCG from Bandai.
                </p>
            </div>
            <div class="col-md-5 text-center d-none d-md-block opacity-30">
                <i class="fas fa-ship text-white" style="font-size: 8rem;"></i>
            </div>
        </div>
    </div>

    <?php if (!empty($matching_cards)): ?>
        <div class="mb-5">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h3 class="fw-black m-0" style="font-size: 1.25rem;">WANTED CARDS</h3>
                    <div class="text-muted small">Cards found across the Grand Line</div>
                </div>
                <span class="badge bg-danger rounded-pill px-3 py-2 fw-bold"><?= count($matching_cards) ?> MATCHES</span>
            </div>
            
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 row-cols-xl-6 g-3">
                <?php foreach ($matching_cards as $card): ?>
                    <div class="col">
                        <div class="glass-card h-100 position-relative d-flex flex-column rounded-3 border-0 transition-hover shadow-sm overflow-hidden p-2">
                             <div class="position-relative mb-3 pt-2 text-center" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                                <a href="<?= site_url('store/onepiece/card/' . $card->card_id) ?>" class="d-block card-img-hover">
                                    <img src="<?= (strpos($card->image_url, 'http') === 0) ? $card->image_url : base_url($card->image_url) ?>" 
                                         class="img-fluid rounded-3 shadow" 
                                         style="max-height: 180px; object-fit: contain;"
                                         alt="<?= htmlspecialchars($card->name) ?>"
                                         onerror="this.src='https://en.onepiece-cardgame.com/images/common/card_back.png'">
                                </a>
                            </div>

                            <div class="card-body p-2 d-flex flex-column text-center flex-grow-1">
                                <h5 class="fw-bold mb-1 text-truncate" style="font-size: 0.85rem;" title="<?= htmlspecialchars($card->name) ?>">
                                    <a href="<?= site_url('store/onepiece/card/' . $card->card_id) ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($card->name) ?>
                                    </a>
                                </h5>
                                <div class="text-muted mb-3 fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px; opacity: 0.6;">
                                    <?= strtoupper(htmlspecialchars($card->rarity)) ?>
                                </div>

                                <div class="mt-auto">
                                    <div class="fw-black text-dark mb-2" style="font-size: 1.15rem;"><?= format_php($card->price, false) ?></div>
                                    <form action="<?= site_url('cart/add/onepiece/' . $card->card_id) ?>" method="POST" class="m-0">
                                        <input type="hidden" name="qty" value="1">
                                        <button type="submit" class="modern-btn modern-btn-primary w-100 py-2 small fw-bold" style="font-size: 0.7rem;">
                                            QUICK ADD
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (empty($all_sets) && empty($matching_cards)): ?>
        <div class="text-center py-5">
            <div class="mb-4" style="font-size: 4rem; opacity: 0.15;"><i class="fas fa-skull-crossbones"></i></div>
            <h4 class="fw-black text-muted">No One Piece sets found matching "<?= htmlspecialchars($query) ?>"</h4>
            <a href="<?= site_url('store/onepiece') ?>" class="modern-btn modern-btn-primary mt-2 px-5 fw-bold">Return to Harbor</a>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-black m-0" style="font-size: 1.25rem;">Browse Expansions</h2>
            <div class="text-muted small"><?= count($all_sets) ?> booster sets currently uncovered</div>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
        <?php foreach ($all_sets as $set): ?>
            <div class="col">
                <a href="<?= site_url('store/onepiece/set/' . $set->id) ?>" class="text-decoration-none">
                    <div class="set-card shadow-sm h-100">
                        <div class="set-logo-box">
                            <i class="fas fa-skull-crossbones set-icon"></i>
                        </div>

                        <div class="p-4 d-flex flex-column gap-1">
                            <div class="fw-black text-dark text-uppercase text-truncate" style="font-size: 0.9rem; letter-spacing: 0.5px;" title="<?= htmlspecialchars($set->name) ?>">
                                <?= htmlspecialchars($set->name) ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="badge rounded-pill fw-bold px-3 py-2"
                                      style="background:rgba(183,28,28,0.1); color:#b71c1c; font-size:0.65rem; letter-spacing:0.8px;">
                                    <?= $set->card_count ?> CARDS
                                </span>
                                <span class="text-muted fw-bold" style="font-size:0.65rem; letter-spacing:1px; text-transform:uppercase;">
                                    Set: <?= htmlspecialchars($set->id) ?> <i class="fas fa-chevron-right ms-1"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.transition-hover { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.transition-hover:hover { transform: translateY(-7px); box-shadow: 0 .5rem 2rem rgba(183,28,28,0.15) !important; }
.card-img-hover img { transition: transform 0.3s ease; }
.card-img-hover:hover img { transform: scale(1.05) translateY(-5px); }
</style>

<style>
    .transition-hover {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .transition-hover:hover {
        transform: translateY(-7px);
        box-shadow: 0 .5rem 2rem rgba(0,0,0,.2) !important;
        cursor: pointer;
    }
</style>
