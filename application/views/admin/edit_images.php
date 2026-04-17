<div class="row g-0">
    <!-- Sidebar Partition -->
    <div class="col-md-3 col-lg-2 d-none d-md-block">
        <?php $this->load->view('admin/sidebar'); ?>
    </div>

    <!-- Main Content Partition -->
    <div class="col-md-9 col-lg-10 p-4 p-xl-5 min-vh-100">

<div class="mt-4 pb-5">

    <div class="mb-4">
        <a href="javascript:history.back()" class="btn btn-outline-secondary fw-bold shadow-sm">&larr; Back to Shop Admin</a>
    </div>

    <!-- Alert System        <!-- Global notifications handled in header.php -->
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger fw-bold text-center shadow-sm">
            🚨 <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Title Dashboard -->
    <div class="card shadow border-0 mb-5">
        <div class="card-header bg-dark text-white p-4 text-center">
            <span class="badge bg-secondary mb-2 fs-6 pb-2">Photo Upload Editor</span>
            <h1 class="display-5 fw-bold mb-0 text-warning"><?= htmlspecialchars($card->name_en) ?></h1>
            <p class="mb-0 mt-2">Card ID: <?= htmlspecialchars($card->id) ?></p>
        </div>
        
        <!-- Upload Form Zone -->
        <div class="card-body bg-light p-5 text-center">
            <h3 class="fw-bold text-dark mb-4">Select Photos from your Computer</h3>
            
            <!-- multipart/form-data IS ABSOLUTELY REQUIRED OR FILE UPLOADS CRASH IMMEDIATELY! -->
            <form action="<?= site_url('Admin/upload_images_action') ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="card_id" value="<?= htmlspecialchars($card->id) ?>">
                <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
                
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="input-group input-group-lg shadow-sm">
                            <input type="file" name="userfile[]" class="form-control" multiple="multiple" accept="image/png, image/jpeg, image/webp" required>
                            <button class="btn btn-primary fw-bold" type="submit" id="inputGroupFileAddon04">Upload Images ☁️</button>
                        </div>
                        <small class="text-muted mt-3 d-block">You can select <b>multiple files</b> at the exact same time! (Max 10MB per image)</small>
                    </div>
                </div>
            </form>
        </div>
        </div>
    </div>


    <!-- Active Image Gallery Tracker -->
    <h2 class="text-center fw-bold mb-4">Current Image Gallery</h2>
    <hr class="mb-5 border-4 border-warning rounded" style="width: 100px; margin: 0 auto; opacity: 1;">

    <?php if (!empty($images)): ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
            <?php foreach ($images as $img): ?>
                <div class="col">
                    <div class="card h-100 shadow border-0">
                        <!-- We fetch the image natively from the assets/uploads link stored in DB -->
                        <div class="bg-light p-3 text-center rounded-top" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                            <img src="<?= base_url($img->image_path) ?>" class="img-fluid rounded shadow-sm" style="max-height: 100%; object-fit: contain;">
                        </div>
                        
                        <div class="card-body text-center bg-white border-top">
                            <h6 class="text-muted small mb-3 text-truncate"><?= htmlspecialchars(basename($img->image_path)) ?></h6>
                            <a href="<?= site_url('Admin/delete_image_action/' . $img->id . '/' . $category) ?>" 
                               class="btn btn-danger shadow fw-bold w-100" 
                               onclick="return confirm('Are you sure you want to permanently delete this photo from the Web Server?');">
                               🗑️ Trash Photo
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-secondary text-center shadow-sm py-5">
            <h4 class="fw-bold">No custom photos physically uploaded yet!</h4>
            <p class="mb-0">Use the blue uploader box above to assign the first photo to this trading card.</p>
        </div>
    <?php endif; ?>

</div>

    </div>
</div>
