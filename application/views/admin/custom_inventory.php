<div class="row g-0">
    <!-- Sidebar Partition -->
    <div class="col-md-3 col-lg-2 d-none d-md-block">
        <?php $this->load->view('admin/sidebar'); ?>
    </div>

    <!-- Main Content Partition -->
    <div class="col-md-9 col-lg-10 p-4 p-xl-5 min-vh-100">

        <div class="row mb-4">
    <div class="col-12 text-center text-md-left d-flex flex-column flex-md-row justify-content-between align-items-center">
        <div>
            <h1 class="display-4 fw-bold mb-2 m-0 text-dark"><i class="fas fa-boxes text-danger"></i> Custom Inventory</h1>
            <p class="text-muted fs-5 m-0 mb-4 mb-md-0">Manage keychains, apparel, accessories, and other non-TCG merchandise.</p>
        </div>
        <a href="<?= site_url('Admin/add_custom') ?>" class="btn btn-success btn-lg px-4 rounded-pill shadow fw-bold">
            <i class="fas fa-plus"></i> Add Merchandise
        </a>
    </div>
</div>

<div class="glass-card mb-5 p-4 border-0 shadow-sm" style="border-radius: 1.5rem;">
    <?php if (empty($custom_products)): ?>
        <div class="text-center py-5 opacity-75">
            <div class="display-1 mb-3">🛍️</div>
            <h4 class="fw-bold mb-2">No custom merchandise yet!</h4>
            <p class="text-muted fs-5">Start populating your store with keychains, apparel, and accessories.</p>
            <a href="<?= site_url('Admin/add_custom') ?>" class="btn btn-primary rounded-pill px-5 mt-3 fw-bold">Add First Product</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle border-bottom border-light" id="inventoryTable">
                <thead class="bg-light text-uppercase small text-muted font-weight-bold" style="letter-spacing: 1px;">
                    <tr>
                        <th class="border-0 rounded-left" style="width: 80px;">Image</th>
                        <th class="border-0">Product Info</th>
                        <th class="border-0">Category</th>
                        <th class="border-0 text-right">Price</th>
                        <th class="border-0 text-right">Stock</th>
                        <th class="border-0 rounded-right text-center" style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    <?php foreach ($custom_products as $product): ?>
                        <tr>
                            <td class="align-middle">
                                <?php $img = !empty($product->image_url) ? (strpos($product->image_url, 'http') === 0 ? $product->image_url : base_url($product->image_url)) : 'https://placehold.co/100x100?text=No+Photo'; ?>
                                <img src="<?= $img ?>" class="img-thumbnail rounded shadow-sm" style="width: 60px; height: 60px; object-fit: contain;">
                            </td>
                            <td class="align-middle">
                                <h5 class="fw-bold m-0 text-dark"><?= htmlspecialchars($product->name) ?></h5>
                                <?php if (!empty($product->description)): ?>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 250px;"><?= htmlspecialchars($product->description) ?></small>
                                <?php else: ?>
                                    <small class="text-muted italic opacity-50">No Description</small>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle">
                                <span class="badge bg-secondary px-3 py-2 small fw-bold opacity-75 text-white" style="border-radius: 0.5rem;"><?= htmlspecialchars($product->category) ?></span>
                            </td>
                            <td class="align-middle text-right">
                                <div class="fs-5 fw-bold text-success"><?= format_php($product->price, false) ?></div>
                            </td>
                            <td class="align-middle text-right">
                                <?php if ($product->stock > 0): ?>
                                    <span class="fs-5 fw-bold badge bg-primary text-white px-3 py-2 rounded-pill shadow-sm"><?= $product->stock ?></span>
                                <?php else: ?>
                                    <span class="fs-5 fw-bold badge bg-danger text-white px-3 py-2 rounded-pill shadow-sm">OUT</span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle text-center">
                                <div class="btn-group">
                                    <a href="<?= site_url('Admin/edit_custom/' . $product->id) ?>" class="btn btn-sm btn-primary shadow-sm px-3 fw-bold rounded-pill">
                                        <i class="fas fa-edit me-1"></i> Edit Details
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        </div>
    <?php endif; ?>
</div>

    </div>
</div>
