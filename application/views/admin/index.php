<?php
$user = $this->session->userdata('user_id');
$first_name = is_object($user) && isset($user->first_name) ? htmlspecialchars($user->first_name) : 'Admin';
?>

<<style>
.admin-main { background: #f8f9fa; min-height: 100vh; }

.stat-icon {
    width: 48px; height: 48px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.stat-value { font-size: 1.8rem; font-weight: 800; color: #111827; line-height: 1.1; }

.cat-icon {
    width: 52px; height: 52px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
    flex-shrink: 0;
}

.admin-page-title { font-size: 2rem; font-weight: 800; color: #111827; letter-spacing: -1px; }
.admin-page-sub { font-size: 1rem; color: #6b7280; margin-top: 4px; }
</style>

<div class="row g-0">
    <!-- Sidebar -->
    <div class="col-md-3 col-lg-2 d-none d-md-block">
        <?php $this->load->view('admin/sidebar'); ?>
    </div>

    <!-- Main Content -->
    <div class="col-md-9 col-lg-10 admin-main p-4 p-xl-5">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-4">
            <div>
                <h1 class="admin-page-title m-0">Good morning, <?= $first_name ?> 👋</h1>
                <p class="admin-page-sub mb-0">Here's what's happening with your shop today.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= site_url('Admin/manage_orders') ?>" class="modern-btn modern-btn-outline modern-btn-sm" style="background: white;">
                    <i class="fas fa-box-open me-2"></i> Orders
                </a>
                <a href="<?= site_url('Admin/add') ?>" class="modern-btn modern-btn-primary modern-btn-sm">
                    <i class="fas fa-plus me-2"></i> Add Product
                </a>
            </div>
        </div>

        <!-- Stat Cards -->
        <span class="eyebrow-label mb-3">Overview</span>
        <div class="row g-4 mb-5">
            <div class="col-sm-6 col-xl-3">
                <div class="glass-card d-flex align-items-center gap-3 p-4">
                    <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1);">
                        <i class="fas fa-chart-line" style="color:#3b82f6;"></i>
                    </div>
                    <div>
                        <span class="metadata-label">Total Revenue</span>
                        <div class="stat-value text-danger">₱<?= number_format($dashboard_stats['revenue'], 2) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="glass-card d-flex align-items-center gap-3 p-4">
                    <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1);">
                        <i class="fas fa-shopping-bag" style="color:#10b981;"></i>
                    </div>
                    <div>
                        <span class="metadata-label">Total Orders</span>
                        <div class="stat-value"><?= number_format($dashboard_stats['orders']) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="glass-card d-flex align-items-center gap-3 p-4">
                    <div class="stat-icon" style="background: rgba(168, 85, 247, 0.1);">
                        <i class="fas fa-users" style="color:#a855f7;"></i>
                    </div>
                    <div>
                        <span class="metadata-label">Customers</span>
                        <div class="stat-value"><?= number_format($dashboard_stats['customers']) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="glass-card d-flex align-items-center gap-3 p-4">
                    <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1);">
                        <i class="fas fa-layer-group" style="color:#f59e0b;"></i>
                    </div>
                    <div>
                        <span class="metadata-label">Active SKUs</span>
                        <div class="stat-value"><?= number_format($dashboard_stats['skus']) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inventory Management -->
        <span class="eyebrow-label mb-3">Manage Inventory</span>
        <div class="row g-4 mb-5">
            <?php 
                $inventories = [
                    ['name' => 'Pokémon', 'icon' => '⚡', 'url' => 'Admin/pokemon_inventory', 'bg' => '#eff6ff'],
                    ['name' => 'Magic (MTG)', 'icon' => '⚔️', 'url' => 'Admin/mtg_inventory', 'bg' => '#fef2f2'],
                    ['name' => 'Lorcana', 'icon' => '✨', 'url' => 'Admin/lorcana_inventory', 'bg' => '#fdf4ff'],
                    ['name' => 'One Piece', 'icon' => '🏴‍☠️', 'url' => 'Admin/onepiece_inventory', 'bg' => '#fff7ed'],
                ];
                foreach ($inventories as $inv):
            ?>
            <div class="col-sm-6 col-xl-3">
                <a href="<?= site_url($inv['url']) ?>" class="glass-card d-flex align-items-center gap-3 p-3 text-decoration-none text-dark">
                    <div class="cat-icon" style="background:<?= $inv['bg'] ?>; font-size:1.5rem;"><?= $inv['icon'] ?></div>
                    <div class="flex-grow-1">
                        <div class="fw-bold fs-6"><?= $inv['name'] ?></div>
                        <div class="text-muted small">Update stock</div>
                    </div>
                    <i class="fas fa-chevron-right text-muted opacity-50 small"></i>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Quick Links -->
        <span class="eyebrow-label mb-3">Quick Actions</span>
        <div class="row g-4 text-center">
            <div class="col-md-6">
                <a href="<?= site_url('Admin/manage_orders') ?>" class="glass-card d-flex align-items-center gap-3 p-4 text-decoration-none text-dark">
                    <div class="cat-icon" style="background:rgba(16, 185, 129, 0.1);">
                        <i class="fas fa-box-open" style="color:#10b981; font-size:1.3rem;"></i>
                    </div>
                    <div class="text-start">
                        <div class="fw-bold fs-5">Fulfill Orders</div>
                        <div class="text-muted small">View and manage customer shipments</div>
                    </div>
                    <i class="fas fa-arrow-right ms-auto text-muted"></i>
                </a>
            </div>
            <div class="col-md-6">
                <a href="<?= site_url('Admin/add_admin') ?>" class="glass-card d-flex align-items-center gap-3 p-4 text-decoration-none text-dark">
                    <div class="cat-icon" style="background:rgba(168, 85, 247, 0.1);">
                        <i class="fas fa-user-shield" style="color:#a855f7; font-size:1.3rem;"></i>
                    </div>
                    <div class="text-start">
                        <div class="fw-bold fs-5">Team Access</div>
                        <div class="text-muted small">Grant administrative permissions</div>
                    </div>
                    <i class="fas fa-arrow-right ms-auto text-muted"></i>
                </a>
            </div>
        </div>

    </div>
</div>
div>

    </div>
</div>