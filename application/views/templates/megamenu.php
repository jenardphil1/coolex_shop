<style>
    /* TCGPlayer Mega Menu Clone CSS */
    .mega-menu-nav {
        background-color: #000;
        border-top: 1px solid #333;
    }

    .mega-menu-nav .nav-link {
        color: #f8f9fa;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 12px 18px;
        letter-spacing: 0.5px;
    }

    .mega-menu-nav .nav-item:hover {
        background-color: #1a1a1a;
    }

    .mega-menu-nav .nav-link:hover {
        color: #dc3545;
        /* Bootstrap Red */
    }

    /* Force Bootstrap dropdowns to behave as full-width Mega Menus */
    .dropdown-menu-mega {
        width: 100%;
        margin-top: 0;
        border: none;
        border-radius: 0 0 8px 8px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        padding: 30px 0;
        z-index: 1050;
    }

    /* Force Dropdown to Open Exactly on Hover */
    @media all and (min-width: 992px) {
        .dropdown-hover:hover .dropdown-menu {
            display: block;
            margin-top: 0;
        }
    }

    /* Column Styling for massive lists */
    .dropdown-mega-col h6 {
        font-weight: 800;
        font-size: 0.9rem;
        margin-bottom: 15px;
        color: #111;
    }

    .dropdown-mega-col ul {
        list-style: none;
        padding: 0;
        margin-bottom: 20px;
    }

    .dropdown-mega-col ul li {
        margin-bottom: 10px;
    }

    .dropdown-mega-col ul li a {
        color: #444;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .dropdown-mega-col ul li a:hover {
        color: #dc3545;
        text-decoration: underline;
    }
</style>

<?php
$CI =& get_instance();
$CI->load->model('Store_model');
$CI->load->model('Mtg_model');
$CI->load->model('Lorcana_model'); 
$CI->load->model('OnePiece_model'); // NEW

// Assuming Lorcana_model class is defined elsewhere and we are adding this method to it.
// This function would typically be in application/models/Lorcana_model.php
// For the purpose of this single file edit, we'll place it here as a placeholder
// if the model definition is not provided in this document.
if (!function_exists('get_latest_lorcana_sets_placeholder')) {
    function get_latest_lorcana_sets_placeholder($limit = 10) {
        $CI =& get_instance();
        $CI->db->order_by('release_date', 'DESC');
        $CI->db->limit($limit);
        $query = $CI->db->get('lorcana_sets');
        return $query->result();
    }
}
// If Lorcana_model class is available, the function should be added inside it.
// Example:
// class Lorcana_model extends CI_Model {
//     public function get_latest_lorcana_sets($limit = 10) {
//         $this->db->order_by('release_date', 'DESC');
//         $this->db->limit($limit);
//         $query = $this->db->get('lorcana_sets');
//         return $query->result();
//     }
// }


$latest_pokemon_sets = $CI->Store_model->get_latest_pokemon_sets(10); 
$latest_magic_sets = $CI->Mtg_model->get_latest_mtg_sets(10);
// If Lorcana_model has the method, use it directly. Otherwise, use the placeholder.
if (method_exists($CI->Lorcana_model, 'get_latest_lorcana_sets')) {
    $latest_lorcana_sets = $CI->Lorcana_model->get_latest_lorcana_sets(10);
} else {
    $latest_lorcana_sets = get_latest_lorcana_sets_placeholder(10); // Fallback for this single-file context
}

