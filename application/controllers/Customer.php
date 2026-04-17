<?php

class Customer extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Customer_model');
    }

    public function index()
    {
        redirect('Customer/profile');
    }

    public function profile()
    {
        $user = $this->session->userdata('user_id');
        if (!$user) {
            $this->session->set_userdata('redirect_url', current_url());
            redirect('Customer/login');
        }

        $this->load->model('Order_model');
        
        // 🛡️ SECURITY: Fetch the absolute freshest data from the Physical Database!
        $customer_data = $this->Customer_model->get_customer_by_id($user->id);
        
        $orders = $this->Order_model->get_orders_by_customer($user->id);
        foreach ($orders as &$order) {
            $order->items = $this->Order_model->get_order_items_detailed($order->id);
        }

        $data['customer'] = $customer_data;
        $data['orders'] = $orders;
        
        $this->load->view('templates/header');
        $this->load->view('customer/profile', $data);
        $this->load->view('templates/footer');
    }

    public function register()
    {
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|is_unique[customers.email]');
        $this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
        $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[8]');
        $this->form_validation->set_rules('password_confirm', 'Confirm Password', 'trim|required|matches[password]');

        // Customize the uniqueness error message
        $this->form_validation->set_message(['is_unique' => 'This email is already registered. Please log in or use another email.']);

        if ($this->form_validation->run()) {
            $token = strval(random_int(100000, 999999)); // 6-digit code

            $data = array(
                'email'              => $this->input->post('email'),
                'first_name'        => $this->input->post('first_name'),
                'last_name'         => $this->input->post('last_name'),
                'password'          => hash('sha256', $this->input->post('password')),
                'created_at'        => date('Y-m-d H:i:s'),
                'is_verified'       => 0,
                'verification_token'=> $token,
            );

            $result = $this->Customer_model->register($data);

            if ($result) {
                // Send the verification email via Brevo SMTP
                $this->_send_verification_email(
                    $data['email'],
                    $data['first_name'],
                    $token
                );

                $this->session->set_flashdata('success', 'Account created! A 6-digit verification code has been sent to your email. Log in and enter it on your profile page.');
                redirect('Customer/login');
            } else {
                $this->session->set_flashdata('error', 'Registration failed. Please try again.');
                redirect('Customer/register');
            }
        }

        $this->load->view('templates/header');
        $this->load->view('customer/register');
        $this->load->view('templates/footer');
    }

    /**
     * Handles 6-digit code submission from the profile page.
     */
    public function submit_code()
    {
        $user = $this->session->userdata('user_id');
        if (!$user) { redirect('Customer/login'); }

        $entered_code = trim($this->input->post('verification_code'));
        $customer     = $this->Customer_model->get_customer_by_id($user->id);

        if ($customer->verification_token === $entered_code) {
            $this->Customer_model->update_customer($customer->id, [
                'is_verified'        => 1,
                'verification_token' => NULL,
            ]);
            // Update the session so the banner disappears immediately
            $updated = $this->Customer_model->get_customer_by_id($customer->id);
            $this->session->set_userdata('user_id', $updated);
            $this->session->set_flashdata('success', '🎉 Email verified! You can now checkout.');
        } else {
            $this->session->set_flashdata('error', '❌ Invalid code. Please check your email and try again.');
        }

        redirect('Customer/profile');
    }

    /**
     * Resends the verification email to the currently logged-in user.
     */
    public function resend_verification()
    {
        $user = $this->session->userdata('user_id');
        if (!$user) {
            redirect('Customer/login');
        }

        $last_sent = $this->session->userdata('last_verification_sent');
        $send_count = (int)$this->session->userdata('verification_send_count');

        if ($send_count >= 3) {
            $this->session->set_flashdata('error', 'You have requested too many verification codes. Please check your spam folder or try again tomorrow.');
            redirect('Customer/profile');
        }

        if ($last_sent && (time() - $last_sent) < 120) {
            $wait_time = 120 - (time() - $last_sent);
            $this->session->set_flashdata('error', 'Please wait ' . $wait_time . ' seconds before requesting another code.');
            redirect('Customer/profile');
        }

        // Fetch fresh data from the database
        $customer = $this->Customer_model->get_customer_by_id($user->id);

        if ($customer->is_verified == 1) {
            $this->session->set_flashdata('success', 'Your email is already verified!');
            redirect('Customer/profile');
        }

        // Generate a fresh randomly-selected 6-digit code
        $token = strval(random_int(100000, 999999));
        $this->Customer_model->update_customer($customer->id, [
            'verification_token' => $token,
        ]);

        $sent = $this->_send_verification_email($customer->email, $customer->first_name, $token);

        if ($sent) {
            $this->session->set_userdata('last_verification_sent', time());
            $this->session->set_userdata('verification_send_count', $send_count + 1);
            $this->session->set_flashdata('success', '✅ A new 6-digit code has been sent to ' . $customer->email . '. Enter it below.');
        } else {
            $this->session->set_flashdata('error', 'Failed to send the email. Please try again later.');
        }

        redirect('Customer/profile');
    }

    /**
     * Sends the HTML verification email via raw STARTTLS socket (proven working).
     */
    private function _send_verification_email($to_email, $first_name, $code)
    {
        $smtp_host = 'smtp-relay.brevo.com';
        $smtp_port = 587;
        $smtp_user = 'a6de0a001@smtp-brevo.com';
        $smtp_pass = 'YOUR_SENDINBLUE_SMTP_KEY';
        $from      = 'noreplycoolexshop@gmail.com'; // Dedicated no-reply sender
        $from_name = 'CoolEx Card Shop';

        // Build the HTML email body from the view template
        $html_body = $this->load->view('email/verify_email', [
            'first_name' => $first_name,
            'code'       => $code,
        ], TRUE);

        // --- STARTTLS Raw Socket Send ---
        $socket = @fsockopen($smtp_host, $smtp_port, $errno, $errstr, 15);
        if (!$socket) return false;

        stream_set_timeout($socket, 15);

        $read = function($s) {
            $out = '';
            while ($line = fgets($s, 515)) {
                $out .= $line;
                if (substr($line, 3, 1) == ' ') break;
            }
            return $out;
        };

        $read($socket);                                              // Greeting
        fwrite($socket, "EHLO localhost\r\n"); $read($socket);
        fwrite($socket, "STARTTLS\r\n");       $read($socket);

        // Upgrade to TLS
        if (!@stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            fclose($socket);
            return false;
        }

        fwrite($socket, "EHLO localhost\r\n"); $read($socket);
        fwrite($socket, "AUTH LOGIN\r\n");     $read($socket);
        fwrite($socket, base64_encode($smtp_user) . "\r\n"); $read($socket);
        fwrite($socket, base64_encode($smtp_pass) . "\r\n");
        $auth = $read($socket);

        if (substr(trim($auth), 0, 3) !== '235') {
            fclose($socket);
            return false;
        }

        fwrite($socket, "MAIL FROM:<{$from}>\r\n");      $read($socket);
        fwrite($socket, "RCPT TO:<{$to_email}>\r\n");   $read($socket);
        fwrite($socket, "DATA\r\n");                     $read($socket);

        $display_name = '=?UTF-8?B?' . base64_encode('CoolEx Card Shop') . '?=';
        $subject  = '=?UTF-8?B?' . base64_encode('Verify Your CoolEx Account') . '?=';
        $msg  = "Date: " . date('r') . "\r\n";
        $msg .= "From: {$display_name} <{$from}>\r\n";
        $msg .= "Reply-To: {$display_name} <{$from}>\r\n";
        $msg .= "To: {$to_email}\r\n";
        $msg .= "Subject: {$subject}\r\n";
        $msg .= "MIME-Version: 1.0\r\n";
        $msg .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
        $msg .= $html_body . "\r\n.\r\n";

        fwrite($socket, $msg);
        $result = $read($socket);
        fwrite($socket, "QUIT\r\n");
        fclose($socket);

        return substr(trim($result), 0, 3) === '250';
    }


    public function login()
    {
        if ($this->session->userdata('user_id')) {
            redirect('Store');
        }

        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if ($this->form_validation->run()) {
            $data = array(
                'email' => $this->input->post('email'),
                'password' => hash('sha256', $this->input->post('password')),
            );


            $result = $this->Customer_model->login($data);

            if ($result) {
                // $result is the full DB row object, so $result->is_admin is available!
                $this->session->set_userdata('user_id', $result);

                // Improved Redirection: Check for intended destination before forcing Admin Panel
                $redirect_url = $this->session->userdata('redirect_url');
                if ($redirect_url && strpos($redirect_url, 'Customer/login') === false) {
                    $this->session->unset_userdata('redirect_url');
                    redirect($redirect_url);
                }

                if (isset($result->is_admin) && $result->is_admin == 1) {
                    redirect('Admin');
                } else {
                    // Persistent Cart Restoration: Re-populate the session cart from the database!
                    $saved_cart_data = $this->Customer_model->get_cart_data($result->id);
                    if ($saved_cart_data) {
                        $cart_items = unserialize($saved_cart_data);
                        if (!empty($cart_items)) {
                            // We use insert() because CodeIgniter automatically merges/handles uniqueness based on ID/Options
                            $this->cart->insert($cart_items);
                        }
                    }
                    redirect('Store');
                }
            } else {
                $this->session->set_flashdata('error', 'Wrong email or password.');
                redirect('Customer/login');
            }

        }
        $this->load->view('templates/header');
        $this->load->view('customer/login');
        $this->load->view('templates/footer');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('Customer/login');
    }
    public function update_profile_action()
    {
        $user = $this->session->userdata('user_id');
        if (!$user) redirect('Customer/login');

        // Validation Rules: Use flexible rules for profile editing
        $this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
        $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
        $this->form_validation->set_rules('phone', 'Phone Number', 'trim|max_length[20]');
        $this->form_validation->set_rules('address', 'Street Address', 'trim');
        $this->form_validation->set_rules('city', 'City', 'trim|max_length[100]');
        $this->form_validation->set_rules('state', 'State/Province', 'trim|max_length[100]');
        $this->form_validation->set_rules('zip_code', 'Zip Code', 'trim|max_length[20]');

        if ($this->form_validation->run()) {
            $update_data = array(
                'first_name' => $this->input->post('first_name'),
                'last_name'  => $this->input->post('last_name'),
                'phone'      => $this->input->post('phone'),
                'address'    => $this->input->post('address'),
                'city'       => $this->input->post('city'),
                'state'      => $this->input->post('state'),
                'zip_code'   => $this->input->post('zip_code'),
            );

            if ($this->Customer_model->update_customer($user->id, $update_data)) {
                
                // 🔄 SYNC: Update the active session object so the UI reflects changes instantly!
                $fresh_user = $this->Customer_model->get_customer_by_id($user->id);
                $this->session->set_userdata('user_id', $fresh_user);
                
                $this->session->set_flashdata('success', 'Trainer profile updated successfully!');
            } else {
                $db_error = $this->db->error();
                $this->session->set_flashdata('error', 'Database Error: ' . $db_error['message']);
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
        }

        redirect('Customer/profile');
    }

}