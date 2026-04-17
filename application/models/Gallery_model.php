<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        
        // Auto-initialize the product_images table to store Amazon-style secondary images.
        $this->db->query("CREATE TABLE IF NOT EXISTS product_images (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            card_id VARCHAR(255) NOT NULL,
            category VARCHAR(50) NOT NULL DEFAULT 'pokemon',
            image_path VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX (card_id),
            INDEX (category)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    }

    public function get_images_by_product($card_id, $category) {
        $this->db->where('card_id', $card_id);
        $this->db->where('category', $category);
        $this->db->order_by('id', 'ASC');
        return $this->db->get('product_images')->result();
    }

    public function get_image_by_id($id) {
        return $this->db->get_where('product_images', ['id' => $id])->row();
    }

    public function add_product_image($data) {
        return $this->db->insert('product_images', $data);
    }

    public function delete_product_image($id) {
        $this->db->where('id', $id);
        return $this->db->delete('product_images');
    }
}
