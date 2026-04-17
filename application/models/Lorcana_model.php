<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lorcana_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get all Lorcana sets (MTG Style naming for Store Controller)
     */
    public function get_active_lorcana_sets($query = null) {
        $this->db->select('lorcana_sets.*, COUNT(DISTINCT lorcana_cards.unique_id) as card_count');
        $this->db->distinct();
        $this->db->from('lorcana_sets');
        $this->db->join('lorcana_cards', 'lorcana_cards.set_id = lorcana_sets.id', 'inner');
        $this->db->where('lorcana_cards.price >', 0);
        $this->db->where('lorcana_cards.stock >', 0);
        
        if ($query) {
            $this->db->group_start();
            $this->db->like('lorcana_sets.name', $query);
            $this->db->or_like('lorcana_sets.id', $query);
            $this->db->group_end();
        }
        $this->db->group_by('lorcana_sets.id');
        $this->db->order_by('lorcana_sets.release_date', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get a specific Lorcana set by ID
     */
    public function get_lorcana_set_info($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('lorcana_sets');
        return $query->row();
    }

    /**
     * Get all cards in a specific Lorcana set
     */
    public function get_active_lorcana_cards_by_set($set_id) {
        $this->db->where('set_id', $set_id);
        $this->db->where('price >', 0);
        $this->db->where('stock >', 0);
        $this->db->order_by('card_num', 'ASC');
        $query = $this->db->get('lorcana_cards');
        return $query->result();
    }

    /**
     * Get a single card by its unique ID
     */
    public function get_lorcana_card_by_id($unique_id) {
        $this->db->select('lorcana_cards.*, lorcana_sets.name as set_name');
        $this->db->from('lorcana_cards');
        $this->db->join('lorcana_sets', 'lorcana_sets.id = lorcana_cards.set_id', 'left');
        $this->db->where('lorcana_cards.unique_id', $unique_id);
        return $this->db->get()->row();
    }

    /**
     * Dynamic search for active/in-stock Lorcana cards
     */
    public function get_active_lorcana_cards_by_query($query = null, $limit = 20) {
        if (empty($query)) return [];
        
        $this->db->select('lorcana_cards.*, lorcana_sets.name as set_name');
        $this->db->from('lorcana_cards');
        $this->db->join('lorcana_sets', 'lorcana_sets.id = lorcana_cards.set_id', 'left');
        $this->db->where('lorcana_cards.price >', 0);
        $this->db->where('lorcana_cards.stock >', 0);
        
        $this->db->group_start();
        $this->db->like('lorcana_cards.name', $query);
        $this->db->group_end();
        
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    /**
     * Update card inventory/price (for admin use)
     */
    public function update_card($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('lorcana_cards', $data);
    }

    public function get_latest_lorcana_sets($limit = 10) {
        $this->db->select('lorcana_sets.*');
        $this->db->distinct();
        $this->db->from('lorcana_sets');
        $this->db->join('lorcana_cards', 'lorcana_cards.set_id = lorcana_sets.id', 'inner');
        $this->db->where('lorcana_cards.price >', 0);
        $this->db->where('lorcana_cards.stock >', 0);
        $this->db->order_by('lorcana_sets.release_date', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    // --- ADMIN AJAX FUNCTIONS ---

    public function get_lorcana_inventory_by_set($set_id) {
        $this->db->select('lorcana_cards.*, lorcana_sets.name as set_name');
        $this->db->from('lorcana_cards');
        $this->db->join('lorcana_sets', 'lorcana_cards.set_id = lorcana_sets.id', 'left');

        if ($set_id === 'all_stocked') {
            $this->db->where('lorcana_cards.price >', 0);
            $this->db->where('lorcana_cards.stock >', 0);
        } else {
            $this->db->where('lorcana_cards.set_id', $set_id);
        }
        $this->db->order_by('lorcana_cards.card_num', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    public function save_inventory_item($card_id, $price, $stock) {
        $this->db->where('unique_id', $card_id);
        return $this->db->update('lorcana_cards', [
            'price' => $price,
            'stock' => $stock
        ]);
    }

    public function get_all_lorcana_sets() {
        $this->db->order_by('release_date', 'DESC');
        return $this->db->get('lorcana_sets')->result();
    }
}
