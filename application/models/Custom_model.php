<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Custom_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        
        // Auto-initialize custom products table dynamically!
        $this->db->query("CREATE TABLE IF NOT EXISTS custom_products (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            category VARCHAR(100) NOT NULL,
            description TEXT,
            price DECIMAL(10,2) NOT NULL DEFAULT '0.00',
            stock INT(11) NOT NULL DEFAULT '0',
            image_url VARCHAR(255),
            product_condition VARCHAR(50) DEFAULT 'Brand New',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
        
        // Add product_condition if it doesn't already exist in older versions of the table
        if (!$this->db->field_exists('product_condition', 'custom_products')) {
            $this->db->query("ALTER TABLE custom_products ADD COLUMN product_condition VARCHAR(50) DEFAULT 'Brand New' AFTER image_url;");
        }
    }

    // --- FRONTEND METHODS ---

    // Get all distinct categories that have active stock/price
    public function get_active_categories($query = NULL) {
        $this->db->select('category, COUNT(id) as product_count');
        $this->db->from('custom_products');
        $this->db->where('price >', 0);
        $this->db->where('stock >', 0);
        
        if ($query) {
            $this->db->like('category', $query);
        }
        
        $this->db->group_by('category');
        $this->db->order_by('category', 'ASC');
        return $this->db->get()->result();
    }

    // Get all active products in a specific category
    public function get_active_products_by_category($category) {
        $this->db->where('category', $category);
        $this->db->where('price >', 0);
        $this->db->where('stock >', 0);
        $this->db->order_by('id', 'DESC');
        return $this->db->get('custom_products')->result();
    }

    // Get a specific custom product
    public function get_product_by_id($id) {
        return $this->db->get_where('custom_products', ['id' => $id])->row();
    }

    // --- ADMIN METHODS ---

    // Fetch everything regardless of stock/price for Management
    public function get_all_custom_products() {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('custom_products')->result();
    }

    // Get unique categories for dropdown assignment natively
    public function get_all_categories() {
        $this->db->select('category');
        $this->db->distinct();
        $this->db->order_by('category', 'ASC');
        return $this->db->get('custom_products')->result_array();
    }

    // Insert a new product
    public function add_product($data) {
        return $this->db->insert('custom_products', $data);
    }

    // Update product
    public function update_product($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('custom_products', $data);
    }
    
    // Delete product
    public function delete_product($id) {
        $this->db->where('id', $id);
        return $this->db->delete('custom_products');
    }
}
