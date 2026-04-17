<?php
$current = $this->uri->segment(2) ?: 'index';
?>

<style>
/* ===== ADMIN SIDEBAR ===== */
.admin-sidebar {
    background: #0f0f0f;
    min-height: 100vh;
    width: 100%;
    padding: 0;
    position: sticky;
    top: 0;
    z-index: 999;
    display: flex;
    flex-direction: column;
    border-right: 1px solid rgba(255,255,255,0.05);
}

.sidebar-brand {
    padding: 2rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.sidebar-brand .brand-icon {
    width: 40px;
    height: 40px;
    background: var(--primary-red);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
}

.sidebar-brand .brand-text {
    font-size: 1.1rem;
    font-weight: 800;
    letter-spacing: -0.5px;
    color: #fff;
    line-height: 1;
}

.sidebar-brand .brand-sub {
    font-size: 0.65rem;
    color: rgba(255,255,255,0.4);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 2px;
}

.sidebar-section-label {
    font-size: 0.65rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: rgba(255,255,255,0.2);
    padding: 1.5rem 1.5rem 0.5rem;
}

.sidebar-nav {
    list-style: none;
    padding: 0 1rem;
    margin: 0;
}

.sidebar-nav li {
    margin-bottom: 4px;
}

.sidebar-nav a {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    text-decoration: none;
    color: rgba(255,255,255,0.5);
    font-size: 0.9rem;
    font-weight: 600;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.sidebar-nav a .nav-icon {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    flex-shrink: 0;
    transition: all 0.3s;
}

.sidebar-nav a:hover {
    color: #fff;
    background: rgba(255,255,255,0.05);
}

.sidebar-nav a:hover .nav-icon {
    transform: scale(1.1);
}

.sidebar-nav a.active {
    color: #fff;
    background: var(--primary-red);
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
}

.sidebar-nav a.active .nav-icon {
    color: #fff;
}

.sidebar-footer {
    margin-top: auto;
    padding: 1.5rem;
    background: rgba(255,255,255,0.02);
}

.sidebar-footer a {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255,255,255,0.4);
    font-size: 0.8rem;
    font-weight: 700;
    text-decoration: none;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.2s;
}

.sidebar-footer a:hover {
    color: #fff;
}
</style>

<div class="admin-sidebar">
    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-fire text-white"></i></div>
        <div>
            <div class="brand-text">Coolex</div>
            <div class="brand-sub">Admin Console</div>
        </div>
    </div>

    <!-- GENERAL -->
    <div class="sidebar-section-label">Overview</div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= site_url('Admin') ?>" class="<?= in_array($current, ['', 'index']) ? 'active' : '' ?>">
                <span class="nav-icon"><i class="fas fa-th-large"></i></span>
                Dashboard
            </a>
        </li>
    </ul>

    <!-- INVENTORY -->
    <div class="sidebar-section-label">Inventory</div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= site_url('Admin/pokemon_inventory') ?>" class="nav-pokemon <?= $current == 'pokemon_inventory' ? 'active' : '' ?>">
                <span class="nav-icon"><i class="fas fa-ghost"></i></span>
                Pokémon
            </a>
        </li>
        <li>
            <a href="<?= site_url('Admin/mtg_inventory') ?>" class="nav-mtg <?= $current == 'mtg_inventory' ? 'active' : '' ?>">
                <span class="nav-icon">⚔️</span>
                Magic (MTG)
            </a>
        </li>
        <li>
            <a href="<?= site_url('Admin/lorcana_inventory') ?>" class="nav-lorcana <?= $current == 'lorcana_inventory' ? 'active' : '' ?>">
                <span class="nav-icon">✨</span>
                Lorcana
            </a>
        </li>
        <li>
            <a href="<?= site_url('Admin/onepiece_inventory') ?>" class="nav-onepiece <?= $current == 'onepiece_inventory' ? 'active' : '' ?>">
                <span class="nav-icon">🏴‍☠️</span>
                One Piece
            </a>
        </li>
        <li>
            <a href="<?= site_url('Admin/custom_inventory') ?>" class="nav-custom <?= in_array($current, ['custom_inventory', 'add_custom', 'edit_custom']) ? 'active' : '' ?>">
                <span class="nav-icon"><i class="fas fa-boxes"></i></span>
                Custom Merch
            </a>
        </li>
    </ul>

    <!-- SALES -->
    <div class="sidebar-section-label">Sales</div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= site_url('Admin/manage_orders') ?>" class="nav-orders <?= in_array($current, ['manage_orders', 'view_order']) ? 'active' : '' ?>">
                <span class="nav-icon"><i class="fas fa-box-open"></i></span>
                Manage Orders
            </a>
        </li>
    </ul>

    <!-- SYSTEM -->
    <div class="sidebar-section-label">System</div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= site_url('Admin/payment_settings') ?>" class="<?= $current == 'payment_settings' ? 'active' : '' ?>">
                <span class="nav-icon"><i class="fas fa-qrcode"></i></span>
                Payment Settings
            </a>
        </li>
        <li>
            <a href="<?= site_url('Admin/add') ?>" class="<?= $current == 'add' ? 'active' : '' ?>">
                <span class="nav-icon"><i class="fas fa-plus"></i></span>
                Add Product
            </a>
        </li>
        <li>
            <a href="<?= site_url('Admin/add_admin') ?>" class="<?= $current == 'add_admin' ? 'active' : '' ?>">
                <span class="nav-icon"><i class="fas fa-user-shield"></i></span>
                Create Admin
            </a>
        </li>
    </ul>

    <!-- Footer -->
    <div class="sidebar-footer">
        <a href="<?= site_url('Store') ?>">
            <i class="fas fa-store me-1"></i> View Shop Front
        </a>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
