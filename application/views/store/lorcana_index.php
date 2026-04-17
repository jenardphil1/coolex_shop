<!-- ── Stable Navigation ── -->
<div class="mb-4">
    <nav class="store-breadcrumb">
        <a href="<?= site_url('store') ?>">Store</a>
        <span class="sep">/</span>
        <span class="current">Disney Lorcana TCG</span>
    </nav>
</div>

<style>
.store-breadcrumb { display: flex; align-items: center; padding: 10px 0; font-size: 0.85rem; font-weight: 600; color: #6c757d; }
.store-breadcrumb a { color: #6c757d; text-decoration: none; transition: color 0.2s; }
.store-breadcrumb a:hover { color: #dc3545; }
.store-breadcrumb .sep { margin: 0 10px; opacity: 0.4; font-weight: normal; }
.store-breadcrumb .current { color: #dc3545; font-weight: 800; }

.lorcana-hero { background: linear-gradient(135deg, #4B0082 0%, #1a1b2e 60%, #16213e 100%); padding: 3rem 0 2.5rem; margin-bottom: 2.5rem; border-radius: 1.5rem; overflow: hidden; position: relative; }
.lorcana-hero::before { content: ''; position: absolute; top: -40px; right: -40px; width: 280px; height: 280px; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); border-radius: 50%; }
.set-card { background: #fff; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.06); transition: transform 0.25s ease, box-shadow 0.25s ease; cursor: pointer; }
.set-card:hover { transform: translateY(-8px); box-shadow: 0 24px 48px rgba(0,0,0,0.12) !important; }
.set-logo-box { height: 165px; display: flex; align-items: center; justify-content: center; background: #1a1b2e; position: relative; overflow: hidden; padding: 0; }
.set-logo-box .set-icon { font-size: 3.5rem; color: #fff; filter: drop-shadow(0 0 10px rgba(255,255,255,0.2)); transition: transform 0.3s ease; }
.set-card:hover .set-logo-box .set-icon { transform: scale(1.2) rotate(8deg); }
.lorcana-shimmer { position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; background: linear-gradient(45deg, transparent 40%, rgba(255,255,255,0.05) 50%, transparent 60%); animation: shimmer 3s infinite; }
@keyframes shimmer { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }
</style>

<div class="mb-5 pb-3">

    <!-- ── Hero Banner ── -->
    <div class="lorcana-hero px-4 px-md-5 mb-5 shadow-lg">
        <div class="lorcana-shimmer"></div>
        <div class="row align-items-center g-4">
            <div class="col-md-7">
                <div class="badge rounded-pill mb-3 px-3 py-2 fw-bold" style="background:rgba(255,255,255,0.1); color:#fff; font-size:0.75rem; letter-spacing:1px;">
                    <i class="fas fa-feather-alt me-1"></i> THE INK REACHES OUT
                </div>
                <h1 class="fw-black text-white mb-2 text-uppercase" style="font-size: clamp(1.8rem, 5vw, 3rem); line-height:1; letter-spacing:1px;">
                    DISNEY<br><span style="color:#d1c4e9;">LORCANA</span>
                </h1>
                <p class="mb-0" style="color:rgba(255,255,255,0.7); font-size:0.95rem;">
                    Step into the Great Illuminary. Collect glimmers of familiar characters<br>
                    and write your own story across the Chapters.
                </p>
            </div>
            <div class="col-md-5 text-center d-none d-md-block opacity-40">
                <i class="fas fa-book-sparkles text-white" style="font-size: 8rem;"></i>
            </div>
        </div>
    </div>

    <?php if (!empty($matching_cards)): ?>
        <div class="mb-5">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h3 class="fw-black m-0" style="font-size: 1.25rem;">VALUED GLIMMERS</h3>
                    <div class="text-muted small">Matching glimmers found in the Inkwell</div>
                </div>
                <span class="badge rounded-pill px-3 py-2 fw-bold" style="background:#5e35b1; color:#fff;"><?= count($matching_cards) ?> MATCHES</span>
            </div>
            
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 row-cols-xl-6 g-3">
                <?php foreach ($matching_cards as $card): ?>
                    <div class="col">
                        <div class="glass-card h-100 position-relative d-flex flex-column rounded-3 border-0 transition-hover shadow-sm overflow-hidden p-2">
                             <div class="position-relative mb-3 pt-2 text-center" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                                <a href="<?= site_url('store/lorcana/card/' . $card->unique_id) ?>" class="d-block card-img-hover">
                                    <img src="<?= $card->image_url ?>" 
                                         class="img-fluid rounded-3 shadow" 
                                         style="max-height: 180px; object-fit: contain;"
                                         alt="<?= htmlspecialchars($card->name) ?>"
                                         onerror="this.src='https://m.media-amazon.com/images/I/41-9-uQv8nL._AC_.jpg'">
                                </a>
                            </div>

                            <div class="card-body p-2 d-flex flex-column text-center flex-grow-1">
                                <h5 class="fw-bold mb-1 text-truncate" style="font-size: 0.85rem;" title="<?= htmlspecialchars($card->name) ?>">
                                    <a href="<?= site_url('store/lorcana/card/' . $card->unique_id) ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($card->name) ?>
                                    </a>
                                </h5>
                                <div class="text-muted mb-3 fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px; opacity: 0.6;">
                                    <?= isset($card->rarity) ? strtoupper(htmlspecialchars($card->rarity)) : 'UNKNOWN' ?>
                                </div>

                                <div class="mt-auto">
                                    <div class="fw-black text-dark mb-2" style="font-size: 1.15rem;"><?= format_php($card->price, false) ?></div>
                                    <form action="<?= site_url('Cart/add/lorcana/' . $card->unique_id) ?>" method="POST" class="m-0">
                                        <input type="hidden" name="qty" value="1">
                                        <button type="submit" class="modern-btn modern-btn-primary w-100 py-2 small fw-bold" style="font-size: 0.7rem; background:#5e35b1;">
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
            <div class="mb-4" style="font-size: 4rem; opacity: 0.15;"><i class="fas fa-magic"></i></div>
            <h4 class="fw-black text-muted">No Lorcana sets matching "<?= htmlspecialchars($query) ?>"</h4>
            <a href="<?= site_url('store/lorcana') ?>" class="modern-btn modern-btn-primary mt-2 px-5 fw-bold" style="background:#5e35b1;">Reset Grimoire</a>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-black m-0" style="font-size: 1.25rem;">Browse Chapters</h2>
            <div class="text-muted small"><?= count($all_sets) ?> Story sets currently uncovered</div>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
        <?php foreach ($all_sets as $set): ?>
            <div class="col">
                <a href="<?= site_url('store/lorcana/set/' . $set->id) ?>" class="text-decoration-none">
                    <div class="set-card shadow-sm h-100">
                        <div class="set-logo-box">
                            <i class="fas fa-wand-magic-sparkles set-icon"></i>
                        </div>

                        <div class="p-4 d-flex flex-column gap-1">
                            <div class="fw-black text-dark text-uppercase text-truncate" style="font-size: 0.9rem; letter-spacing: 0.5px;" title="<?= htmlspecialchars($set->name) ?>">
                                <?= htmlspecialchars($set->name) ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="badge rounded-pill fw-bold px-3 py-2"
                                      style="background:rgba(94,53,177,0.1); color:#5e35b1; font-size:0.65rem; letter-spacing:0.8px;">
                                    <?= $set->card_count ?> GLIMMERS
                                </span>
                                <span class="text-muted fw-bold" style="font-size:0.65rem; letter-spacing:1px; text-transform:uppercase;">
                                    Enter <i class="fas fa-chevron-right ms-1"></i>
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
.transition-hover:hover { transform: translateY(-7px); box-shadow: 0 .5rem 2rem rgba(94,53,177,0.2) !important; }
.card-img-hover img { transition: transform 0.3s ease; }
.card-img-hover:hover img { transform: scale(1.05) translateY(-5px); }
</style>
