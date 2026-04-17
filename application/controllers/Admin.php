<?php
class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        
        $user = $this->session->userdata('user_id');

        // Block unauthenticated visitors entirely
        if (!$user) {
            redirect('Customer/login');
        }

        // Rigorously enforce that only true administrators can access any Admin panel features!
        if (!isset($user->is_admin) || $user->is_admin != 1) {
            $this->session->set_flashdata('error', 'You must be a verified Administrator to access this sector!');
            redirect('Dashboard');
        }

        // It's safe to load the database in the constructor so all functions can use it
        $this->load->database();
    }

    public function index()
    {
        // 1. Load the model inside index()
        $this->load->model('Admin_model');

        // 2. Fetch the sets and put them into the $data array
        $data['all_sets'] = $this->Admin_model->get_all_sets();
        
        // 3. Fetch Dynamic Dashboard Stats
        $data['dashboard_stats'] = $this->Admin_model->get_dashboard_stats();

        // 4. Load the view and pass the $data array!
        $this->load->view('templates/header');
        $this->load->view('admin/index', $data);
        $this->load->view('templates/footer');
    }

    public function pokemon_inventory()
    {
        // Load the models so you can get the sets
        $this->load->model('Admin_model');
        // Reusing the function we made before to get sets
        $data['all_sets'] = $this->Admin_model->get_all_sets();

        $this->load->view('templates/header');
        $this->load->view('admin/pokemon_inventory', $data);
        $this->load->view('templates/footer');
    }

    public function add()
    {
        $this->load->model('Admin_model');
        $this->load->model('Mtg_model');
        $this->load->model('Lorcana_model');
        $this->load->model('OnePiece_model');

        // Fetch all potential sets for dropdowns
        $data['pokemon_sets'] = $this->Admin_model->get_all_sets();
        $data['mtg_sets']     = $this->Mtg_model->get_all_mtg_sets();
        $data['lorcana_sets'] = $this->Lorcana_model->get_all_lorcana_sets();
        $data['onepiece_sets'] = $this->OnePiece_model->get_all_onepiece_sets();

        $this->load->view('templates/header');
        $this->load->view('admin/add', $data);
        $this->load->view('templates/footer');
    }

    /**
     * CORE PRODUCT INGESTION ENGINE
     * Handles the creation of new TCG products across all supported categories.
     */
    public function save_product()
    {
        $category = $this->input->post('category');
        $this->load->model('Admin_model');

        // PRODUCT IMAGE UPLOAD LOGIC
        $uploaded_image = $this->_handle_upload('product_image');
        $image_to_save = $uploaded_image ? $uploaded_image : $this->input->post('image_url');

        $success = false;

        if ($category === 'pokemon') {
            $card_data = [
                'id'            => $this->input->post('card_id'),
                'set_id'        => $this->input->post('set_id'),
                'name_en'       => $this->input->post('name'),
                'rarity'        => $this->input->post('rarity'),
                'category'      => 'pokemon'
            ];
            $this->db->insert('cards', $card_data);
            
            $inv_data = [
                'card_id'       => $this->input->post('card_id'),
                'category'      => 'pokemon',
                'price'         => $this->input->post('price'),
                'stock'         => $this->input->post('stock'),
                'custom_image'  => $uploaded_image // Store local path if uploaded
            ];
            $this->db->insert('store_inventory', $inv_data);
            $success = true;
        } elseif ($category === 'magic') {
            $uuid = uniqid('mtg-', true);
            $card_data = [
                'uuid'      => $uuid,
                'setCode'   => $this->input->post('set_id'),
                'name'      => $this->input->post('name'),
                'rarity'    => $this->input->post('rarity')
            ];
            $this->db->insert('mtg_cards', $card_data);

            $inv_data = [
                'card_id'       => $uuid,
                'category'      => 'magic',
                'price'         => $this->input->post('price'),
                'stock'         => $this->input->post('stock'),
                'custom_image'  => $uploaded_image
            ];
            $this->db->insert('store_inventory', $inv_data);
            $success = true;
        } elseif ($category === 'lorcana') {
            $card_data = [
                'name'      => $this->input->post('name'),
                'set_id'    => $this->input->post('set_id'),
                'unique_id' => $this->input->post('card_id'), 
                'price'     => $this->input->post('price'),
                'stock'     => $this->input->post('stock'),
                'rarity'    => $this->input->post('rarity'),
                'color'     => $this->input->post('color'),
                'image_url' => $image_to_save, // Use uploaded or URL
                'date_added' => date('Y-m-d H:i:s')
            ];
            $this->db->insert('lorcana_cards', $card_data);
            $success = true;
        } elseif ($category === 'onepiece') {
            $card_data = [
                'name'      => $this->input->post('name'),
                'set_id'    => $this->input->post('set_id'),
                'card_id'   => $this->input->post('card_id'),
                'price'     => $this->input->post('price'),
                'stock'     => $this->input->post('stock'),
                'rarity'    => $this->input->post('rarity'),
                'color'     => $this->input->post('color'),
                'image_url' => $image_to_save, // Use uploaded or URL
                'date_added' => date('Y-m-d H:i:s')
            ];
            $this->db->insert('onepiece_cards', $card_data);
            $success = true;
        }

        if ($success) {
            $this->session->set_flashdata('success', 'New ' . ucfirst($category) . ' product successfully forged in the archives!');
        } else {
            $this->session->set_flashdata('error', 'Critical failure during product forging.');
        }

        redirect('Admin');
    }



    /**
     * PRIVATE UPLOAD HANDLER
     * Processes inbound product media and returns the storage path.
     */
    private function _handle_upload($field_name)
    {
        if (empty($_FILES[$field_name]['name'])) return null;

        $config['upload_path']   = './assets/images/products/';
        $config['allowed_types'] = 'gif|jpg|png|webp|jpeg';
        $config['max_size']      = 2048; // 2MB
        $config['file_name']     = 'prod_' . time() . '_' . uniqid();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload($field_name)) {
            // Optional: Error logging
            return null;
        } else {
            $data = $this->upload->data();
            return 'assets/images/products/' . $data['file_name'];
        }
    }

    public function get_cards_ajax()
    {
        $set_id = $this->input->post('set_id');

        $this->load->model('Admin_model');
        // Use our new LEFT JOIN function to merge cards and inventory together!
        $cards = $this->Admin_model->get_inventory_cards_by_set($set_id);

        echo json_encode($cards);
    }

    // --- MAGIC: THE GATHERING ADMIN INVENTORY ---
    public function mtg_inventory()
    {
        // Load the new MTG model
        $this->load->model('Mtg_model');
        // Get all MTG set codes (like LEA, M21, etc.)
        $data['all_sets'] = $this->Mtg_model->get_all_mtg_sets();

        $this->load->view('templates/header');
        $this->load->view('admin/mtg_inventory', $data);
        $this->load->view('templates/footer');
    }

    public function get_mtg_cards_ajax()
    {
        $set_id = $this->input->post('set_id');
        $this->load->model('Mtg_model');
        $cards = $this->Mtg_model->get_mtg_inventory_by_set($set_id);
        echo json_encode($cards);
    }

    public function save_mtg_inventory_ajax()
    {
        $card_id = $this->input->post('card_id');
        $price = $this->input->post('price');
        $stock = $this->input->post('stock');

        $this->load->model('Mtg_model');
        $this->Mtg_model->save_inventory_item($card_id, $price, $stock);

        echo json_encode(['status' => 'success']);
    }

    public function delete_mtg_inventory_ajax()
    {
        $card_id = $this->input->post('card_id');
        $this->load->model('Mtg_model');
        $this->Mtg_model->delete_inventory_item($card_id);
        echo json_encode(['status' => 'success']);
    }

    // --- DISNEY LORCANA ADMIN INVENTORY ---
    public function lorcana_inventory()
    {
        $this->load->model('Lorcana_model');
        $data['all_sets'] = $this->Lorcana_model->get_all_lorcana_sets();
        $this->load->view('templates/header');
        $this->load->view('admin/lorcana_inventory', $data);
        $this->load->view('templates/footer');
    }

    public function get_lorcana_cards_ajax()
    {
        $set_id = $this->input->post('set_id');
        $this->load->model('Lorcana_model');
        $cards = $this->Lorcana_model->get_lorcana_inventory_by_set($set_id);
        echo json_encode($cards);
    }

    public function save_lorcana_inventory_ajax()
    {
        $card_id = $this->input->post('card_id');
        $price = $this->input->post('price');
        $stock = $this->input->post('stock');
        $this->load->model('Lorcana_model');
        $this->Lorcana_model->save_inventory_item($card_id, $price, $stock);
        echo json_encode(['status' => 'success']);
    }

    // --- ONE PIECE TCG ADMIN INVENTORY ---
    public function onepiece_inventory()
    {
        $this->load->model('OnePiece_model');
        $this->load->model('Admin_model'); // Need Admin_model for some shared stuff if any, but OnePiece_model has sets
        // Actually OnePiece_model has get_all_sets (or similar)
        // Let's use get_active_onepiece_sets but for admin we might want all sets
        // I'll add get_all_onepiece_sets to OnePiece_model or just use query
        $data['all_sets'] = $this->db->get('onepiece_sets')->result();
        
        $this->load->view('templates/header');
        $this->load->view('admin/onepiece_inventory', $data);
        $this->load->view('templates/footer');
    }

    public function get_onepiece_cards_ajax()
    {
        $set_id = $this->input->post('set_id');
        $this->load->model('OnePiece_model');
        $cards = $this->OnePiece_model->get_all_onepiece_cards_by_set($set_id);
        echo json_encode($cards);
    }

    public function save_onepiece_inventory_ajax()
    {
        $card_id = $this->input->post('card_id');
        $price = $this->input->post('price');
        $stock = $this->input->post('stock');
        $this->load->model('OnePiece_model');
        $this->OnePiece_model->update_card_inventory($card_id, $price, $stock);
        echo json_encode(['status' => 'success']);
    }

    public function save_inventory_ajax()
    {
        $card_id = $this->input->post('card_id');
        $price = $this->input->post('price');
        $stock = $this->input->post('stock');

        $this->load->model('Admin_model');
        // Save to the new table securely
        $this->Admin_model->save_inventory_item($card_id, $price, $stock);

        echo json_encode(['status' => 'success']);
    }

    public function delete_inventory_ajax()
    {
        $card_id = $this->input->post('card_id');
        $this->load->model('Admin_model');
        $this->Admin_model->delete_inventory_item($card_id);
        echo json_encode(['status' => 'success', 'message' => 'Inventory physically wiped.']);
    }

    /* =========================================================
       ORDER MANAGEMENT SYSTEM
       ========================================================= */

    public function manage_orders()
    {
        $this->load->model('Order_model');
        $data['orders'] = $this->Order_model->get_all_orders();
        
        $this->load->view('templates/header');
        $this->load->view('admin/manage_orders', $data);
        $this->load->view('templates/footer');
    }

    public function view_order($order_id)
    {
        $this->load->model('Order_model');
        $data['order'] = $this->Order_model->get_order_by_id($order_id);
        $data['items'] = $this->Order_model->get_order_items($order_id);

        if (!$data['order']) {
            $this->session->set_flashdata('error', 'Order not found.');
            redirect('Admin/manage_orders');
        }

        $this->load->view('templates/header');
        $this->load->view('admin/view_order', $data);
        $this->load->view('templates/footer');
    }

    public function update_order_status()
    {
        $order_id = $this->input->post('order_id');
        $status = $this->input->post('status');

        $this->load->model('Order_model');
        if ($this->Order_model->update_order_status($order_id, $status)) {
            $this->session->set_flashdata('success', 'Order status updated to ' . $status);
        } else {
            $this->session->set_flashdata('error', 'Failed to update order status.');
        }

        redirect('Admin/view_order/' . $order_id);
    }

    /* =========================================================
     THE MULTI-IMAGE GALLERY SYSTEM
     ========================================================= */

    public function edit_images($card_id, $category = 'pokemon')
    {
        $this->load->model('Admin_model');
        // Use a raw fetch so it doesn't crash if the card has no stock yet!
        $data['card'] = $this->Admin_model->get_universal_card($card_id, $category);
        $data['images'] = $this->Admin_model->get_card_images($card_id);
        $data['category'] = $category;

        $this->load->view('templates/header');
        $this->load->view('admin/edit_images', $data);
        $this->load->view('templates/footer');
    }

    public function upload_images_action()
    {
        $card_id = $this->input->post('card_id');
        $category = $this->input->post('category');

        // Ensure the upload directory exists
        $upload_path = './assets/uploads/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, TRUE);
        }

        // Configure the CodeIgniter Upload Factory
        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $config['max_size'] = 10000; // 10MB per image maximum
        $config['encrypt_name'] = TRUE; // We scramble the filename securely to prevent crashes!

        $this->load->library('upload', $config);
        $this->load->model('Admin_model');

        // Because it's a multiple attachment, PHP forms an array of files. We must loop through them!
        $files_count = isset($_FILES['userfile']['name']) ? count($_FILES['userfile']['name']) : 0;

        for ($i = 0; $i < $files_count; $i++) {
            // Skip empty file slots securely
            if (empty($_FILES['userfile']['name'][$i])) {
                continue;
            }

            // CI3 trick: artificially emulate a single-file upload by overloading $_FILES['file']
            $_FILES['file']['name'] = $_FILES['userfile']['name'][$i];
            $_FILES['file']['type'] = $_FILES['userfile']['type'][$i];
            $_FILES['file']['tmp_name'] = $_FILES['userfile']['tmp_name'][$i];
            $_FILES['file']['error'] = $_FILES['userfile']['error'][$i];
            $_FILES['file']['size'] = $_FILES['userfile']['size'][$i];

            // Initiate the physical file drop onto the Server Hard Drive!
            if ($this->upload->do_upload('file')) {
                $uploadData = $this->upload->data();
                $file_path = 'assets/uploads/' . $uploadData['file_name']; // Ex: assets/uploads/8f3a39e9a.png

                // Write the string path into the MySQL Memory Table!
                $this->Admin_model->insert_image($card_id, $file_path);
            }
            else {
                // If a file rejected (e.g., PDF instead of JPG), log the error but keep processing the others
                $this->session->set_flashdata('error', $this->upload->display_errors());
            }
        }

        $this->session->set_flashdata('success', 'Photos were successfully uploaded to the physical server!');
        redirect('Admin/edit_images/' . $card_id . '/' . $category);
    }

    public function delete_image_action($img_id, $category = 'pokemon')
    {
        $this->load->model('Admin_model');
        $image = $this->Admin_model->get_image($img_id);

        if ($image) {
            $card_id = $image->card_id;
            // 1. Physically destroy the JPG/PNG file from the Server's Hard Drive!
            if (file_exists(FCPATH . $image->image_path)) {
                unlink(FCPATH . $image->image_path);
            }
            // 2. Erase the memory of it from the Database!
            $this->Admin_model->delete_image($img_id);

            $this->session->set_flashdata('success', 'Photo was completely destroyed from the server HD!');
            redirect('Admin/edit_images/' . $card_id . '/' . $category);
        }
        
        redirect('Admin');
    }

    /* =========================================================
       ADMIN ACCOUNT GENERATION
       ========================================================= */

    public function add_admin()
    {
        // Must load form validation in case it's not autoloaded
        $this->load->library('form_validation');
        
        $this->load->view('templates/header');
        $this->load->view('admin/add_admin');
        $this->load->view('templates/footer');
    }

    public function add_admin_action()
    {
        $this->load->library('form_validation');

        // Validation Rules
        $this->form_validation->set_rules('email', 'Email Address', 'trim|required|valid_email|is_unique[customers.email]');
        $this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
        $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[5]');
        $this->form_validation->set_rules('password_confirm', 'Password Confirmation', 'trim|required|matches[password]');

        if ($this->form_validation->run()) {
            $this->load->model('Customer_model');
            $data = array(
                'email' => $this->input->post('email'),
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'password' => hash('sha256', $this->input->post('password')), // Correctly hashing the inputted password, unlike Customer!
                'created_at' => date('Y-m-d H:i:s'),
                'is_admin' => 1 // FORCE THIS NEW USER TO BE AN ADMIN
            );

            if ($this->Customer_model->register($data)) {
                $this->session->set_flashdata('success', 'New Administrator account successfully manufactured!');
                redirect('Admin');
            } else {
                $this->session->set_flashdata('error', 'Failed to create Administrator.');
                redirect('Admin/add_admin');
            }
        } else {
            // Validation failed. Render form again with prepopulated errors
            $this->add_admin();
        }
    }

    /* =========================================================
       PAYMENT SETTINGS (QR CODE)
       ========================================================= */

    public function payment_settings()
    {
        $this->load->view('templates/header');
        $this->load->view('admin/payment_settings');
        $this->load->view('templates/footer');
    }

    public function payment_settings_action()
    {
        $upload_path = './assets/images/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, TRUE);
        }

        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $config['max_size'] = 10000;
        
        // We will explicitly rename it to gcash_qr.png to overwrite the old one reliably.
        $config['file_name'] = 'gcash_qr.png';
        $config['overwrite'] = TRUE;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('qr_image')) {
            $this->session->set_flashdata('success', 'GCash QR Code successfully updated for the entire shop!');
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
        }

        redirect('Admin/payment_settings');
    }

    /* =========================================================
       CUSTOM PRODUCTS / MERCHANDISE MANAGEMENT
       ========================================================= */

    public function custom_inventory()
    {
        $this->load->model('Custom_model');
        $data['custom_products'] = $this->Custom_model->get_all_custom_products();

        $this->load->view('templates/header');
        $this->load->view('admin/custom_inventory', $data);
        $this->load->view('templates/footer');
    }

    public function add_custom()
    {
        $this->load->model('Custom_model');
        $data['categories'] = $this->Custom_model->get_all_categories();

        $this->load->view('templates/header');
        $this->load->view('admin/add_custom', $data);
        $this->load->view('templates/footer');
    }

    public function save_custom()
    {
        $this->load->model('Custom_model');

        // Determine category
        $category = trim($this->input->post('category_existing'));
        $new_category = trim($this->input->post('category_new'));
        if (!empty($new_category)) {
            $category = $new_category; 
        }

        // Image Upload Logic
        $upload_path = FCPATH . 'assets/images/custom_products/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, TRUE);
        }

        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $config['max_size'] = 10000;
        $config['encrypt_name'] = TRUE;
        
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        $image_url = null;
        if ($this->upload->do_upload('image')) {
            $image_url = 'assets/images/custom_products/' . $this->upload->data('file_name');
        } else {
            // Optional external URL handling if file upload wasn't provided
            $image_url = $this->input->post('image_url');
        }

        $data = [
            'name' => $this->input->post('name'),
            'category' => $category,
            'description' => $this->input->post('description'),
            'price' => $this->input->post('price') ?: 0,
            'stock' => $this->input->post('stock') ?: 0,
            'product_condition' => $this->input->post('product_condition') ?: 'Brand New',
            'image_url' => $image_url
        ];

        if ($this->Custom_model->add_product($data)) {
            $this->session->set_flashdata('success', 'Custom Merchandise added securely to the catalog.');
        } else {
            $this->session->set_flashdata('error', 'Failed to add custom product.');
        }
        
        redirect('Admin/custom_inventory');
    }

    public function edit_custom($id)
    {
        $this->load->model('Custom_model');
        $data['product'] = $this->Custom_model->get_product_by_id($id);
        $data['categories'] = $this->Custom_model->get_all_categories();

        if (!$data['product']) {
            $this->session->set_flashdata('error', 'Product not found.');
            redirect('Admin/custom_inventory');
        }

        $this->load->view('templates/header');
        $this->load->view('admin/edit_custom', $data);
        $this->load->view('templates/footer');
    }

    public function update_custom()
    {
        $this->load->model('Custom_model');
        $id = $this->input->post('id');

        // Determine category
        $category = trim($this->input->post('category_existing'));
        $new_category = trim($this->input->post('category_new'));
        if (!empty($new_category)) {
            $category = $new_category; 
        }

        // Image Handling
        $image_url = $this->input->post('existing_image');
        
        $upload_path = FCPATH . 'assets/images/custom_products/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, TRUE);
        }

        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $config['max_size'] = 10000;
        $config['encrypt_name'] = TRUE;
        
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ($this->upload->do_upload('image')) {
            // Delete old local image if it exists
            if (!empty($image_url) && file_exists(FCPATH . $image_url) && strpos($image_url, 'http') !== 0) {
                @unlink(FCPATH . $image_url);
            }
            $image_url = 'assets/images/custom_products/' . $this->upload->data('file_name');
        } elseif (!empty($this->input->post('image_url'))) {
            $image_url = $this->input->post('image_url');
        }

        $data = [
            'name' => $this->input->post('name'),
            'category' => $category,
            'description' => $this->input->post('description'),
            'price' => $this->input->post('price') ?: 0,
            'stock' => $this->input->post('stock') ?: 0,
            'product_condition' => $this->input->post('product_condition') ?: 'Brand New',
            'image_url' => $image_url
        ];

        if ($this->Custom_model->update_product($id, $data)) {
            $this->session->set_flashdata('success', 'Custom Merchandise updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to update custom product.');
        }
        
        redirect('Admin/custom_inventory');
    }

    public function delete_custom($id)
    {
        $this->load->model('Custom_model');
        $product = $this->Custom_model->get_product_by_id($id);
        
        if ($product) {
            // Delete image file to save server space
            if (!empty($product->image_url) && file_exists(FCPATH . $product->image_url)) {
                @unlink(FCPATH . $product->image_url);
            }
            $this->Custom_model->delete_product($id);
            $this->session->set_flashdata('success', 'Custom merchandise permanently erased.');
        }
        redirect('Admin/custom_inventory');
    }
}

