<?php

class Store extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Load the database
        $this->load->database();
        // Load the models
        $this->load->model('Store_model');
        $this->load->model('Mtg_model');
        $this->load->model('Lorcana_model'); 
        $this->load->model('OnePiece_model'); // NEW
    }

    /**
     * LANDING PAGE (TCGPlayer-style Category Picker)
     * URL: /Store
     */
    public function index()
    {
        $data['featured_cards'] = $this->Store_model->get_featured_cards(6);

        $this->load->view('templates/header');
        $this->load->view('store/landing', $data);
        $this->load->view('templates/footer');
    }

    /**
     * POKEMON COLLECTION INDEX
     * URL: /store/pokemon
     */
    public function pokemon_index()
    {
        $query = $this->input->get('query');
        $data['all_sets'] = $this->Store_model->get_active_sets_only($query);
        $data['matching_cards'] = $this->Store_model->get_active_cards_by_query($query);
        $data['query'] = $query;
        
        $this->load->view('templates/header');
        $this->load->view('store/index', $data);
        $this->load->view('templates/footer');
    }

    public function view_set($set_id)
    {
        $data['set_info'] = $this->Store_model->get_set_by_id($set_id);
        $data['all_cards'] = $this->Store_model->get_cards_by_set($set_id);

        $this->load->view('templates/header');
        $this->load->view('store/view_set', $data);
        $this->load->view('templates/footer');
    }

    public function view_card($id)
    {
        $data['card_info'] = $this->Store_model->get_card_by_id($id);
        
        // Fetch active multiple-image photo gallery (Amazon Style)
        $this->load->model('Admin_model');
        $data['custom_images'] = $this->Admin_model->get_card_images($id);

        $this->load->view('templates/header');
        $this->load->view('store/view_card', $data);
        $this->load->view('templates/footer');
    }

    // --- MAGIC THE GATHERING STOREFRONT ---
    
    /**
     * MAGIC COLLECTION INDEX
     * URL: /store/magic
     */
    public function magic_index()
    {
        $query = $this->input->get('query');
        $data['all_sets'] = $this->Mtg_model->get_active_mtg_sets($query);
        $data['matching_cards'] = $this->Mtg_model->get_active_mtg_cards_by_query($query);
        $data['query'] = $query;

        $this->load->view('templates/header');
        $this->load->view('store/magic_index', $data);
        $this->load->view('templates/footer');
    }

    public function view_mtg_set($setCode)
    {
        $data['set_info'] = $this->Mtg_model->get_mtg_set_info($setCode); 
        $data['all_cards'] = $this->Mtg_model->get_active_mtg_cards_by_set($setCode);

        $this->load->view('templates/header');
        $this->load->view('store/view_mtg_set', $data);
        $this->load->view('templates/footer');
    }

    public function view_mtg_card($uuid)
    {
        $data['card_info'] = $this->Mtg_model->get_mtg_card_by_id($uuid);
        $data['images'] = [];
        
        $this->load->model('Admin_model');
        $data['custom_images'] = $this->Admin_model->get_card_images($uuid);
        
        $this->load->view('templates/header');
        $this->load->view('store/view_mtg_card', $data);
        $this->load->view('templates/footer');
    }

    // --- DISNEY LORCANA STOREFRONT ---

    /**
     * LORCANA COLLECTION INDEX
     * URL: /store/lorcana
     */
    public function lorcana_index()
    {
        $query = $this->input->get('query');
        $data['all_sets'] = $this->Lorcana_model->get_active_lorcana_sets($query);
        $data['matching_cards'] = $this->Lorcana_model->get_active_lorcana_cards_by_query($query);
        $data['query'] = $query;

        $this->load->view('templates/header');
        $this->load->view('store/lorcana_index', $data);
        $this->load->view('templates/footer');
    }

    public function view_lorcana_set($setCode)
    {
        $data['set_info'] = $this->Lorcana_model->get_lorcana_set_info($setCode); 
        $data['all_cards'] = $this->Lorcana_model->get_active_lorcana_cards_by_set($setCode);

        $this->load->view('templates/header');
        $this->load->view('store/view_lorcana_set', $data);
        $this->load->view('templates/footer');
    }

    public function view_lorcana_card($uuid)
    {
        $data['card_info'] = $this->Lorcana_model->get_lorcana_card_by_id($uuid);
        $data['images'] = [];
        
        $this->load->model('Admin_model');
        $data['custom_images'] = $this->Admin_model->get_card_images($uuid);
        
        $this->load->view('templates/header');
        $this->load->view('store/view_lorcana_card', $data);
        $this->load->view('templates/footer');
    }

    // --- ONE PIECE TCG STOREFRONT ---

    /**
     * ONE PIECE COLLECTION INDEX
     * URL: /store/onepiece
     */
    public function onepiece_index()
    {
        $query = $this->input->get('query');
        $this->load->model('OnePiece_model');
        $data['all_sets'] = $this->OnePiece_model->get_active_onepiece_sets($query);
        $data['matching_cards'] = $this->OnePiece_model->get_active_onepiece_cards_by_query($query);
        $data['query'] = $query;

        $this->load->view('templates/header');
        $this->load->view('store/onepiece_index', $data);
        $this->load->view('templates/footer');
    }

    public function view_onepiece_set($setCode)
    {
        $this->load->model('OnePiece_model');
        $data['set_info'] = $this->OnePiece_model->get_onepiece_set_by_id($setCode); 
        $data['all_cards'] = $this->OnePiece_model->get_active_onepiece_cards_by_set($setCode);

        $this->load->view('templates/header');
        $this->load->view('store/view_onepiece_set', $data);
        $this->load->view('templates/footer');
    }

    public function view_onepiece_card($card_id)
    {
        $this->load->model('OnePiece_model');
        $data['card_info'] = $this->OnePiece_model->get_onepiece_card_by_id($card_id);
        
        $this->load->model('Admin_model');
        $data['custom_images'] = $this->Admin_model->get_card_images($card_id);
        
        $this->load->view('templates/header');
        $this->load->view('store/view_onepiece_card', $data);
        $this->load->view('templates/footer');
    }

    // --- CUSTOM MERCHANDISE STOREFRONT ---

    public function custom()
    {
        $query = $this->input->get('query');
        $this->load->model('Custom_model');
        $data['categories'] = $this->Custom_model->get_active_categories($query);
        $data['query'] = $query;
        
        $this->load->view('templates/header');
        $this->load->view('store/custom_index', $data);
        $this->load->view('templates/footer');
    }

    public function custom_category($slug_category)
    {
        $category = rawurldecode($slug_category);
        $this->load->model('Custom_model');
        
        $data['category_name'] = $category;
        $data['products'] = $this->Custom_model->get_active_products_by_category($category);
        
        $this->load->view('templates/header');
        $this->load->view('store/view_custom_category', $data);
        $this->load->view('templates/footer');
    }

    public function view_custom_product($id)
    {
        $this->load->model('Custom_model');
        $data['card_info'] = $this->Custom_model->get_product_by_id($id);
        
        // Emulate card_info attributes to seamlessly match the 'Add to Cart' template styling
        // so we don't need to rewrite any complex JS or views if we don't want to.
        if ($data['card_info']) {
            $data['card_info']->card_id = $data['card_info']->id; 
            $data['card_info']->manual_price = $data['card_info']->price;
        }

        $this->load->model('Admin_model');
        $data['custom_images'] = $this->Admin_model->get_card_images($id);

        $this->load->view('templates/header');
        $this->load->view('store/view_custom_product', $data);
        $this->load->view('templates/footer');
    }
}