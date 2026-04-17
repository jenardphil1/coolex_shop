<?php

class Mtg_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        // Now using default database (pokemon)
    }

    // ---------------------------------------------------------
    // ADMIN FUNCTIONS
    // ---------------------------------------------------------

    public function get_all_mtg_sets()
    {
        $this->db->select('setCode as id, setCode as name_en');
        $this->db->from('mtg_cards');
        $this->db->group_by('setCode');
        $this->db->order_by('setCode', 'ASC');
        return $this->db->get()->result();
    }

    public function get_mtg_inventory_by_set($set_id)
    {
        $this->db->select('mtg_cards.*, mtg_cards.setCode as set_name, IFNULL(store_inventory.price, 0.00) as manual_price, IFNULL(store_inventory.stock, 0) as stock');
        $this->db->from('mtg_cards');

        if ($set_id === 'all_stocked') {
            $this->db->join('store_inventory', 'store_inventory.card_id = mtg_cards.uuid', 'inner');
            $this->db->where('store_inventory.category', 'magic');
            $this->db->where('store_inventory.price >', 0);
            $this->db->where('store_inventory.stock >', 0);
        } else {
            $this->db->join('store_inventory', 'store_inventory.card_id = mtg_cards.uuid', 'left');
            $this->db->where('mtg_cards.setCode', $set_id);
            // On a left join, we don't strictly filter category here because we want to see all cards in the set, 
            // but we should ensure that IF there is stock, it's 'magic' stock.
        }

        return $this->db->get()->result();
    }

    public function save_inventory_item($card_id, $price, $stock)
    {
        $this->db->where('card_id', $card_id);
        $this->db->where('category', 'magic');
        $exists = $this->db->get('store_inventory')->row();

        if ($exists) {
            $this->db->where('card_id', $card_id);
            $this->db->where('category', 'magic');
            $this->db->update('store_inventory', ['price' => $price, 'stock' => $stock]);
        } else {
            $this->db->insert('store_inventory', [
                'card_id' => $card_id, 
                'category' => 'magic', 
                'price' => $price, 
                'stock' => $stock
            ]);
        }
    }

    public function delete_inventory_item($card_id) 
    {
        $this->db->where('card_id', $card_id);
        $this->db->where('category', 'magic');
        $this->db->delete('store_inventory');
    }

    // ---------------------------------------------------------
    // STOREFRONT FUNCTIONS
    // ---------------------------------------------------------

    public function get_active_mtg_sets($query = NULL)
    {
        $this->db->select('mtg_cards.setCode as id, IFNULL(mtg_sets.setName, mtg_cards.setCode) as name_en, COUNT(DISTINCT store_inventory.card_id) as card_count');
        $this->db->from('mtg_cards');
        $this->db->join('store_inventory', 'store_inventory.card_id = mtg_cards.uuid', 'inner');
        $this->db->join('mtg_sets', 'mtg_sets.setCode = mtg_cards.setCode', 'left');
        $this->db->where('store_inventory.category', 'magic');
        $this->db->where('store_inventory.stock >', 0);

        // Search Filter
        if ($query) {
            $this->db->group_start();
            $this->db->like('mtg_sets.setName', $query);
            $this->db->or_like('mtg_cards.setCode', $query);
            $this->db->group_end();
        }

        $this->db->group_by('mtg_cards.setCode');
        $this->db->order_by('mtg_cards.setCode', 'ASC');
        return $this->db->get()->result();
    }

    public function get_latest_mtg_sets($limit = 5)
    {
        // Optimization: Start from store_inventory (small) instead of mtg_cards (huge)
        $this->db->select('mtg_cards.setCode as id, IFNULL(mtg_sets.setName, mtg_cards.setCode) as name_en, MAX(mtg_cards.originalReleaseDate) as latest_release');
        $this->db->from('store_inventory');
        $this->db->join('mtg_cards', 'mtg_cards.uuid = store_inventory.card_id', 'inner');
        $this->db->join('mtg_sets', 'mtg_sets.setCode = mtg_cards.setCode', 'left');
        $this->db->where('store_inventory.category', 'magic');
        $this->db->where('store_inventory.stock >', 0);
        $this->db->group_by('mtg_cards.setCode');
        $this->db->order_by('latest_release', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function get_active_mtg_cards_by_set($set_id)
    {
        $this->db->select('mtg_cards.*, store_inventory.price as manual_price, store_inventory.stock as stock');
        $this->db->from('mtg_cards');
        $this->db->join('store_inventory', 'store_inventory.card_id = mtg_cards.uuid', 'inner');
        $this->db->where('store_inventory.category', 'magic');
        $this->db->where('mtg_cards.setCode', $set_id);
        $this->db->where('store_inventory.stock >', 0);
        return $this->db->get()->result();
    }

    public function get_mtg_set_info($setCode)
    {
        $this->db->select('setCode as id, setCode as name_en');
        $this->db->from('mtg_cards');
        $this->db->where('setCode', $setCode);
        $this->db->limit(1);
        return $this->db->get()->row();
    }

    public function get_mtg_card_by_id($uuid)
    {
        $this->db->select('mtg_cards.*, mtg_cards.name as name_en, store_inventory.price as manual_price, store_inventory.stock as stock, store_inventory.custom_image, IFNULL(mtg_sets.setName, mtg_cards.setCode) as set_name');
        $this->db->from('mtg_cards');
        $this->db->join('store_inventory', 'store_inventory.card_id = mtg_cards.uuid', 'inner');
        $this->db->join('mtg_sets', 'mtg_sets.setCode = mtg_cards.setCode', 'left');
        $this->db->where('store_inventory.category', 'magic');
        $this->db->where('mtg_cards.uuid', $uuid);
        return $this->db->get()->row();
    }

    public function get_active_mtg_cards_by_query($query = NULL)
    {
        if (empty($query)) return [];

        $this->db->select('mtg_cards.*, mtg_sets.setName as set_name, store_inventory.price as manual_price, store_inventory.stock as stock');
        $this->db->from('mtg_cards');
        $this->db->join('store_inventory', 'store_inventory.card_id = mtg_cards.uuid', 'inner');
        $this->db->join('mtg_sets', 'mtg_sets.setCode = mtg_cards.setCode', 'left');
        $this->db->where('store_inventory.category', 'magic');
        $this->db->where('store_inventory.stock >', 0);
        
        $this->db->group_start();
        $this->db->like('mtg_cards.name', $query);
        $this->db->group_end();

        $this->db->order_by('mtg_cards.name', 'ASC');
        $this->db->limit(20);
        return $this->db->get()->result();
    }

}
