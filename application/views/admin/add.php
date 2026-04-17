<div class="row g-0">
    <!-- Sidebar Partition -->
    <div class="col-md-3 col-lg-2 d-none d-md-block">
        <?php $this->load->view('admin/sidebar'); ?>
    </div>

    <!-- Main Content Partition -->
    <div class="col-md-9 col-lg-10 p-4 p-xl-5 bg-light min-vh-100">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold m-0"><i class="fas fa-plus-circle text-danger"></i> Add New Product</h1>
            <a href="<?= site_url('Admin') ?>" class="btn btn-outline-secondary rounded-pill fw-bold px-4">
                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-8">
                <!-- Premium Glassmorphism Form Card -->
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden" style="background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-4 text-dark border-bottom pb-3">Product Specifications</h4>
                        
                        <?= form_open_multipart('Admin/save_product', ['id' => 'addProductForm']); ?>

                        <!-- 1. Category Selection -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">TCG Category</label>
                            <div class="d-flex gap-3">
                                <div class="flex-fill">
                                    <input type="radio" class="btn-check" name="category" id="cat_pokemon" value="pokemon" checked>
                                    <label class="btn btn-outline-primary w-100 fw-bold rounded-3 py-2" for="cat_pokemon">Pokémon</label>
                                </div>
                                <div class="flex-fill">
                                    <input type="radio" class="btn-check" name="category" id="cat_mtg" value="magic">
                                    <label class="btn btn-outline-danger w-100 fw-bold rounded-3 py-2" for="cat_mtg">Magic (MTG)</label>
                                </div>
                                <div class="flex-fill">
                                    <input type="radio" class="btn-check" name="category" id="cat_lorcana" value="lorcana">
                                    <label class="btn btn-outline-purple w-100 fw-bold rounded-3 py-2" for="cat_lorcana" style="border-color: #a855f7; color: #a855f7;">Lorcana</label>
                                </div>
                                <div class="flex-fill">
                                    <input type="radio" class="btn-check" name="category" id="cat_onepiece" value="onepiece">
                                    <label class="btn btn-outline-warning w-100 fw-bold rounded-3 py-2" for="cat_onepiece">One Piece</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4">
                            <!-- 2. Set Selection (Dynamic) -->
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-muted small text-uppercase">Expansion / Set</label>
                                
                                <!-- Pokemon Sets -->
                                <select name="set_id" id="set_pokemon" class="form-select rounded-3 shadow-sm border-0 p-3 js-set-select">
                                    <option value="">Select Pokemon Set...</option>
                                    <?php foreach ($pokemon_sets as $set): ?>
                                        <option value="<?= $set->id ?>"><?= htmlspecialchars($set->name_en) ?></option>
                                    <?php endforeach; ?>
                                </select>

                                <!-- Magic Sets -->
                                <select name="set_id" id="set_magic" class="form-select rounded-3 shadow-sm border-0 p-3 js-set-select d-none" disabled>
                                    <option value="">Select Magic Set...</option>
                                    <?php foreach ($mtg_sets as $set): ?>
                                        <option value="<?= $set->id ?>"><?= htmlspecialchars($set->name_en) ?></option>
                                    <?php endforeach; ?>
                                </select>

                                <!-- Lorcana Sets -->
                                <select name="set_id" id="set_lorcana" class="form-select rounded-3 shadow-sm border-0 p-3 js-set-select d-none" disabled>
                                    <option value="">Select Lorcana Set...</option>
                                    <?php foreach ($lorcana_sets as $set): ?>
                                        <option value="<?= $set->id ?>"><?= htmlspecialchars($set->name) ?></option>
                                    <?php endforeach; ?>
                                </select>

                                <!-- One Piece Sets -->
                                <select name="set_id" id="set_onepiece" class="form-select rounded-3 shadow-sm border-0 p-3 js-set-select d-none" disabled>
                                    <option value="">Select One Piece Set...</option>
                                    <?php foreach ($onepiece_sets as $set): ?>
                                        <option value="<?= $set->id ?>"><?= htmlspecialchars($set->name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- 3. Name & ID -->
                            <div class="col-md-8">
                                <label class="form-label fw-bold text-muted small text-uppercase">Product Name</label>
                                <input type="text" name="name" class="form-control rounded-3 shadow-sm border-0 p-3" placeholder="e.g. Charizard GX / Elsa - Snow Queen" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-muted small text-uppercase">Numeric ID / SKU</label>
                                <input type="text" name="card_id" class="form-control rounded-3 shadow-sm border-0 p-3" placeholder="e.g. swsh3-123" required>
                            </div>

                            <!-- 4. Price & Stock -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase">Market Price (PHP/USD)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-success text-white border-0 rounded-start-3 fw-bold">₱</span>
                                    <input type="number" step="0.01" name="price" class="form-control rounded-end-3 shadow-sm border-0 p-3" placeholder="0.00" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase">Initial Stock</label>
                                <input type="number" name="stock" class="form-control rounded-3 shadow-sm border-0 p-3" placeholder="0" required>
                            </div>

                            <!-- 5. Category-Specific Extras -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase">Rarity</label>
                                <input type="text" name="rarity" class="form-control rounded-3 shadow-sm border-0 p-3" placeholder="e.g. Super Rare">
                            </div>

                            <div class="col-md-6 d-none" id="color_field">
                                <label class="form-label fw-bold text-muted small text-uppercase">Ink Color / Attribute</label>
                                <select name="color" class="form-select rounded-3 shadow-sm border-0 p-3">
                                    <option value="">N/A</option>
                                    <option value="Ruby">Ruby</option>
                                    <option value="Sapphire">Sapphire</option>
                                    <option value="Emerald">Emerald</option>
                                    <option value="Amber">Amber</option>
                                    <option value="Amethyst">Amethyst</option>
                                    <option value="Steel">Steel</option>
                                    <option value="Red">Red</option>
                                    <option value="Blue">Blue</option>
                                    <option value="Green">Green</option>
                                    <option value="Black">Black</option>
                                    <option value="Yellow">Yellow</option>
                                    <option value="Purple">Purple</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-4 mt-2">
                            <div class="col-12">
                                <label class="form-label fw-bold text-muted small text-uppercase">Product Image File</label>
                                <div class="input-group">
                                    <label class="input-group-text bg-light border-0 rounded-start-3 cursor-pointer" for="product_image">
                                        <i class="fas fa-upload text-danger"></i>
                                    </label>
                                    <input type="file" name="product_image" id="product_image" class="form-control rounded-end-3 shadow-sm border-0 p-3" accept="image/*">
                                </div>
                                <div class="form-text text-muted small mt-1">Upload a high-quality photo of the card. Local files take precedence over URLs.</div>
                            </div>
                            
                            <!-- Optional Fallback / URL -->
                            <div class="col-12 mt-3">
                                <label class="form-label fw-bold text-muted small text-uppercase opacity-50">Or External Image URL</label>
                                <input type="url" name="image_url" class="form-control rounded-3 shadow-sm border-0 p-2 opacity-75" placeholder="https://example.com/image.png">
                            </div>

                            <!-- Image Preview Area -->
                            <div id="image_preview_container" class="col-12 mt-4 d-none">
                                <div class="p-3 border-0 rounded-4 shadow-sm text-center" style="background: rgba(0,0,0,0.03);">
                                    <img id="image_preview_img" src="#" alt="Preview" class="img-fluid rounded-3 shadow" style="max-height: 250px; object-fit: contain;">
                                    <div class="mt-2 fw-bold text-muted small text-uppercase">Selection Preview</div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5 opacity-10">

                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn btn-danger btn-lg flex-grow-1 rounded-pill fw-bold shadow">
                                ✨ Add Product
                            </button>
                            <button type="reset" class="btn btn-outline-secondary btn-lg rounded-pill fw-bold">
                                Clear
                            </button>
                        </div>

                        <?= form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.btn-outline-purple { border-color: #a855f7; color: #a855f7; }
.btn-outline-purple:hover, .btn-check:checked + .btn-outline-purple { background-color: #a855f7; color: #fff; }

.form-select, .form-control { background-color: #f8f9fa; }
.form-select:focus, .form-control:focus { background-color: #fff; box-shadow: 0 0 0 0.25rem rgba(229, 57, 53, 0.1); border-color: #e53935; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const radios = document.querySelectorAll('input[name="category"]');
    const setSelects = document.querySelectorAll('.js-set-select');
    const colorField = document.getElementById('color_field');

    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            const val = this.value;
            
            // Hide all set selects and disable them so they don't submit
            setSelects.forEach(sel => {
                sel.classList.add('d-none');
                sel.disabled = true;
                sel.name = ''; // Prevent collision
            });

            // Show and enable the correct one
            const target = document.getElementById('set_' + val);
            if (target) {
                target.classList.remove('d-none');
                target.disabled = false;
                target.name = 'set_id';
            }

            // Show/Hide color field for Lorcana/OnePiece
            if (val === 'lorcana' || val === 'onepiece') {
                colorField.classList.remove('d-none');
            } else {
                colorField.classList.add('d-none');
            }
        });
    });

    // 4. Image Preview Handler
    const imageInput = document.getElementById('product_image');
    const previewContainer = document.getElementById('image_preview_container');
    const previewImg = document.getElementById('image_preview_img');

    if (imageInput) {
        imageInput.addEventListener('change', function() {
            const [file] = this.files;
            if (file) {
                previewImg.src = URL.createObjectURL(file);
                previewContainer.classList.remove('d-none');
            } else {
                previewContainer.classList.add('d-none');
            }
        });
    }
});
</script>