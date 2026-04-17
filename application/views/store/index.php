<!-- ── Stable Navigation ── -->
<div class="px-4 px-md-5 mb-4">
    <nav class="store-breadcrumb">
        <a href="<?= site_url('store') ?>">Store</a>
        <span class="sep">/</span>
        <span class="current">Pokémon TCG</span>
    </nav>
</div>

<style>
.store-breadcrumb { display: flex; align-items: center; padding: 10px 0; font-size: 0.85rem; font-weight: 600; color: #6c757d; }
.store-breadcrumb a { color: #6c757d; text-decoration: none; transition: color 0.2s; }
.store-breadcrumb a:hover { color: #dc3545; }
.store-breadcrumb .sep { margin: 0 10px; opacity: 0.4; font-weight: normal; }
.store-breadcrumb .current { color: #dc3545; font-weight: 800; }

.pokemon-hero { background: linear-gradient(135deg, #FF0000 0%, #CC0000 60%, #8B0000 100%); padding: 3rem 0 2.5rem; margin-bottom: 2.5rem; border-radius: 1.5rem; overflow: hidden; position: relative; }
.pokemon-hero::before { content: ''; position: absolute; top: -40px; right: -40px; width: 280px; height: 280px; background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%); border-radius: 50%; }
.set-card { background: #fff; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.06); transition: transform 0.25s ease, box-shadow 0.25s ease; cursor: pointer; }
.set-card:hover { transform: translateY(-8px); box-shadow: 0 24px 48px rgba(0,0,0,0.12) !important; }
.set-logo-box { height: 165px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; position: relative; overflow: hidden; padding: 20px; }
.set-logo-box img { max-height: 100px; max-width: 90%; object-fit: contain; filter: drop-shadow(0 5px 15px rgba(0,0,0,0.1)); transition: transform 0.3s ease; }
.set-card:hover .set-logo-box img { transform: scale(1.1); }
.hero-breadcrumb a { color: rgba(255,255,255,0.7) !important; text-decoration: none; font-size: 0.82rem; } 
.hero-breadcrumb a:hover { color: #fff !important; }
.hero-breadcrumb .sep { color: rgba(255,255,255,0.4); margin: 0 6px; font-size: 0.75rem; }
.hero-breadcrumb .current { color: #fff; font-size: 0.82rem; font-weight: 700; }
</style>

<div class="mb-5 pb-3">

    <!-- ── Hero Banner ── -->
    <div class="pokemon-hero px-4 px-md-5 mb-5">
        <div class="row align-items-center g-4">
            <div class="col-md-7">
                <div class="badge rounded-pill mb-3 px-3 py-2 fw-bold" style="background:rgba(255,255,255,0.2); color:#fff; font-size:0.7rem; letter-spacing:1px;">
                    <i class="fas fa-bolt me-1"></i> GOTTA CATCH 'EM ALL
                </div>
                <h1 class="fw-black text-white mb-2" style="font-size: clamp(1.8rem, 5vw, 3rem); line-height:1.1;">
                    POKÉMON<br><span style="color:#FFCB05; -webkit-text-stroke: 1px #3B4CCA;">COLLECTION</span>
                </h1>
                <p class="mb-0" style="color:rgba(255,255,255,0.8); font-size:0.95rem;">
                    Browse through our extensive library of Pokémon TCG sets.<br>
                    From vintage classics to the latest expansions.
                </p>
            </div>
            <div class="col-md-5 text-center d-none d-md-block">
                <img src="https://upload.wikimedia.org/wikipedia/commons/9/98/International_Pok%C3%A9mon_logo.svg" style="width: 280px; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3));">
            </div>
        </div>
    </div>

    <?php if (!empty($matching_cards)): ?>
        <div class="mb-5">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h3 class="fw-black m-0" style="font-size: 1.25rem;">MATCHING CARDS</h3>
                    <div class="text-muted small">Cards found matching your search</div>
                </div>
                <span class="badge bg-danger rounded-pill px-3 py-2 fw-bold"><?= count($matching_cards) ?> MATCHES</span>
            </div>
            
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 row-cols-xl-6 g-3">
                <?php foreach ($matching_cards as $card): ?>
                    <div class="col">
                        <div class="glass-card h-100 position-relative d-flex flex-column rounded-3 border-0 transition-hover shadow-sm overflow-hidden p-2">
                             <div class="position-relative mb-3 pt-2 text-center">
                                <?php
                                    $img_src = 'https://images.pokemontcg.io/' . str_replace('-', '/', $card->id) . '.png';
                                    if (!empty($card->custom_image)) $img_src = base_url($card->custom_image);
                                    elseif (isset($card->image) && $card->image != '') {
                                        if (strpos($card->image, 'tcgdex.net') !== false) $img_src = $card->image . '/high.webp';
                                        elseif (strpos($card->image, 'http') === 0) $img_src = $card->image;
                                        else $img_src = base_url('assets/images/' . $card->image);
                                    }
                                ?>
                                <a href="<?= site_url('store/pokemon/card/' . $card->id) ?>" class="d-block card-img-hover">
                                    <img src="<?= $img_src ?>" 
                                         class="img-fluid rounded-3 shadow" 
                                         style="max-height: 180px; object-fit: contain;"
                                         alt="<?= htmlspecialchars($card->name_en) ?>"
                                         onerror="this.src='https://tcg.pokemon.com/assets/img/global/tcg-card-back-2x.jpg'">
                                </a>
                            </div>

                            <div class="card-body p-2 d-flex flex-column text-center flex-grow-1">
                                <h5 class="fw-bold mb-1 text-truncate" style="font-size: 0.85rem;" title="<?= htmlspecialchars($card->name_en) ?>">
                                    <a href="<?= site_url('store/pokemon/card/' . $card->id) ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($card->name_en) ?>
                                    </a>
                                </h5>
                                <div class="text-muted mb-3 fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px; opacity: 0.6;">
                                    <?= isset($card->rarity) ? strtoupper(htmlspecialchars($card->rarity)) : 'COMMON' ?>
                                </div>

                                <div class="mt-auto">
                                    <div class="fw-black text-dark mb-2" style="font-size: 1.1rem;"><?= format_php($card->manual_price, false) ?></div>
                                    <form action="<?= site_url('Cart/add/pokemon/' . $card->id) ?>" method="POST" class="m-0">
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
        
        <div class="d-flex align-items-center mb-4 border-bottom pb-3 mt-5">
            <h3 class="fw-black m-0" style="font-size: 1.25rem;">MATCHING SETS</h3>
        </div>
    <?php endif; ?>

    <?php if (empty($all_sets) && empty($matching_cards)): ?>
        <div class="text-center py-5">
            <div class="mb-4" style="font-size: 4rem; opacity: 0.15;"><i class="fas fa-search"></i></div>
            <h4 class="fw-black text-muted">No results matching "<?= htmlspecialchars($query) ?>"</h4>
            <a href="<?= site_url('store/pokemon') ?>" class="modern-btn modern-btn-primary mt-2 px-5 fw-bold">Clear Filters</a>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-black m-0" style="font-size: 1.2rem;">Browse All Sets</h2>
            <div class="text-muted small"><?= count($all_sets) ?> expansion sets available</div>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
        <?php foreach ($all_sets as $set): ?>
            <div class="col">
                <a href="<?= site_url('store/pokemon/set/' . $set->id) ?>" class="text-decoration-none">
                    <div class="set-card shadow-sm h-100">
                        <div class="set-logo-box">
                            <img src="https://images.pokemontcg.io/<?= htmlspecialchars($set->id) ?>/logo.png" 
                                 alt="<?= htmlspecialchars($set->name_en) ?>"
                                 onerror="this.src='https://assets.tcgdex.net/en/base/<?= htmlspecialchars($set->id) ?>/logo.webp'">
                        </div>

                        <div class="p-3 d-flex flex-column gap-1">
                            <div class="fw-black text-dark text-uppercase text-truncate" style="font-size: 0.9rem; letter-spacing: 0.5px;" title="<?= htmlspecialchars($set->name_en) ?>">
                                <?= htmlspecialchars($set->name_en) ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <span class="badge rounded-pill fw-bold px-3 py-2"
                                      style="background:rgba(220,53,69,0.1); color:#dc3545; font-size:0.65rem; letter-spacing:0.5px;">
                                    <i class="fas fa-clone me-1"></i><?= $set->card_count ?> CARDS
                                </span>
                                <span class="text-muted fw-bold" style="font-size:0.65rem; letter-spacing:1px; text-transform:uppercase;">
                                    Explore <i class="fas fa-arrow-right ms-1"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</style>