<div class="mt-4 mb-5 pb-5">

    <?php if (!empty($card_info)): ?>
        <!-- Modern Breadcrumbs -->
        <nav aria-label="breadcrumb" class="mb-5 mt-2">
            <ol class="breadcrumb bg-transparent p-0 m-0" style="font-size: 0.9rem;">
                <li class="breadcrumb-item"><a href="<?= site_url('store') ?>" class="text-decoration-none opacity-50 text-dark">Store</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('store/onepiece') ?>" class="text-decoration-none opacity-50 text-dark">One Piece TCG</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('store/onepiece/set/' . $card_info->set_id) ?>" class="text-decoration-none opacity-50 text-dark"><?= isset($card_info->set_name) ? htmlspecialchars($card_info->set_name) : 'Set' ?></a></li>
                <li class="breadcrumb-item active text-danger fw-bold" aria-current="page"><?= htmlspecialchars($card_info->name) ?></li>
            </ol>
        </nav>

        <div class="row g-5">
            <!-- Left Side: Image Display -->
            <div class="col-md-5">
                <div class="glass-card p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                    <?php 
                        $base_img_src = (strpos($card_info->image_url, 'http') === 0) ? $card_info->image_url : base_url($card_info->image_url);
                        $active_main_image = (!empty($custom_images)) ? base_url($custom_images[0]->image_path) : $base_img_src; 
                    ?>
                    <div id="imageHoverArea" class="main-image-wrapper mb-4 w-100 p-3 animate-float" style="height: 500px; display: flex; align-items: center; justify-content: center; overflow: hidden; border-radius: 1rem; cursor: zoom-in;">
                        <img id="mainGalleryImage" src="<?= $active_main_image ?>" 
                             class="img-fluid rounded-3 shadow-lg" 
                             style="max-height: 100%; object-fit: contain; transition: transform 0.1s ease-out; pointer-events: none;" 
                             alt="<?= htmlspecialchars($card_info->name) ?>" 
                             onerror="this.src='https://en.onepiece-cardgame.com/images/common/card_back.png'">
                    </div>

                    <?php if (!empty($custom_images)): ?>
                        <div class="d-flex justify-content-center flex-wrap gap-2 mb-3 mt-auto">
                            <div class="thumbnail-item glass-card p-1 transition-hover" 
                                 onclick="document.getElementById('mainGalleryImage').src='<?= $base_img_src ?>'"
                                 style="width: 60px; height: 60px; cursor: pointer;">
                                <img src="<?= $base_img_src ?>" class="w-100 h-100 rounded object-fit-cover">
                            </div>
                            <?php foreach($custom_images as $img): ?>
                                <div class="thumbnail-item glass-card p-1 transition-hover" 
                                     onclick="document.getElementById('mainGalleryImage').src='<?= base_url($img->image_path) ?>'"
                                     style="width: 60px; height: 60px; cursor: pointer;">
                                    <img src="<?= base_url($img->image_path) ?>" class="w-100 h-100 rounded object-fit-cover">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Side: Details -->
            <div class="col-md-7">
                <div class="d-flex flex-column h-100">
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge modern-badge-outline"><?= strtoupper(htmlspecialchars($card_info->rarity)) ?></span>
                            <?php 
                                $color_class = 'bg-dark';
                                if (stripos($card_info->color, 'Red') !== false) $color_class = 'bg-danger';
                                elseif (stripos($card_info->color, 'Blue') !== false) $color_class = 'bg-primary';
                                elseif (stripos($card_info->color, 'Green') !== false) $color_class = 'bg-success';
                                elseif (stripos($card_info->color, 'Yellow') !== false) $color_class = 'bg-warning text-dark';
                            ?>
                            <span class="badge <?= $color_class ?> px-3 py-2 small fw-bold"><?= strtoupper(htmlspecialchars($card_info->color)) ?></span>
                        </div>
                        <h1 class="fw-bold italicized mb-1" style="font-size: clamp(1.4rem, 4vw, 2.2rem); line-height: 1.1; overflow-wrap: break-word;"><?= strtoupper(htmlspecialchars($card_info->name)) ?></h1>
                        <p class="text-muted h5 opacity-75"><?= htmlspecialchars($card_info->card_id) ?> | <?= htmlspecialchars($card_info->type) ?></p>
                    </div>

                    <!-- Stats Row -->
                    <div class="row g-3 mb-4">
                        <div class="col-4 col-md-3">
                            <div class="glass-card text-center p-3 h-100">
                                <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.6rem;">Cost</small>
                                <div class="h4 fw-bold m-0"><?= $card_info->cost ?? '-' ?></div>
                            </div>
                        </div>
                        <div class="col-4 col-md-3">
                            <div class="glass-card text-center p-3 h-100">
                                <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.6rem;">Power</small>
                                <div class="h4 fw-bold m-0"><?= $card_info->power ?? '-' ?></div>
                            </div>
                        </div>
                        <div class="col-4 col-md-3">
                            <div class="glass-card text-center p-3 h-100">
                                <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.6rem;">Counter</small>
                                <div class="h4 fw-bold m-0">+<?= $card_info->counter ?? '0' ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="glass-card p-4 mb-4">
                        <div class="row align-items-center">
                            <div class="col-6 border-end">
                                <small class="text-muted d-block fw-bold text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">Shop Price</small>
                                <div class="display-5 fw-bold text-dark"><?= format_php($card_info->price, false) ?></div>
                            </div>
                            <div class="col-6 ps-4">
                                <small class="text-muted d-block fw-bold text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">Availability</small>
                                <div class="d-flex align-items-center mt-2">
                                    <div class="d-inline-flex align-items-center px-3 py-2 rounded-pill bg-danger text-white fw-bold shadow-sm small">
                                        <span class="me-2 text-blink">●</span> 
                                        <?= $card_info->stock ?> IN STOCK
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-5">
                        <form action="<?= site_url('cart/add/onepiece/' . $card_info->card_id) ?>" method="POST" class="d-flex gap-3 align-items-stretch">
                            <input type="hidden" name="id" value="<?= $card_info->card_id ?>">
                            <input type="hidden" name="type" value="onepiece">
                            <div class="quantity-wrapper glass-card d-flex align-items-center px-2" style="width: 120px;">
                                <input type="number" name="qty" value="1" min="1" max="<?= $card_info->stock ?>" 
                                       class="form-control bg-transparent border-0 text-center fw-bold fs-5">
                            </div>
                            <button type="submit" class="modern-btn modern-btn-primary flex-grow-1 py-3 fs-5 fw-bold">
                                ADD TO CART <i class="ms-2 opacity-50">🛒</i>
                            </button>
                        </form>
                    </div>

                    <!-- Card Body Text -->
                    <div class="glass-card overflow-hidden mt-auto">
                        <div class="bg-dark text-white p-3 fw-bold small text-uppercase letter-spacing-1">
                            Abilities & Traits
                        </div>
                        <div class="p-4">
                            <div class="mb-3">
                                <div class="text-muted small fw-bold text-uppercase mb-1">Traits</div>
                                <div class="h6 fw-bold m-0"><?= htmlspecialchars($card_info->sub_types) ?></div>
                            </div>
                            <div class="text-muted small fw-bold text-uppercase mb-1">Effect</div>
                            <div class="fs-6 p-3 glass-card bg-light bg-opacity-50" style="white-space: pre-line;">
                                <?= htmlspecialchars($card_info->body_text) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="glass-card text-center py-5">
            <h2 class="fw-bold text-danger">🚨 CARD NOT FOUND</h2>
            <p class="text-muted">The One Piece card you are looking for does not exist in our database.</p>
            <a href="<?= site_url('store/onepiece') ?>" class="modern-btn modern-btn-primary px-5 mt-3">RETURN TO SHOP</a>
        </div>
    <?php endif; ?>
</div>

<style>
.transition-hover { transition: transform 0.2s, filter 0.2s; }
.transition-hover:hover { transform: translateY(-5px) scale(1.02); filter: drop-shadow(0px 20px 20px rgba(0,0,0,0.6)); cursor: zoom-in; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hoverArea = document.getElementById('imageHoverArea');
    const mainImg = document.getElementById('mainGalleryImage');
    
    if (hoverArea && mainImg) {
        hoverArea.addEventListener('mousemove', function(e) {
            const rect = hoverArea.getBoundingClientRect();
            const x = Math.max(0, Math.min(e.clientX - rect.left, rect.width));
            const y = Math.max(0, Math.min(e.clientY - rect.top, rect.height));
            const xPercent = (x / rect.width) * 100;
            const yPercent = (y / rect.height) * 100;
            
            mainImg.style.transformOrigin = `${xPercent}% ${yPercent}%`;
            mainImg.style.transform = 'scale(2.2)';
        });

        hoverArea.addEventListener('mouseleave', function() {
            mainImg.style.transform = 'scale(1)';
            mainImg.style.transformOrigin = 'center center';
        });
    }
});
</script>
