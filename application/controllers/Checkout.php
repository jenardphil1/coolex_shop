<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Restrict non-authorized customers from accessing physical checkout
        if (!$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Please login to authorize your purchase.');
            $this->session->set_userdata('redirect_url', current_url());
            redirect('Customer/login');
        }

        // 🛡️ VERIFICATION GATE: Block unverified accounts from checking out
        $user = $this->session->userdata('user_id');
        if (isset($user->is_verified) && $user->is_verified == 0) {
            $this->session->set_flashdata('error', '⚠️ Please verify your email address before placing an order. Check your inbox for the verification link.');
            redirect('Store');
        }

        // Allow post-checkout methods to be accessed even if the cart is empty
        $allowed_empty_methods = ['payment', 'confirm_payment', 'success'];
        $current_method = $this->router->fetch_method();

        // Restrict empty carts from entering checkout loops
        if (!$this->cart->contents() && !in_array($current_method, $allowed_empty_methods)) {
            redirect('Store');
        }
    }

    public function index()
    {
        $user = $this->session->userdata('user_id');
        $this->load->model('Customer_model');
        $data['trainer'] = $this->Customer_model->get_customer_by_id($user->id);

        $this->load->view('templates/header');
        $this->load->view('checkout/index', $data);
        $this->load->view('templates/footer');
    }

    public function place_order()
    {
        // 1. Gather all sanitized POST data
        $user        = $this->session->userdata('user_id');
        $customer_id = $user->id;
        $this->load->model('Customer_model');
        $customer    = $this->Customer_model->get_customer_by_id($customer_id);

        $use_saved  = $this->input->post('use_saved_address');
        $total_amount = $this->cart->total(); // COD — shipping excluded

        // 2. Determine shipping_address and phone
        if ($use_saved == '1') {
            // Build the address directly from the customer's saved profile in the DB.
            // We do NOT trust the POST 'shipping_address' field because the form has
            // two hidden inputs with the same name (saved + custom panels), and PHP
            // will use the last one (the empty custom field), causing the empty-address bug.
            $parts = array_filter([
                $customer->address,
                $customer->city,
                $customer->state,
                $customer->zip_code,
            ]);
            $shipping_address = implode(', ', $parts);
            $phone_number     = $this->input->post('phone_number') ?: $customer->phone;
        } else {
            // Custom new address — build from components
            $street   = $this->input->post('co_street');
            $city     = $this->input->post('co_city');
            $province = $this->input->post('co_province');
            $zip      = $this->input->post('co_zip');

            $parts = array_filter([$street, $city, $province, $zip]);
            $shipping_address = implode(', ', $parts);

            // Phone: use phone_number if available, otherwise fallback to phone_number_alt
            $phone_number = $this->input->post('phone_number') ?: $this->input->post('phone_number_alt');

            // 3. Auto-save address to profile if customer has none saved yet
            if (empty($customer->address)) {
                $addr_data = [
                    'address'  => $street,
                    'city'     => $city,
                    'state'    => $province,
                    'zip_code' => $zip,
                ];
                if ($phone_number && empty($customer->phone)) {
                    $addr_data['phone'] = $phone_number;
                }
                $this->Customer_model->update_customer($customer_id, $addr_data);
            }
        }

        if (empty($shipping_address)) {
            $this->session->set_flashdata('error', 'Please provide a valid delivery address.');
            redirect('Checkout');
        }

        // 4. Transact the order into the database
        $this->load->model('Order_model');
        $order_id = $this->Order_model->create_order($customer_id, $shipping_address, $phone_number, $total_amount);

        if ($order_id) {
            // 5. Serialize cart items and deduct stock
            $cart_items = $this->cart->contents();
            $this->Order_model->add_order_items($order_id, $cart_items);

            // 6. Clear cart
            $this->cart->destroy();
            $this->Customer_model->clear_cart_data($customer_id);

            // 7. Navigate to payment screen
            redirect('Checkout/payment/' . $order_id);
        } else {
            $this->session->set_flashdata('error', 'Unable to process your order. Please try again.');
            redirect('Checkout');
        }
    }

    public function payment($order_id)
    {
        $this->load->model('Order_model');
        $data['order'] = $this->Order_model->get_order_by_id($order_id);

        if (!$data['order']) {
            redirect('Store');
        }

        $this->load->view('templates/header');
        $this->load->view('checkout/payment', $data);
        $this->load->view('templates/footer');
    }

    public function confirm_payment()
    {
        $order_id = $this->input->post('order_id');

        // Ensure the upload directory exists
        $upload_path = './assets/receipts/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, TRUE);
        }

        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $config['max_size'] = 10000;
        $config['encrypt_name'] = TRUE;

        $this->load->library('upload', $config);
        $receipt_path = NULL;

        // Try to upload
        if (isset($_FILES['receipt']) && !empty($_FILES['receipt']['name'])) {
            if ($this->upload->do_upload('receipt')) {
                $uploadData = $this->upload->data();
                $receipt_path = 'assets/receipts/' . $uploadData['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('Checkout/payment/' . $order_id);
            }
        }

        // Update database with the uploaded receipt and reference number
        $this->load->model('Order_model');
        $payment_data = array();
        
        if ($receipt_path) {
            $payment_data['payment_receipt'] = $receipt_path;
        }

        $ref_no = $this->input->post('payment_ref_no');
        if ($ref_no) {
            $payment_data['payment_ref_no'] = $ref_no;
        }

        if (!empty($payment_data)) {
            $this->db->where('id', $order_id);
            $this->db->update('orders', $payment_data);
        }

        // Update order status
        $this->Order_model->update_order_status($order_id, 'Pending Verification');

        $this->session->set_flashdata('success', 'Your payment receipt has been submitted and is pending verification.');
        redirect('Checkout/success/' . $order_id);
    }

    public function success($order_id)
    {
        $data['order_id'] = $order_id;
        $this->load->view('templates/header');
        $this->load->view('checkout/success', $data);
        $this->load->view('templates/footer');
    }
}
