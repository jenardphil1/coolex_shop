<!-- ── Stable Navigation ── -->
<div class="px-4 px-md-5 mb-4">
    <nav class="store-breadcrumb">
        <a href="<?= site_url('store') ?>">Store</a>
        <span class="sep">/</span>
        <span class="current">Magic: The Gathering TCG</span>
    </nav>
</div>

<style>
.store-breadcrumb { display: flex; align-items: center; padding: 10px 0; font-size: 0.85rem; font-weight: 600; color: #6c757d; }
.store-breadcrumb a { color: #6c757d; text-decoration: none; transition: color 0.2s; }
.store-breadcrumb a:hover { color: #dc3545; }
.store-breadcrumb .sep { margin: 0 10px; opacity: 0.4; font-weight: normal; }
.store-breadcrumb .current { color: #dc3545; font-weight: 800; }

.mtg-hero { background: linear-gradient(135deg, #2c3e50 0%, #1a1a2e 60%, #000000 100%); padding: 3rem 0 2.5rem; margin-bottom: 2.5rem; border-radius: 1.5rem; overflow: hidden; position: relative; }
.mtg-hero::before { content: ''; position: absolute; top: -50px; right: -50px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%); border-radius: 50%; }
.set-card { background: #fff; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.06); transition: transform 0.25s ease, box-shadow 0.25s ease; cursor: pointer; }
.set-card:hover { transform: translateY(-8px); box-shadow: 0 24px 48px rgba(0,0,0,0.12) !important; }
.set-logo-box { height: 165px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; position: relative; overflow: hidden; padding: 25px; }
.set-logo-box img { max-height: 80px; max-width: 85%; object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1)); transition: transform 0.3s ease; }
.set-card:hover .set-logo-box img { transform: scale(1.15); }
.mtg-symbol-fallback { font-family: serif; font-size: 2.5rem; font-weight: 900; color: #1a1a2e; letter-spacing: 2px; }
</style>

<div class="mb-5 pb-3">

    <!-- ── Hero Banner ── -->
    <div class="mtg-hero px-4 px-md-5 mb-5 shadow-lg">
        <div class="row align-items-center g-4">
            <div class="col-md-7">
                <div class="badge rounded-pill mb-3 px-3 py-2 fw-bold" style="background:rgba(255,255,255,0.1); color:#fff; font-size:0.7rem; letter-spacing:1.5px;">
                    <i class="fas fa-sparkles me-1"></i> MASTER THE MULTIVERSE
                </div>
                <h1 class="fw-black text-white mb-2 text-uppercase" style="font-size: clamp(1.8rem, 5vw, 3rem); line-height:1; letter-spacing:-1px;">
                    MAGIC: THE<br><span style="color:#d4af37;">GATHERING</span>
                </h1>
                <p class="mb-0" style="color:rgba(255,255,255,0.7); font-size:0.95rem;">
                    The world's premier trading card game. Discover timeless classics<br>
                    and the newest expansions across the multiverse.
                </p>
            </div>
            <div class="col-md-5 text-center d-none d-md-block opacity-50">
                <i class="fas fa-magic text-white" style="font-size: 8rem; filter: drop-shadow(0 0 20px rgba(255,255,255,0.2));"></i>
            </div>
        </div>
    </div>

    <?php if (!empty($matching_cards)): ?>
        <div class="mb-5">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h3 class="fw-black m-0" style="font-size: 1.25rem;">MTG MATCHING CARDS</h3>
                    <div class="text-muted small">Cards found across all planes</div>
                </div>
                <span class="badge bg-primary rounded-pill px-3 py-2 fw-bold"><?= count($matching_cards) ?> MATCHES</span>
            </div>
            
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 row-cols-xl-6 g-3">
                <?php foreach ($matching_cards as $card): ?>
                    <div class="col">
                        <div class="glass-card h-100 position-relative d-flex flex-column rounded-3 border-0 transition-hover shadow-sm overflow-hidden p-2">
                             <div class="position-relative mb-3 pt-2 text-center" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                                <?php
                                    $img_src = 'https://api.scryfall.com/cards/named?exact=' . urlencode($card->name) . '&set=' . strtolower($card->setCode) . '&format=image';
                                    if (!empty($card->custom_image)) $img_src = base_url($card->custom_image);
                                ?>
                                <a href="<?= site_url('store/magic/card/' . $card->uuid) ?>" class="d-block card-img-hover">
                                    <img src="<?= $img_src ?>" 
                                         class="img-fluid rounded-3 shadow" 
                                         style="max-height: 180px; object-fit: contain;"
                                         alt="<?= htmlspecialchars($card->name) ?>"
                                         onerror="this.src='https://static.wikia.nocookie.net/mtg/images/f/f8/Magic_card_back.jpg'">
                                </a>
                            </div>

                            <div class="card-body p-2 d-flex flex-column text-center flex-grow-1">
                                <h5 class="fw-bold mb-1 text-truncate" style="font-size: 0.85rem;" title="<?= htmlspecialchars($card->name) ?>">
                                    <a href="<?= site_url('store/magic/card/' . $card->uuid) ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($card->name) ?>
                                    </a>
                                </h5>
                                <div class="text-muted mb-3 fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px; opacity: 0.6;">
                                    <?= isset($card->rarity) ? strtoupper(htmlspecialchars($card->rarity)) : 'RARE' ?>
                                </div>

                                <div class="mt-auto">
                                    <div class="fw-black text-dark mb-2" style="font-size: 1.15rem;"><?= format_php($card->manual_price, false) ?></div>
                                    <form action="<?= site_url('Cart/add/magic/' . $card->uuid) ?>" method="POST" class="m-0">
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
            <div class="mb-4" style="font-size: 4rem; opacity: 0.15;"><i class="fas fa-scroll"></i></div>
            <h4 class="fw-black text-muted">No MTG sets found matching "<?= htmlspecialchars($query) ?>"</h4>
            <a href="<?= site_url('store/magic') ?>" class="modern-btn modern-btn-primary mt-2 px-5 fw-bold">Return to Library</a>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-black m-0" style="font-size: 1.25rem;">Browse All Expansions</h2>
            <div class="text-muted small"><?= count($all_sets) ?> set expansion cards currently active</div>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
        <?php foreach ($all_sets as $set): ?>
            <div class="col">
                <a href="<?= site_url('store/magic/set/' . $set->id) ?>" class="text-decoration-none">
                    <div class="set-card shadow-sm h-100">
                        <div class="set-logo-box">
                            <img src="https://svgs.scryfall.io/sets/<?= strtolower(htmlspecialchars($set->id)) ?>.svg" 
                                 alt="<?= htmlspecialchars($set->name_en) ?>"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="mtg-symbol-fallback flex-column align-items-center justify-content-center" style="display: none;">
                                <?= strtoupper(substr($set->id, 0, 3)) ?>
                            </div>
                        </div>

                        <div class="p-4 d-flex flex-column gap-1">
                            <div class="fw-black text-dark text-uppercase text-truncate" style="font-size: 0.9rem; letter-spacing: 0.5px;" title="<?= htmlspecialchars($set->name_en) ?>">
                                <?= htmlspecialchars($set->name_en) ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="badge rounded-pill fw-bold px-3 py-2"
                                      style="background:rgba(13,110,253,0.1); color:#0d6efd; font-size:0.65rem; letter-spacing:0.8px;">
                                    <i class="fas fa-layer-group me-1"></i><?= $set->card_count ?> CARDS
                                </span>
                                <span class="text-muted fw-bold" style="font-size:0.65rem; letter-spacing:1px; text-transform:uppercase;">
                                    View <i class="fas fa-chevron-right ms-1"></i>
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
.transition-hover:hover { transform: translateY(-7px); box-shadow: 0 .5rem 2rem rgba(0,0,0,.15) !important; }
.card-img-hover img { transition: transform 0.3s ease; }
.card-img-hover:hover img { transform: scale(1.05) translateY(-5px); }
</style>