// Fetch One Piece Sets for Menu
$latest_onepiece_sets = $CI->OnePiece_model->get_active_onepiece_sets(); 
?>
<!-- Sub-Navbar Mega Menu -->
<div class="mega-menu-nav w-100 position-relative mb-4 shadow">
    <div class="container-fluid px-4 px-xl-5 position-relative">
        <ul class="nav">

            <!-- Magic Dropdown Clone -->
            <li class="nav-item dropdown dropdown-hover position-static">
                <a class="nav-link" href="<?= site_url('store/magic') ?>" id="magicMenu">
                    Magic <span style="font-size: 0.7rem;">▼</span>
                </a>

                <div class="dropdown-menu dropdown-menu-mega w-100" aria-labelledby="magicMenu">
                    <div class="container">

                        <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                            <h3 class="fw-bold mb-0">Magic: The Gathering</h3>
                        </div>

                        <div class="row">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-4 dropdown-mega-col">
                                        <h6>Latest Stocked Sets</h6>
                                        <ul>
                                            <?php foreach(array_slice($latest_magic_sets, 0, 5) as $mset): ?>
                                                <li><a href="<?= site_url('store/magic/set/' . $mset->id) ?>"><?= htmlspecialchars($mset->name_en) ?></a></li>
                                            <?php endforeach; ?>
                                            <?php if(empty($latest_magic_sets)): ?>
                                                <li><a href="#">No sets stocked yet</a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                    <div class="col-md-4 dropdown-mega-col">
                                        <h6 style="color: transparent;">More Sets</h6>
                                        <ul>
                                            <?php foreach(array_slice($latest_magic_sets, 5, 5) as $mset): ?>
                                                <li><a href="<?= site_url('store/magic/set/' . $mset->id) ?>"><?= htmlspecialchars($mset->name_en) ?></a></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <div class="col-md-4 dropdown-mega-col">
                                        <h6>Shop Operations</h6>
                                        <ul>
                                            <li><a href="<?= site_url('store/magic') ?>">Browse All Magic</a></li>
                                            <li><a href="<?= site_url('Cart/view') ?>">View Cart</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card border-0">
                                    <img src="https://images.unsplash.com/photo-1620336655055-088d06e36bf0?auto=format&fit=crop&q=80&w=600"
                                        class="card-img-top rounded-0 shadow-sm" alt="Magic">
                                    <div class="card-body px-0 text-start">
                                        <h6 class="fw-bold">New Arrival: MTG Multiverse</h6>
                                        <a href="<?= site_url('store/magic') ?>" class="btn btn-danger w-100 fw-bold rounded-1 mt-2">Shop All Planes</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>

            <!-- Pokemon Dropdown -->
            <li class="nav-item dropdown dropdown-hover position-static">
                <a class="nav-link" href="<?= site_url('store/pokemon') ?>" id="pokemonMenu">
                    Pokémon <span style="font-size: 0.7rem;">▼</span>
                </a>

                <div class="dropdown-menu dropdown-menu-mega w-100" aria-labelledby="pokemonMenu">
                    <div class="container">
                        <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                            <h3 class="fw-bold mb-0">Pokémon TCG</h3>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-4 dropdown-mega-col">
                                        <h6>Latest Stocked Sets</h6>
                                        <ul>
                                            <?php foreach(array_slice($latest_pokemon_sets, 0, 5) as $pset): ?>
                                                <li><a href="<?= site_url('store/pokemon/set/' . $pset->id) ?>"><?= htmlspecialchars($pset->name_en) ?></a></li>
                                            <?php endforeach; ?>
                                            <?php if(empty($latest_pokemon_sets)): ?>
                                                <li><a href="#">No sets stocked yet</a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                    <div class="col-md-4 dropdown-mega-col">
                                        <h6 style="color: transparent;">More Sets</h6>
                                        <ul>
                                            <?php foreach(array_slice($latest_pokemon_sets, 5, 5) as $pset): ?>
                                                <li><a href="<?= site_url('store/pokemon/set/' . $pset->id) ?>"><?= htmlspecialchars($pset->name_en) ?></a></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <div class="col-md-4 dropdown-mega-col">
                                        <h6>Quick Links</h6>
                                        <ul>
                                            <li><a href="<?= site_url('store/pokemon') ?>">Browse All Pokémon</a></li>
                                            <li><a href="<?= site_url('store') ?>">Store Home</a></li>
                                            <li><a href="<?= site_url('Dashboard') ?>">Member Home</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0">
                                    <img src="https://images.unsplash.com/photo-1613771404784-3a5686aa2be3?auto=format&fit=crop&q=80&w=600"
                                        class="card-img-top rounded-0 shadow-sm" alt="Pokemon">
                                    <div class="card-body px-0">
                                        <h6 class="fw-bold">Explore All Physical Cards</h6>
                                        <a href="<?= site_url('store/pokemon') ?>"
                                            class="btn btn-danger w-100 fw-bold rounded-1 mt-2">Enter Store</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>


            <!-- Disney Lorcana Dropdown -->
            <li class="nav-item dropdown dropdown-hover position-static">
                <a class="nav-link" href="<?= site_url('store/lorcana') ?>" id="lorcanaMenu">
                    Disney Lorcana <span style="font-size: 0.7rem;">▼</span>
                </a>

                <div class="dropdown-menu dropdown-menu-mega w-100" aria-labelledby="lorcanaMenu">
                    <div class="container">
                        <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                            <h3 class="fw-bold mb-0">Disney Lorcana TCG</h3>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-4 dropdown-mega-col">
                                        <h6>Latest Stocked Sets</h6>
                                        <ul>
                                            <?php foreach(array_slice($latest_lorcana_sets, 0, 5) as $lset): ?>
                                                <li><a href="<?= site_url('store/lorcana/set/' . $lset->id) ?>"><?= htmlspecialchars($lset->name) ?></a></li>
                                            <?php endforeach; ?>
                                            <?php if(empty($latest_lorcana_sets)): ?>
                                                <li><a href="#">No sets stocked yet</a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                    <div class="col-md-4 dropdown-mega-col">
                                        <h6 style="color: transparent;">More Sets</h6>
                                        <ul>
                                            <?php foreach(array_slice($latest_lorcana_sets, 5, 5) as $lset): ?>
                                                <li><a href="<?= site_url('store/lorcana/set/' . $lset->id) ?>"><?= htmlspecialchars($lset->name) ?></a></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <div class="col-md-4 dropdown-mega-col">
                                        <h6>Quick Links</h6>
                                        <ul>
                                            <li><a href="<?= site_url('store/lorcana') ?>">Browse All Lorcana</a></li>
                                            <li><a href="<?= site_url('Cart/view') ?>">My Shopping Cart</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0">
                                    <img src="https://images.unsplash.com/photo-1618331835717-801e976710b2?auto=format&fit=crop&q=80&w=600"
                                        class="card-img-top rounded-0 shadow-sm" alt="Lorcana">
                                    <div class="card-body px-0 text-start">
                                        <h6 class="fw-bold">Into the Inklands & More</h6>
                                        <a href="<?= site_url('store/lorcana') ?>"
                                            class="btn btn-primary w-100 fw-bold rounded-1 mt-2">Shop Disney Lorcana</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>

            <!-- Remaining Dormant Categories for Aesthetics -->
            <!-- One Piece Dropdown -->
            <li class="nav-item dropdown dropdown-hover position-static">
                <a class="nav-link" href="<?= site_url('store/onepiece') ?>" id="onepieceMenu">
                    One Piece <span style="font-size: 0.7rem;">▼</span>
                </a>

                <div class="dropdown-menu dropdown-menu-mega w-100" aria-labelledby="onepieceMenu">
                    <div class="container">
                        <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                            <h3 class="fw-bold mb-0">One Piece TCG</h3>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-4 dropdown-mega-col">
                                        <h6>Latest Stocked Sets</h6>
                                        <ul>
                                            <?php foreach(array_slice($latest_onepiece_sets, 0, 5) as $oset): ?>
                                                <li><a href="<?= site_url('store/onepiece/set/' . $oset->id) ?>"><?= htmlspecialchars($oset->name) ?></a></li>
                                            <?php endforeach; ?>
                                            <?php if(empty($latest_onepiece_sets)): ?>
                                                <li><a href="#">No sets stocked yet</a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                    <div class="col-md-4 dropdown-mega-col">
                                        <h6 style="color: transparent;">More Sets</h6>
                                        <ul>
                                            <?php foreach(array_slice($latest_onepiece_sets, 5, 5) as $oset): ?>
                                                <li><a href="<?= site_url('store/onepiece/set/' . $oset->id) ?>"><?= htmlspecialchars($oset->name) ?></a></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <div class="col-md-4 dropdown-mega-col">
                                        <h6>Quick Links</h6>
                                        <ul>
                                            <li><a href="<?= site_url('store/onepiece') ?>">Browse All One Piece</a></li>
                                            <li><a href="<?= site_url('Cart/view') ?>">My Shopping Cart</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0">
                                    <img src="https://images.unsplash.com/photo-1578632738908-6624ae44e450?auto=format&fit=crop&q=80&w=600"
                                        class="card-img-top rounded-0 shadow-sm" alt="One Piece">
                                    <div class="card-body px-0 text-start">
                                        <h6 class="fw-bold">The Grand Line Awaits</h6>
                                        <a href="<?= site_url('store/onepiece') ?>"
                                            class="btn btn-warning w-100 fw-bold rounded-1 mt-2">Shop One Piece</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            <!-- Custom Merchandise Link (Direct) -->
            <li class="nav-item position-static">
                <a class="nav-link text-warning fw-bold" href="<?= site_url('store/custom') ?>">
                    <i class="fas fa-gem border-warning"></i> Custom Merch
                </a>
            </li>

            <!-- Admin Link -->
            <?php if ($this->session->userdata('user_id')): ?>
                <?php $user = $this->session->userdata('user_id'); ?>
                <?php if (isset($user->is_admin) && $user->is_admin == 1): ?>
                    <li class="nav-item position-static ms-auto">
                        <a class="nav-link text-danger fw-bold" href="<?= site_url('Admin') ?>" style="border-left: 1px solid rgba(255,255,255,0.1); padding-left: 20px;">
                            <i class="fas fa-hammer text-danger"></i> Admin Console
                        </a>
                    </li>
                <?php endif; ?>
            <?php endif; ?>

        </ul>
    </div>
</div>