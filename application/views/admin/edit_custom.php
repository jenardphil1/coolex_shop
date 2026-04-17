<div class="row g-0">
    <!-- Sidebar Partition -->
    <div class="col-md-3 col-lg-2 d-none d-md-block">
        <?php $this->load->view('admin/sidebar'); ?>
    </div>

    <!-- Main Content Partition -->
    <div class="col-md-9 col-lg-10 p-4 p-xl-5 min-vh-100">

        <div class="row mb-4">
    <div class="col-12 text-center text-md-left">
        <h1 class="display-4 fw-bold mb-2 m-0 text-dark"><i class="fas fa-edit text-primary"></i> Edit Merchandise</h1>
        <p class="text-muted fs-5 m-0 mb-4">Modify the details of "<?= htmlspecialchars($product->name) ?>" in your catalog.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="glass-card p-4 p-md-5 border-0 shadow-sm" style="border-radius: 1.5rem;">
            <?= form_open_multipart('Admin/update_custom'); ?>
                <input type="hidden" name="id" value="<?= $product->id ?>">
                <input type="hidden" name="existing_image" value="<?= $product->image_url ?>">
                
                <h4 class="fw-bold mb-4 border-bottom pb-2">Product Details</h4>
                
                <div class="form-group mb-4">
                    <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Product Name</label>
                    <input type="text" name="name" class="form-control form-control-lg shadow-sm" value="<?= htmlspecialchars($product->name) ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group mb-4">
                        <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Existing Category</label>
                        <select name="category_existing" class="form-control shadow-sm custom-select">
                            <option value="">-- Select Existing Category --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat['category']) ?>" <?= ($product->category == $cat['category']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['category']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 form-group mb-4">
                        <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Change Category (Optional)</label>
                        <input type="text" name="category_new" class="form-control shadow-sm" placeholder="OR type a new name here">
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Description (Optional)</label>
                    <textarea name="description" class="form-control shadow-sm" rows="3"><?= htmlspecialchars($product->description) ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group mb-4">
                        <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Retail Price (₱)</label>
                        <div class="input-group shadow-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white fw-bold">₱</span>
                            </div>
                            <input type="number" step="0.01" name="price" class="form-control" value="<?= $product->price ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 form-group mb-4">
                        <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Stock Quantity</label>
                        <div class="input-group shadow-sm">
                            <input type="number" name="stock" class="form-control" value="<?= $product->stock ?>" required>
                            <div class="input-group-append">
                                <span class="input-group-text bg-white fw-bold">units</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Product Condition</label>
                    <select name="product_condition" class="form-control shadow-sm custom-select" required>
                        <option value="Brand New" <?= ($product->product_condition == 'Brand New') ? 'selected' : '' ?>>Brand New (Direct from supplier/factory)</option>
                        <option value="Like New" <?= ($product->product_condition == 'Like New') ? 'selected' : '' ?>>Like New (Opened but no signs of wear)</option>
                        <option value="Lightly Used" <?= ($product->product_condition == 'Lightly Used') ? 'selected' : '' ?>>Lightly Used (Minimal wear, no damage)</option>
                        <option value="Well Used" <?= ($product->product_condition == 'Well Used') ? 'selected' : '' ?>>Well Used (Visible signs of wear/history)</option>
                    </select>
                </div>

                <h4 class="fw-bold mb-4 mt-4 border-bottom pb-2">Product Image</h4>

                <div class="row align-items-center mb-4">
                    <div class="col-md-3">
                        <?php $img = !empty($product->image_url) ? (strpos($product->image_url, 'http') === 0 ? $product->image_url : base_url($product->image_url)) : 'https://placehold.co/200x200?text=No+Photo'; ?>
                        <div class="glass-card p-2 text-center" style="border-radius: 1rem;">
                            <img src="<?= $img ?>" class="img-fluid rounded shadow-sm" style="max-height: 120px;">
                        </div>
                    </div>
                    <div class="col-md-9 mt-3 mt-md-0">
                        <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Replace Current Photo</label>
                        <div class="custom-file shadow-sm">
                            <input type="file" class="custom-file-input" id="customImgUpload" name="image" accept="image/*">
                            <label class="custom-file-label text-muted" for="customImgUpload">Choose NEW file (jpg, png, webp)...</label>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-5">
                    <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Or Use External Image URL Instead</label>
                    <input type="url" name="image_url" class="form-control shadow-sm" placeholder="https://example.com/image.png" value="<?= (strpos($product->image_url, 'http') === 0) ? htmlspecialchars($product->image_url) : '' ?>">
                    <small class="text-muted d-block mt-1">Leave empty to keep your existing photo.</small>
                </div>

                <div class="mt-4 pb-2">
                    <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow fw-bold w-100"><i class="fas fa-check-circle mr-2"></i> Update Product Catalog</button>
                    <a href="<?= site_url('Admin/custom_inventory') ?>" class="btn btn-outline-secondary btn-lg px-5 rounded-pill mt-3 fw-bold w-100">Cancel Changes</a>
                </div>

            <?= form_close(); ?>
        </div>
    </div>
</div>

<script>
// Make the custom file input show the selected filename
$(document).ready(function() {
    $('.custom-file-input').on('change', function() { 
        let fileName = $(this).val().split('\\').pop(); 
        $(this).next('.custom-file-label').addClass("selected").html(fileName); 
    });
});
</script>
    </div>
</div>
