<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class OnePiece_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Get all sets that have at least one card with price > 0 and stock > 0
    public function get_active_onepiece_sets($query = NULL) {
        $this->db->select('os.*, COUNT(oc.id) as card_count');
        $this->db->from('onepiece_sets os');
        $this->db->join('onepiece_cards oc', 'os.id = oc.set_id');
        $this->db->where('oc.price >', 0);
        $this->db->where('oc.stock >', 0);

        if ($query) {
            $this->db->group_start();
            $this->db->like('os.name', $query);
            $this->db->or_like('os.id', $query);
            $this->db->group_end();
        }

        $this->db->group_by('os.id');
        $this->db->order_by('os.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_onepiece_set_by_id($id) {
        return $this->db->get_where('onepiece_sets', ['id' => $id])->row();
    }

    // Get cards in a set that have price > 0 and stock > 0
    public function get_active_onepiece_cards_by_set($set_id) {
        $this->db->where('set_id', $set_id);
        $this->db->where('price >', 0);
        $this->db->where('stock >', 0);
        $this->db->order_by('card_id', 'ASC');
        return $this->db->get('onepiece_cards')->result();
    }

    public function get_onepiece_card_by_id($card_id) {
        $this->db->select('onepiece_cards.*, onepiece_sets.name as set_name');
        $this->db->from('onepiece_cards');
        $this->db->join('onepiece_sets', 'onepiece_sets.id = onepiece_cards.set_id', 'left');
        $this->db->where('onepiece_cards.card_id', $card_id);
        return $this->db->get()->row();
    }

    /**
     * Dynamic search for active/in-stock One Piece cards
     */
    public function get_active_onepiece_cards_by_query($query = null, $limit = 20) {
        if (empty($query)) return [];

        $this->db->select('onepiece_cards.*, onepiece_sets.name as set_name');
        $this->db->from('onepiece_cards');
        $this->db->join('onepiece_sets', 'onepiece_sets.id = onepiece_cards.set_id', 'left');
        $this->db->where('onepiece_cards.price >', 0);
        $this->db->where('onepiece_cards.stock >', 0);

        $this->db->group_start();
        $this->db->like('onepiece_cards.name', $query);
        $this->db->group_end();

        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    // Admin: Get all cards for inventory management
    public function get_all_onepiece_cards_by_set($set_id) {
        $this->db->select('onepiece_cards.*, onepiece_sets.name as set_name');
        $this->db->from('onepiece_cards');
        $this->db->join('onepiece_sets', 'onepiece_cards.set_id = onepiece_sets.id', 'left');

        if ($set_id === 'all_stocked') {
            $this->db->where('onepiece_cards.price >', 0);
            $this->db->where('onepiece_cards.stock >', 0);
        } else {
            $this->db->where('onepiece_cards.set_id', $set_id);
        }
        $this->db->order_by('onepiece_cards.card_id', 'ASC');
        return $this->db->get()->result();
    }

    public function update_card_inventory($card_id, $price, $stock) {
        $this->db->where('card_id', $card_id);
        return $this->db->update('onepiece_cards', [
            'price' => $price,
            'stock' => $stock
        ]);
    }

    public function get_all_onepiece_sets() {
        return $this->db->get('onepiece_sets')->result();
    }
}
