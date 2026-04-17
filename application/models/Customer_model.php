<?php

class Customer_model extends CI_Model
{
    protected $table;
    public function __construct()
    {
        parent::__construct();
        $this->table = 'customers';

        // Auto-initialize the persistent cart table if it's missing from the physical database!
        $this->db->query("CREATE TABLE IF NOT EXISTS persistent_cart (
            customer_id INT(11) PRIMARY KEY,
            cart_data TEXT NOT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");

        // 🛡️ SECURITY PATCH: Ensure Profile Columns exist in the `customers` table
        $this->_ensure_profile_columns_exist();
    }

    private function _ensure_profile_columns_exist()
    {
        $fields = $this->db->list_fields($this->table);

        if (!in_array('phone', $fields)) {
            $this->db->query("ALTER TABLE {$this->table} ADD COLUMN phone VARCHAR(20) DEFAULT NULL");
        }
        if (!in_array('address', $fields)) {
            $this->db->query("ALTER TABLE {$this->table} ADD COLUMN address TEXT DEFAULT NULL");
        }
        if (!in_array('city', $fields)) {
            $this->db->query("ALTER TABLE {$this->table} ADD COLUMN city VARCHAR(50) DEFAULT NULL");
        }
        if (!in_array('state', $fields)) {
            $this->db->query("ALTER TABLE {$this->table} ADD COLUMN state VARCHAR(50) DEFAULT NULL");
        }
        if (!in_array('zip_code', $fields)) {
            $this->db->query("ALTER TABLE {$this->table} ADD COLUMN zip_code VARCHAR(10) DEFAULT NULL");
        }
        if (!in_array('is_verified', $fields)) {
            // New users need verification; existing users are grandfathered in as verified.
            $this->db->query("ALTER TABLE {$this->table} ADD COLUMN is_verified TINYINT(1) NOT NULL DEFAULT 1");
        }
        if (!in_array('verification_token', $fields)) {
            $this->db->query("ALTER TABLE {$this->table} ADD COLUMN verification_token VARCHAR(255) DEFAULT NULL");
        }
    }

    public function get_customer_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->get($this->table)->row();
    }

    public function update_customer($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function register($data)
    {
        $this->db->insert($this->table, $data);
        return true;
    }

    public function login($where)
    {
        $query = $this->db->get_where($this->table, $where);
        return $query->row();
    }

    public function get_customer_by_token($token)
    {
        $this->db->where('verification_token', $token);
        return $this->db->get($this->table)->row();
    }

    /* =========================================================
       PERSISTENT CART STORAGE ENGINE
       ========================================================= */

    public function save_cart_data($customer_id, $data) {
        $sql = "INSERT INTO persistent_cart (customer_id, cart_data) 
                VALUES (?, ?) 
                ON DUPLICATE KEY UPDATE cart_data = ?";
        return $this->db->query($sql, [$customer_id, $data, $data]);
    }

    public function get_cart_data($customer_id) {
        $this->db->where('customer_id', $customer_id);
        $query = $this->db->get('persistent_cart');
        $row = $query->row();
        return $row ? $row->cart_data : null;
    }

    public function clear_cart_data($customer_id) {
        $this->db->where('customer_id', $customer_id);
        return $this->db->delete('persistent_cart');
    }
}