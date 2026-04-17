<!-- ── Stable Navigation ── -->
<div class="px-4 px-md-5 mb-4">
    <nav class="store-breadcrumb">
        <a href="<?= site_url('store') ?>">Store</a>
        <span class="sep">/</span>
        <a href="<?= site_url('store/pokemon') ?>">Pokémon TCG</a>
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

.pokemon-set-header { background: linear-gradient(135deg, #FF0000 0%, #CC0000 60%, #8B0000 100%); border-radius: 1.5rem; padding: 3rem; margin-bottom: 2.5rem; color: #fff; position: relative; overflow: hidden; }
.pokemon-set-header::before { content: ''; position: absolute; top: -40px; right: -40px; width: 220px; height: 220px; background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%); border-radius: 50%; }

.modern-card { background: #fff; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.06); transition: transform 0.25s ease, box-shadow 0.25s ease; position: relative; }
.modern-card:hover { transform: translateY(-10px); box-shadow: 0 24px 48px rgba(0,0,0,0.12) !important; z-index: 10; }

.card-media-box { height: 260px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; position: relative; overflow: hidden; padding: 25px; }
.card-media-box img { max-height: 100%; transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); filter: drop-shadow(0 8px 15px rgba(0,0,0,0.15)); }
.modern-card:hover .card-media-box img { transform: scale(1.12); }

.card-info-area { padding: 1.25rem; display: flex; flex-column; gap: 10px; }
.card-title-link { font-size: 0.82rem; font-weight: 900; color: #1a1a2e; text-transform: uppercase; letter-spacing: 0.4px; text-decoration: none; transition: color 0.2s; }
.card-title-link:hover { color: #dc3545; }

.rarity-pill { display: inline-block; background: rgba(220,53,69,0.1); color: #dc3545; font-size: 0.62rem; font-weight: 800; padding: 4px 12px; border-radius: 50px; letter-spacing: 1px; }

.price-strip { display: flex; justify-content: space-between; align-items: flex-end; margin-top: auto; padding-top: 15px; border-top: 1px solid rgba(0,0,0,0.04); }
.price-strip .label { font-size: 0.55rem; font-weight: 800; color: #adb5bd; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 2px; }
.price-strip .value { font-size: 1.15rem; font-weight: 900; color: #1a1a2e; line-height: 1; }

.btn-quick-add { background: #dc3545; color: #fff; border: none; width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; transition: all 0.2s; box-shadow: 0 4px 10px rgba(220,53,69,0.2); }
.btn-quick-add:hover { background: #1a1a2e; transform: scale(1.1); box-shadow: 0 6px 15px rgba(26,26,46,0.25); }
</style>

<div class="mb-5 pb-3">

    <!-- ── Set Header ── -->
    <div class="pokemon-set-header px-4 px-md-5">
        <div class="d-flex justify-content-between align-items-center" style="position: relative; z-index: 5;">
            <div>
                <div class="badge rounded-pill mb-3 px-3 py-2 fw-bold" style="background:rgba(255,255,255,0.2); color:#fff; font-size:0.7rem; letter-spacing:1px;">
                    <i class="fas fa-layer-group me-1"></i> POKÉMON EXPANSION
                </div>
                <h1 class="fw-black text-white mb-2 text-uppercase" style="font-size: clamp(1.8rem, 5vw, 2.8rem); line-height: 1.1;">
                    <?= isset($set_info) ? htmlspecialchars($set_info->name_en) : 'SET CARDS' ?>
                </h1>
                <p class="mb-0 text-white-50" style="font-size: 0.95rem;">
                    Browse <?= count($all_cards) ?> unique holographic and regular cards from this set.
                </p>
            </div>
            <a href="<?= site_url('store/pokemon') ?>" class="btn rounded-pill fw-bold px-4 d-none d-md-inline-flex align-items-center gap-2"
               style="background:#fff; color:#dc3545; box-shadow: 0 10px 20px rgba(0,0,0,0.1); font-size:0.85rem; border: none;">
                <i class="fas fa-th-large"></i> All Sets
            </a>
        </div>
    </div>

    <?php if (!empty($all_cards)): ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4 mt-2">
            <?php foreach ($all_cards as $card): ?>
                <?php
                $img_src = 'https://images.pokemontcg.io/' . str_replace('-', '/', $card->id) . '.png';
                if (isset($card->image) && $card->image != '') {
                    if (strpos($card->image, 'tcgdex.net') !== false) {
                        $img_src = $card->image . '/high.webp';
                    } elseif (strpos($card->image, 'http') === 0) {
                        $img_src = $card->image;
                    } else {
                        $img_src = base_url('assets/images/' . $card->image);
                    }
                }
                ?>
                <div class="col">
                    <div class="modern-card h-100 d-flex flex-column shadow-sm">
                        <!-- Image Area -->
                        <a href="<?= site_url('store/pokemon/card/' . $card->id) ?>" class="card-media-box text-decoration-none">
                            <img src="<?= $img_src ?>" 
                                 class="img-fluid"
                                 alt="<?= htmlspecialchars($card->name_en) ?>"
                                 onerror="this.src='https://tcg.pokemon.com/assets/img/global/tcg-card-back-2x.jpg'">
                        </a>

                        <!-- Info Area -->
                        <div class="card-info-area d-flex flex-column flex-grow-1">
                            <div class="mb-2">
                                <span class="rarity-pill">
                                    <?= isset($card->rarity) ? strtoupper(htmlspecialchars($card->rarity)) : 'COMMON' ?>
                                </span>
                            </div>
                            
                            <a href="<?= site_url('store/pokemon/card/' . $card->id) ?>" class="card-title-link text-truncate mb-3" title="<?= htmlspecialchars($card->name_en) ?>">
                                <?= htmlspecialchars($card->name_en) ?>
                            </a>

                            <div class="price-strip">
                                <div>
                                    <div class="label">Shop Price</div>
                                    <div class="value"><?= format_php(isset($card->manual_price) && $card->manual_price > 0 ? $card->manual_price : 0, false) ?></div>
                                </div>
                                <form action="<?= site_url('Cart/add/pokemon/' . $card->id) ?>" method="POST" class="m-0">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="btn-quick-add" title="Add to Cart">
                                        <i class="fas fa-plus"></i>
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
            <h4 class="fw-black text-muted text-uppercase">No cards found in this set.</h4>
            <a href="<?= site_url('store/pokemon') ?>" class="modern-btn modern-btn-primary mt-3 px-5 fw-bold">Back to Sets</a>
        </div>
    <?php endif; ?>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const containers = document.querySelectorAll('.live-price-container');
    if (containers.length === 0) return;

    const batchSize = 5;
    const fetchCardPrice = async (container) => {
        const cardId = container.getAttribute('data-id');
        try {
            const response = await fetch(`https://api.tcgdex.net/v2/en/cards/${cardId}`);
            const data = await response.json();
            
            let price = null;
            let currency = '$';

            if (data.pricing) {
                if (data.pricing.tcgplayer) {
                    const tcg = data.pricing.tcgplayer;
                    const v = ['normal', 'holofoil', 'reverse-holofoil', '1stEditionHolofoil', '1stEditionNormal'].find(x => tcg[x] && tcg[x].marketPrice);
                    if (v) price = tcg[v].marketPrice;
                }
                if (price === null && data.pricing.cardmarket) {
                    const cm = data.pricing.cardmarket;
                    price = cm.trend || cm.avg || null;
                }
            }
            
            if (price !== null) {
                const phpPrice = price * 56.00;
                container.querySelector('.lp-value').innerText = `₱${phpPrice.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
            } else {
                container.querySelector('.lp-value').innerText = 'N/A';
            }
        } catch (err) {
            container.querySelector('.lp-value').innerText = 'N/A';
        }
    };

    const processBatches = async () => {
        const containerArray = Array.from(containers);
        for (let i = 0; i < containerArray.length; i += batchSize) {
            const batch = containerArray.slice(i, i + batchSize);
            await Promise.all(batch.map(fetchCardPrice));
            await new Promise(resolve => setTimeout(resolve, 200));
        }
    };

    processBatches();
});
</script>