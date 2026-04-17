<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coolex Shop | Premium Card TCG</title>
    <!-- Modern Typography & Styles -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <!-- Load Local Bootstrap CSS -->
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <!-- Custom Modern Design System -->
    <link href="<?= base_url('assets/css/modern.css') ?>" rel="stylesheet">
    <!-- Load Offline jQuery -->
    <script src="<?= base_url('assets/js/jquery-3.6.0.min.js') ?>"></script>
    <!-- Font Awesome 6.4.0 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Modernize SweetAlert2 to Match Coolex Aesthetic */
        .swal2-popup.coolex-toast {
            font-family: 'Outfit', sans-serif !important;
            border-radius: 1.25rem !important;
            background: #ffffff !important;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12) !important;
            border: 1px solid rgba(0,0,0,0.05) !important;
            padding: 1.25rem !important;
        }
        .swal2-title.coolex-title {
            font-weight: 800 !important;
            letter-spacing: -0.5px !important;
            color: #1a1a1a !important;
            font-size: 1.1rem !important;
            margin-bottom: 0.5rem !important;
        }
        .swal2-html-container.coolex-content {
            font-weight: 600 !important;
            color: #666 !important;
            font-size: 0.9rem !important;
            line-height: 1.4 !important;
        }
        .swal2-confirm.modern-btn-swal {
            background-color: #dc3545 !important;
            border-radius: 12px !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            padding: 0.8rem 2rem !important;
            font-size: 0.85rem !important;
            letter-spacing: 1px !important;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3) !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            color: white !important;
        }
    </style>
</head>

