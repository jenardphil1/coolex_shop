<?php

class Admin_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'sets';
    }

    public function add($data)
    {
        $this->db->insert($this->table, $data);
    }
    
    public function get_all_sets()
    {
        // Gets everything from the 'sets' table
        return $this->db->get('sets')->result();
    }

    public function get_inventory_cards_by_set($set_id)
    {
        $this->db->select('cards.*, sets.name_en as set_name, IFNULL(store_inventory.price, 0.00) as manual_price, IFNULL(store_inventory.stock, 0) as stock');
        $this->db->from('cards');
        $this->db->join('sets', 'cards.set_id = sets.id', 'left');

        if ($set_id === 'all_stocked') {
            // Show absolutely EVERYTHING the user has manually priced/stocked across ALL sets!
            $this->db->join('store_inventory', 'store_inventory.card_id = cards.id', 'inner');
            $this->db->where('store_inventory.category', 'pokemon');
            $this->db->where('store_inventory.price >', 0);
            $this->db->where('store_inventory.stock >', 0);
        } else {
            // Standard left join for a specific set to allow adding new stock from scratch
            $this->db->join('store_inventory', "store_inventory.card_id = cards.id AND store_inventory.category = 'pokemon'", 'left');
            $this->db->where('cards.set_id', $set_id);
        }

        return $this->db->get()->result();
    }

    public function save_inventory_item($card_id, $price, $stock)
    {
        $this->db->where('card_id', $card_id);
        $this->db->where('category', 'pokemon');
        $exists = $this->db->get('store_inventory')->row();

        if ($exists) {
            $this->db->where('card_id', $card_id);
            $this->db->where('category', 'pokemon');
            $this->db->update('store_inventory', ['price' => $price, 'stock' => $stock]);
        } else {
            $this->db->insert('store_inventory', [
                'card_id' => $card_id, 
                'category' => 'pokemon', 
                'price' => $price, 
                'stock' => $stock
            ]);
        }
    }

    public function delete_inventory_item($card_id) 
    {
        $this->db->where('card_id', $card_id);
        $this->db->where('category', 'pokemon');
        $this->db->delete('store_inventory');
    }

    /* =========================================================
       IMAGE GALLERY DATABASE LOGIC
       ========================================================= */

    public function get_universal_card($card_id, $category = 'pokemon') {
        if ($category === 'pokemon') {
            $this->db->select('name_en');
            $this->db->where('id', $card_id);
            $card = $this->db->get('cards')->row();
        } elseif ($category === 'magic') {
            $this->db->select('name as name_en');
            $this->db->where('uuid', $card_id);
            $card = $this->db->get('mtg_cards')->row();
        } elseif ($category === 'lorcana') {
            $this->db->select('name as name_en');
            $this->db->where('unique_id', $card_id);
            $card = $this->db->get('lorcana_cards')->row();
        } elseif ($category === 'onepiece') {
            $this->db->select('name as name_en');
            $this->db->where('card_id', $card_id);
            $card = $this->db->get('onepiece_cards')->row();
        } elseif ($category === 'custom') {
            $this->db->select('name as name_en');
            $this->db->where('id', $card_id);
            $card = $this->db->get('custom_products')->row();
        }
        
        if (!empty($card)) {
            $card->id = $card_id;
            return $card;
        }
        return null;
    }

    public function get_card_images($card_id) {
        $this->db->where('card_id', $card_id);
        $this->db->order_by('created_at', 'ASC');
        return $this->db->get('card_images')->result();
    }

    public function insert_image($card_id, $image_path) {
        $this->db->insert('card_images', ['card_id' => $card_id, 'image_path' => $image_path]);
    }

    public function get_image($img_id) {
        $this->db->where('id', $img_id);
        return $this->db->get('card_images')->row();
    }

    public function delete_image($img_id) {
        $this->db->where('id', $img_id);
        $this->db->delete('card_images');
    }

    public function get_dashboard_stats()
    {
        // 1. Total Revenue (Sum of all completed/paid orders)
        $this->db->select_sum('total_amount', 'revenue');
        $revenue = $this->db->get('orders')->row()->revenue ?? 0;

        // 2. Total Orders
        $orders_count = $this->db->count_all('orders');

        // 3. Customers (verified accounts, excluding admins)
        $this->db->where('is_admin', 0);
        $customers_count = $this->db->count_all_results('customers');

        // 4. Active SKUs (Cards with stock > 0 across ALL TCG categories)
        // Pokemon & Magic (Counted together in store_inventory)
        $this->db->where('stock >', 0);
        $inventory_skus = $this->db->count_all_results('store_inventory');
        
        // Lorcana
        $this->db->where('stock >', 0);
        $lorcana_skus = $this->db->count_all_results('lorcana_cards');
        
        // One Piece
        $this->db->where('stock >', 0);
        $onepiece_skus = $this->db->count_all_results('onepiece_cards');
        
        $total_skus = $inventory_skus + $lorcana_skus + $onepiece_skus;

        return [
            'revenue'   => $revenue,
            'orders'    => $orders_count,
            'customers' => $customers_count,
            'skus'      => $total_skus
        ];
    }
}