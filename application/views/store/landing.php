<div class="mt-4 pb-5 container">
    
    <!-- SECTION: BEST SELLERS (Simple 6-Column Grid) -->
    <div class="mb-5">
        <div>
            <h6 class="section-title text-uppercase opacity-50 fw-bold" style="font-size: 0.7rem; letter-spacing: 2px;">Featured Products</h6>
            <h2 class="fw-black mb-4 mt-1">Check out these hot products</h2>
        </div>
        
        <div class="row g-4">
            <?php if(!empty($featured_cards)): ?>
                <?php foreach($featured_cards as $card): ?>
                    <?php 
                        $view_method = 'view_card'; 
                        if ($card->type == 'magic') $view_method = 'view_mtg_card';
                        if ($card->type == 'lorcana') $view_method = 'view_lorcana_card';
                        if ($card->type == 'onepiece') $view_method = 'view_onepiece_card';
                    ?>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <a href="<?= site_url('store/' . $view_method . '/' . $card->card_id) ?>" class="text-decoration-none">
                            <div class="featured-product-card h-100 shadow-sm border-0">
                                <div class="text-center mb-3">
                                    <img src="<?= $card->image_url ?>" class="featured-product-img img-fluid" style="max-height: 180px; width: auto;" alt="<?= $card->name ?>">
                                </div>
                                <div class="featured-product-title small fw-bold text-dark text-truncate"><?= $card->name ?></div>
                                <div class="text-uppercase text-danger fw-bold" style="font-size: 0.65rem;"><?= $card->type ?>: <?= $card->set_name ?></div>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="fw-bold text-dark"><?= format_php($card->price, false) ?></span>
                                    <span class="badge bg-light text-dark fw-normal border" style="font-size: 0.6rem;">In Stock</span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5 glass-panel">
                    <p class="text-muted mb-0">No featured products found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <hr class="my-5 opacity-10">

    <!-- SECTION: CATEGORY BOXES -->
    <div class="row g-4 mb-5">
        <!-- Magic: The Gathering -->
        <div class="col-md-6">
            <a href="<?= site_url('store/magic') ?>" class="text-decoration-none">
                <div class="category-banner text-center shadow-lg" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=800'); background-size: cover; background-position: center; justify-content: center;">
                    <div class="category-banner-content text-white">
                        <span class="category-banner-tag">Magic: The Gathering</span>
                        <h3 class="category-banner-title h2 text-white">The Biggest Price Spikes</h3>
                        <div class="category-banner-button">Read Now</div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Disney Lorcana -->
        <div class="col-md-6">
            <a href="<?= site_url('store/lorcana') ?>" class="text-decoration-none">
                <div class="category-banner text-center shadow-lg" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1618336753974-aae8e04506aa?q=80&w=800'); background-size: cover; background-position: center; justify-content: center;">
                    <div class="category-banner-content text-white">
                        <span class="category-banner-tag">Disney Lorcana</span>
                        <h3 class="category-banner-title h2 text-white">Most Expensive Cards</h3>
                        <div class="category-banner-button">Read Now</div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Pokemon TCG -->
        <div class="col-md-6">
            <a href="<?= site_url('store/pokemon') ?>" class="text-decoration-none">
                <div class="category-banner text-center shadow-lg" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1613771404721-1f92d799e49f?q=80&w=1200'); background-size: cover; background-position: center; justify-content: center;">
                    <div class="category-banner-content text-white">
                        <span class="category-banner-tag">Pokemon TCG</span>
                        <h3 class="category-banner-title h2 text-white">Collect Legendaries</h3>
                        <div class="category-banner-button">Shop Now</div>
                    </div>
                </div>
            </a>
        </div>

        <!-- One Piece -->
        <div class="col-md-6">
            <a href="<?= site_url('store/onepiece') ?>" class="text-decoration-none">
                <div class="category-banner text-center shadow-lg" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1608889175123-8ee362201f81?q=80&w=800'); background-size: cover; background-position: center; justify-content: center;">
                    <div class="category-banner-content text-white">
                        <span class="category-banner-tag">One Piece TCG</span>
                        <h3 class="category-banner-title h2 text-white">Grand Line Treasures</h3>
                        <div class="category-banner-button">Buy Now</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

</div>