<body class="bg-light <?= ($this->router->fetch_class() == 'Dashboard' && $this->router->fetch_method() == 'index') ? 'dashboard-index' : '' ?>">

    <!-- Navigation Header -->
    <?php if (!($this->router->fetch_class() == 'Dashboard' && $this->router->fetch_method() == 'index')): ?>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top navbar-modern py-3 shadow-lg">
        <div class="container-fluid px-4 px-xl-5">

            <!-- Left: Brand Logo -->
            <a class="navbar-brand d-flex align-items-center mr-0" href="<?= site_url('Dashboard') ?>">
                <div class="bg-danger rounded d-flex align-items-center justify-content-center mr-2 shadow-sm" style="width: 40px; height: 40px;">
                    <span class="text-white fw-bold fs-5">CX</span>
                </div>
                <div class="d-flex flex-column" style="line-height:1;">
                    <span class="fw-bold fs-4 text-white letter-spacing--1">COOLEX</span>
                    <span class="text-danger fw-bold small" style="letter-spacing: 2px;">COLLECTIBLES</span>
                </div>
            </a>
            <!-- Mobile Toggler -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-toggle="collapse" data-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Collapsible Wrapper -->
            <div class="collapse navbar-collapse" id="navbarContent">

            <!-- Middle: Modern Floating Search -->
            <div class="flex-grow-1 mx-4 mx-xl-5 d-none d-md-block" style="max-width: 700px;">
                <form id="globalSearchForm" action="<?= site_url('store/pokemon') ?>" method="GET" class="m-0">
                    <input type="hidden" name="category" id="searchCategory" value="pokemon">
                    <div class="input-group glass-panel p-1 rounded-pill" style="border: 1px solid rgba(255,255,255,0.15);">
                        <!-- Category Dropdown -->
                        <div class="dropdown dropdown-hover mr-1">
                            <button class="btn btn-link text-white text-decoration-none dropdown-toggle px-4 fw-bold small opacity-75" 
                                    type="button" data-toggle="dropdown" id="categoryBtn" style="border-right: 1px solid rgba(255,255,255,0.1);">
                                Pokémon
                            </button>
                            <div class="dropdown-menu shadow-lg border-0" style="z-index: 9999; border-radius: 1rem;">
                                <a class="dropdown-item py-2 px-4 fw-bold" href="javascript:void(0)" onclick="setSearchCategory('pokemon', 'Pokémon', '<?= site_url('store/pokemon') ?>')">Pokémon</a>
                                <a class="dropdown-item py-2 px-4 fw-bold" href="javascript:void(0)" onclick="setSearchCategory('magic', 'Magic', '<?= site_url('store/magic') ?>')">Magic</a>
                                <a class="dropdown-item py-2 px-4 fw-bold" href="javascript:void(0)" onclick="setSearchCategory('lorcana', 'Lorcana', '<?= site_url('store/lorcana') ?>')">Lorcana</a>
                                <a class="dropdown-item py-2 px-4 fw-bold" href="javascript:void(0)" onclick="setSearchCategory('onepiece', 'One Piece', '<?= site_url('store/onepiece') ?>')">One Piece</a>
                            </div>
                        </div>
                        <!-- Input -->
                        <input type="text" name="query" id="searchInput"
                            class="form-control border-0 bg-transparent text-white px-3 shadow-none"
                            placeholder="Search the multiverse..." aria-label="Search">
                        <!-- Search Button -->
                        <button class="btn btn-danger rounded-pill px-4 shadow-sm fw-bold" type="submit">
                            🔍
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right: User Actions -->
            <div class="d-flex align-items-center">
                <?php if ($this->session->userdata('user_id')): ?>
                    <?php $user = $this->session->userdata('user_id'); ?>
                    
                    <div class="dropdown dropdown-hover">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none py-2 px-3 rounded-pill" 
                           style="background: rgba(0,0,0,0.5); border: 1px solid rgba(255,255,255,0.1);"
                           data-toggle="dropdown">
                            <div class="bg-danger rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width:28px; height:28px;">
                                <span class="small fw-bold">👤</span>
                            </div>
                            <span class="fw-bold small mr-1"><?= is_object($user) && isset($user->first_name) ? htmlspecialchars($user->first_name) : 'Trainer' ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right shadow-lg border-0" style="z-index: 9999; border-radius: 1rem;">
                            <li class="px-3 py-2 small text-muted border-bottom mb-2">My Account</li>
                            <li><a class="dropdown-item py-2 fw-bold" href="<?= site_url('Customer/profile') ?>">Profile</a></li>
                            <?php if (isset($user->is_admin) && $user->is_admin == 1): ?>
                                <li><a class="dropdown-item py-2 fw-bold text-danger" href="<?= site_url('Admin') ?>">Admin Panel</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider opacity-50"></li>
                            <li><a class="dropdown-item py-2 fw-bold text-danger" href="<?= site_url('Customer/logout') ?>">Sign Out</a></li>
                        </ul>
                    </div>

                <?php else: ?>
                    <a href="<?= site_url('Customer/login') ?>" class="btn btn-outline-light text-white border-0 rounded-pill px-4 fw-bold small">Sign In</a>
                    <a href="<?= site_url('Customer/register') ?>" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm small">Register</a>
                <?php endif; ?>

                <!-- Cart Icon -->
                <a href="<?= site_url('Cart/view') ?>" class="btn btn-outline-light border-0 rounded-circle position-relative p-2 ml-3" style="width:45px; height:45px;">
                    <span class="fs-5">🛒</span>
                    <?php if ($this->cart->total_items() > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-dark border-2"
                            style="font-size: 0.6rem; padding: 4px 6px;">
                            <?= $this->cart->total_items() ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div> <!-- End User Actions -->
        </div> <!-- End Collapsible Wrapper -->
    </div> <!-- End Container Fluid -->
</nav>
    <?php endif; ?>
    <div class="mega-menu-wrapper position-relative">
        <?php if ($this->router->fetch_class() !== 'Dashboard' && $this->router->fetch_class() !== 'Customer'): ?>
            <?php $this->load->view('templates/megamenu'); ?>
        <?php endif; ?>
    </div>

    <!-- Global Notification Engine (SweetAlert2) -->
    <script>
        const CoolexNotify = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            customClass: {
                popup: 'coolex-toast',
                title: 'coolex-title',
                htmlContainer: 'coolex-content'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Detect CI3 Flashdata and trigger appropriate notification
        <?php if ($this->session->flashdata('success')): ?>
            CoolexNotify.fire({
                icon: 'success',
                iconColor: '#dc3545',
                title: 'SUCCESS',
                html: '<?= $this->session->flashdata('success') ?>'
            });
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'ATTENTION',
                html: '<?= $this->session->flashdata('error') ?>',
                confirmButtonText: 'UNDERSTOOD',
                customClass: {
                    popup: 'coolex-toast',
                    title: 'coolex-title',
                    htmlContainer: 'coolex-content',
                    confirmButton: 'modern-btn-swal'
                },
                buttonsStyling: false
            });
        <?php endif; ?>
    </script>

    <div class="<?= (in_array($this->router->fetch_class(), ['Dashboard', 'Admin']) && $this->router->fetch_method() == 'index') || $this->router->fetch_class() == 'Admin' ? 'container-fluid p-0' : 'container' ?>">

    <script>
    function setSearchCategory(id, label, actionUrl) {
        document.getElementById('searchCategory').value = id;
        document.getElementById('categoryBtn').innerText = label;
        document.getElementById('globalSearchForm').action = actionUrl;
    }
    </script>