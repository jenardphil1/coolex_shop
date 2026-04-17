<div class="row g-0">
    <!-- Sidebar Partition -->
    <div class="col-md-3 col-lg-2 d-none d-md-block">
        <?php $this->load->view('admin/sidebar'); ?>
    </div>

    <!-- Main Content Partition -->
    <div class="col-md-9 col-lg-10 p-4 p-xl-5 min-vh-100">

        <div class="row mb-4">
    <div class="col-12 text-center text-md-left">
        <h1 class="display-4 fw-bold mb-2 m-0 text-dark"><i class="fas fa-plus-circle text-success"></i> Add Custom Merchandise</h1>
        <p class="text-muted fs-5 m-0 mb-4">Upload new keychains, apparel, or other custom merchandise to your storefront.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="glass-card p-4 p-md-5 border-0 shadow-sm" style="border-radius: 1.5rem;">
            <?= form_open_multipart('Admin/save_custom'); ?>
                
                <h4 class="fw-bold mb-4 border-bottom pb-2">Product Details</h4>
                
                <div class="form-group mb-4">
                    <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Product Name</label>
                    <input type="text" name="name" class="form-control form-control-lg shadow-sm" placeholder="e.g. Pikachu Metal Keychain" required>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group mb-4">
                        <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Existing Category</label>
                        <select name="category_existing" class="form-control shadow-sm custom-select">
                            <option value="">-- Select Existing Category --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat['category']) ?>"><?= htmlspecialchars($cat['category']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 form-group mb-4">
                        <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Or Create New Category</label>
                        <input type="text" name="category_new" class="form-control shadow-sm" placeholder="e.g. Keychains">
                        <small class="text-muted">If both are filled, the new category takes priority.</small>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Description (Optional)</label>
                    <textarea name="description" class="form-control shadow-sm" rows="3" placeholder="Additional details about the product..."></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group mb-4">
                        <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Retail Price (₱)</label>
                        <div class="input-group shadow-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white fw-bold">₱</span>
                            </div>
                            <input type="number" step="0.01" name="price" class="form-control" value="0.00" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 form-group mb-4">
                        <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Stock Quantity</label>
                        <div class="input-group shadow-sm">
                            <input type="number" name="stock" class="form-control" value="10" required>
                            <div class="input-group-append">
                                <span class="input-group-text bg-white fw-bold">units</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Product Condition</label>
                    <select name="product_condition" class="form-control shadow-sm custom-select" required>
                        <option value="Brand New" selected>Brand New (Direct from supplier/factory)</option>
                        <option value="Like New">Like New (Opened but no signs of wear)</option>
                        <option value="Lightly Used">Lightly Used (Minimal wear, no damage)</option>
                        <option value="Well Used">Well Used (Visible signs of wear/history)</option>
                    </select>
                </div>

                <h4 class="fw-bold mb-4 mt-4 border-bottom pb-2">Product Image</h4>

                <div class="form-group mb-4">
                    <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Upload Product Photo</label>
                    <div class="custom-file shadow-sm">
                        <input type="file" class="custom-file-input" id="customImgUpload" name="image" accept="image/*">
                        <label class="custom-file-label text-muted" for="customImgUpload">Choose file (jpg, png, webp)...</label>
                    </div>
                    <small class="text-muted d-block mt-2"><i class="fas fa-info-circle text-primary"></i> For best results, use a square image (e.g. 500x500).</small>
                </div>

                <div class="form-group mb-5">
                    <label class="font-weight-bold text-uppercase small text-muted letter-spacing-1">Or Use External Image URL</label>
                    <input type="url" name="image_url" class="form-control shadow-sm" placeholder="https://example.com/image.png">
                    <small class="text-muted d-block mt-1">If both are provided, the uploaded file takes priority.</small>
                </div>

                <div class="mt-4 pb-2">
                    <button type="submit" class="btn btn-success btn-lg px-5 rounded-pill shadow fw-bold w-100"><i class="fas fa-save mr-2"></i> Save Custom Merchandise</button>
                    <a href="<?= site_url('Admin/custom_inventory') ?>" class="btn btn-outline-secondary btn-lg px-5 rounded-pill mt-3 fw-bold w-100">Cancel & Go Back</a>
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
