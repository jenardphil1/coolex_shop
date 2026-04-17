<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Ensure customer is authenticated before they can physically wield a shopping cart!
        if (!$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Please securely login to access your shopping cart.');
            $this->session->set_userdata('redirect_url', current_url());
            redirect('Customer/login');
        }
    }

    public function add($category, $card_id = NULL)
    {
        // Robustness: Handle 1-argument calls from legacy links or redirects
        if ($card_id === NULL) {
            $card_id = $category;
            // Safer Lookup: Query the inventory table to find the real category dynamically
            $inv = $this->db->get_where('store_inventory', ['card_id' => $card_id])->row();

            if ($inv) {
                $category = $inv->category;
            } else {
                $category = 'pokemon'; // Default fallback
            }
        }

        if ($category === 'pokemon') {
            $this->load->model('Store_model');
            $card = $this->Store_model->get_card_by_id($card_id);
        } elseif ($category === 'magic') {
            $this->load->model('Mtg_model');
            $card = $this->Mtg_model->get_mtg_card_by_id($card_id);
        } elseif ($category === 'lorcana') {
            $this->load->model('Lorcana_model');
            $card = $this->Lorcana_model->get_lorcana_card_by_id($card_id);
            if ($card) {
                $card->name_en = $card->name;
                $card->manual_price = $card->price; // CRITICAL: Mapping Lorcana price to Cart manual_price
            }
        } elseif ($category === 'onepiece') {
            $this->load->model('OnePiece_model');
            $card = $this->OnePiece_model->get_onepiece_card_by_id($card_id);
            if ($card) {
                $card->name_en = $card->name;
                $card->manual_price = $card->price;
            }
        } elseif ($category === 'custom') {
            $this->load->model('Custom_model');
            $card = $this->Custom_model->get_product_by_id($card_id);
            if ($card) {
                $card->name_en = $card->name;
                $card->manual_price = $card->price;
                $card->uuid = $card->id; // Primary key for uniqueness
            }
        } else {
            // Default to Pokemon for generic calls
            $this->load->model('Store_model');
            $card = $this->Store_model->get_card_by_id($card_id);
        }

        if (!$card) {
            die("Card completely vaporized or out of stock!");
        }

        // Sanitize name for CodeIgniter's Cart library (it rejects slashes / and other special chars)
        $clean_name = preg_replace('/[^a-z0-9\s._-]/i', ' ', $card->name_en);

        $qty = $this->input->post('qty') ? (int) $this->input->post('qty') : 1;
        if ($qty > $card->stock) {
            $qty = $card->stock;
        }

        // Generate the strict configuration block for the CodeIgniter Session Cart Library
        $item_id = isset($card->uuid) ? $card->uuid : 
                  (isset($card->card_id) ? $card->card_id : 
                  (isset($card->unique_id) ? $card->unique_id : $card->id));

        // The user now inputs prices in PHP directly in the Admin panel.
        // We only convert to PHP for live market prices in the frontend.
        $price = $card->manual_price;

        $item = array(
            'id' => $item_id,
            'qty' => $qty,
            'price' => $price,
            'name' => $clean_name,
            'options' => array(
                'max_stock' => $card->stock,
                'category' => $category,
                'setCode' => isset($card->setCode) ? $card->setCode : (isset($card->set_id) ? $card->set_id : null)
            )
        );

        $this->cart->insert($item);
        $this->_sync_to_db();

        $this->session->set_flashdata('success', '1x ' . $card->name_en . ' was successfully transferred to your cart!');

        // Magically bounce them back - but avoid the login page trap!
        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : site_url('Store');
        
        // If they just logged in, the referer might still be the login page.
        // In that case, we should try to send them back to the actual category/set page.
        if (strpos($referer, 'Customer/login') !== false || strpos($referer, 'Cart/add') !== false) {
            if ($category === 'pokemon') redirect('store/pokemon');
            if ($category === 'magic') redirect('store/magic');
            if ($category === 'lorcana') redirect('store/lorcana');
            if ($category === 'onepiece') redirect('store/onepiece');
            if ($category === 'custom') redirect('store/custom');
            redirect('Store');
        } else {
            redirect($referer);
        }
    }

    /*
     * Displays everything currently in the user's cart and the total price.
     */
    public function view()
    {
        $this->load->view('templates/header');
        $this->load->view('cart/index');
        $this->load->view('templates/footer');
    }

    /*
     * Lets the user change the quantity (e.g., buying 2 Pikachus instead of 1).
     */
    public function update()
    {
        $data = $this->input->post();

        // Loop through all items embedded in the hidden form payload
        if (isset($data['items'])) {
            foreach ($data['items'] as $item) {
                // CodeIgniter automatically detects rowid and applies the new qty
                $this->cart->update($item);
            }
            $this->_sync_to_db();
        }
        $this->session->set_flashdata('success', 'Cart quantities successfully mathematically updated!');
        redirect('Cart/view');
    }

    /**
     * ASYNCHRONOUS CART UPDATE ENGINE
     * Handles real-time quantity changes via AJAX and returns updated totals.
     */
    public function ajax_update()
    {
        $rowid = $this->input->post('rowid');
        $qty   = (int)$this->input->post('qty');

        $data = array(
            'rowid' => $rowid,
            'qty'   => $qty
        );

        $this->cart->update($data);
        $this->_sync_to_db();

        // Find the updated item to get its new subtotal
        $item_subtotal = 0;
        foreach ($this->cart->contents() as $item) {
            if ($item['rowid'] === $rowid) {
                $item_subtotal = $item['subtotal'];
                break;
            }
        }

        $response = array(
            'status'        => 'success',
            'item_subtotal' => '₱' . $this->cart->format_number($item_subtotal),
            'cart_subtotal' => '₱' . $this->cart->format_number($this->cart->total()),
            'grand_total'   => '₱' . $this->cart->format_number($this->cart->total() + 280.00),
            'total_items'   => $this->cart->total_items()
        );

        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    /*
     * Deletes a singular specific item from the cart.
     */
    public function remove($rowid)
    {
        $this->cart->remove($rowid);
        $this->_sync_to_db();
        $this->session->set_flashdata('success', 'Card discarded from cart.');
        redirect('Cart/view');
    }

    /*
     * Wipes the entire Active Session Cart
     */
    public function empty()
    {
        $this->cart->destroy();
        $this->_sync_to_db();
        $this->session->set_flashdata('success', 'Your cart has been completely abandoned and emptied.');
        redirect('Store');
    }

    private function _sync_to_db()
    {
        $user = $this->session->userdata('user_id');
        if ($user && isset($user->id)) {
            $this->load->model('Customer_model');
            $cart_contents = serialize($this->cart->contents());
            $this->Customer_model->save_cart_data($user->id, $cart_contents);
        }
    }
}
