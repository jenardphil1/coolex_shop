<?php

class Store_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'sets';
    }



    public function get_all_sets()
    {
        // Sorts the table by release_date going UP (Ascending)
        $this->db->order_by('release_date', 'ASC');
        return $this->db->get('sets')->result();
    }

    public function get_set_by_id($set_id)
    {
        $this->db->where('id', $set_id);
        return $this->db->get('sets')->row();
    }

    public function get_cards_by_set($set_id)
    {
        // 1. Grab everything about the card, PLUS the price and stock from the inventory table
        $this->db->select('cards.*, store_inventory.price as manual_price, store_inventory.stock as stock');
        $this->db->from('cards');
        // 2. INNER JOIN strictly requires it to be in the inventory physically
        $this->db->join('store_inventory', 'store_inventory.card_id = cards.id', 'inner');

        $this->db->where('store_inventory.category', 'pokemon');
        $this->db->where('cards.set_id', $set_id);
        $this->db->where('store_inventory.stock >', 0);
        return $this->db->get()->result();
    }

    public function get_card_by_id($id)
    {
        $this->db->select('cards.*, store_inventory.price as manual_price, store_inventory.stock as stock, store_inventory.custom_image, sets.name_en as set_name');
        $this->db->from('cards');
        $this->db->join('store_inventory', 'store_inventory.card_id = cards.id', 'inner');
        $this->db->join('sets', 'sets.id = cards.set_id', 'left'); // Left Join ensures we dynamically load Set metadata!

        $this->db->where('store_inventory.category', 'pokemon');
        $this->db->where('cards.id', $id);
        return $this->db->get()->row();
    }

    public function get_active_sets_only($query = NULL)
    {
        // Grab all the columns from the sets table, plus a COUNT of unique cards in stock
        $this->db->select('sets.*, COUNT(DISTINCT store_inventory.card_id) as card_count');

        // Start at the sets table
        $this->db->from('sets');

        // 1st Join: Connect the Sets to the Cards
        $this->db->join('cards', 'cards.set_id = sets.id', 'inner');

        // 2nd Join: Connect the Cards to your shiny new Inventory table
        $this->db->join('store_inventory', 'store_inventory.card_id = cards.id', 'inner');

        // The Filter: Only keep rows where you physically have 1 or more in stock!
        $this->db->where('store_inventory.category', 'pokemon');
        $this->db->where('store_inventory.stock >', 0);

        // Search Filter
        if ($query) {
            $this->db->group_start();
            $this->db->like('sets.name_en', $query);
            $this->db->or_like('sets.id', $query);
            $this->db->group_end();
        }

        // The Collapse: Squish duplicates together so "151" only prints once on the screen
        $this->db->group_by('sets.id');

        // (Optional) Sort by release date so the newest sets appear at the top
        $this->db->order_by('sets.release_date', 'DESC');

        // Build the query and return the array!
        return $this->db->get()->result();
    }

    public function get_latest_pokemon_sets($limit = 5)
    {
        // Optimization: Start from store_inventory (small) instead of sets/cards (large)
        $this->db->select('sets.*');
        $this->db->from('store_inventory');
        $this->db->join('cards', 'cards.id = store_inventory.card_id', 'inner');
        $this->db->join('sets', 'sets.id = cards.set_id', 'inner');
        $this->db->where('store_inventory.category', 'pokemon');
        $this->db->where('store_inventory.stock >', 0);
        $this->db->group_by('sets.id');
        $this->db->order_by('sets.release_date', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function get_active_cards_by_query($query = NULL)
    {
        if (empty($query)) return [];

        $this->db->select('cards.*, store_inventory.price as manual_price, store_inventory.stock as stock, sets.name_en as set_name');
        $this->db->from('cards');
        $this->db->join('store_inventory', 'store_inventory.card_id = cards.id', 'inner');
        $this->db->join('sets', 'sets.id = cards.set_id', 'left');
        $this->db->where('store_inventory.category', 'pokemon');
        $this->db->where('store_inventory.stock >', 0);
        
        $this->db->group_start();
        $this->db->like('cards.name_en', $query);
        $this->db->group_end();

        $this->db->order_by('cards.name_en', 'ASC');
        $this->db->limit(20);
        return $this->db->get()->result();
    }

    /**
     * FEATURED CARDS (For Landing Page)
     * Mixes Pokémon, Magic, and potentially others
     */
    public function get_featured_cards($limit = 6)
    {
        $featured = [];

        // 1. Get Latest In-Stock Pokémon
        $this->db->select('cards.id as card_id, cards.name_en as name, store_inventory.price, store_inventory.stock, store_inventory.custom_image, sets.name_en as set_name, "pokemon" as type');
        $this->db->from('store_inventory');
        $this->db->join('cards', 'cards.id = store_inventory.card_id', 'inner');
        $this->db->join('sets', 'sets.id = cards.set_id', 'left');
        $this->db->where('store_inventory.category', 'pokemon');
        $this->db->where('store_inventory.stock >', 0);
        $this->db->order_by('RAND()');
        $this->db->limit(2);
        $pokemon = $this->db->get()->result();

        foreach($pokemon as $p) {
            if (!empty($p->custom_image)) {
                $p->image_url = base_url($p->custom_image);
            } else {
                $p->image_url = 'https://images.pokemontcg.io/' . str_replace('-', '/', $p->card_id) . '_hires.png';
            }
        }
        $featured = array_merge($featured, $pokemon);

        // 2. Get 4 Random In-Stock Magic
        $this->db->select('mtg_cards.uuid as card_id, mtg_cards.name as name, store_inventory.price, store_inventory.stock, mtg_cards.setCode as set_name, "" as image_url, "magic" as type');
        $this->db->from('store_inventory');
        $this->db->join('mtg_cards', 'mtg_cards.uuid = store_inventory.card_id', 'inner');
        $this->db->where('store_inventory.category', 'magic');
        $this->db->where('store_inventory.stock >', 0);
        $this->db->order_by('RAND()');
        $this->db->limit(2);
        $magic = $this->db->get()->result();
        
        // Add Magic image logic (scryfall style)
        foreach($magic as $m) {
            $m->image_url = "https://api.scryfall.com/cards/named?exact=" . urlencode($m->name) . "&set=" . urlencode($m->set_name) . "&format=image&version=normal";
        }
        $featured = array_merge($featured, $magic);

        // 3. Get 2 Random In-Stock Lorcana
        $this->db->select('unique_id as card_id, name, price, stock, image_url, id as set_name, "lorcana" as type');
        $this->db->from('lorcana_cards');
        $this->db->where('price >', 0);
        $this->db->where('stock >', 0);
        $this->db->order_by('RAND()');
        $this->db->limit(1);
        $lorcana = $this->db->get()->result();
        $featured = array_merge($featured, $lorcana);

        // 4. Get 2 Random In-Stock One Piece
        $this->db->select('card_id, name, price, stock, image_url, set_id as set_name, "onepiece" as type');
        $this->db->from('onepiece_cards');
        $this->db->where('price >', 0);
        $this->db->where('stock >', 0);
        $this->db->order_by('RAND()');
        $this->db->limit(1);
        $onepiece = $this->db->get()->result();
        $featured = array_merge($featured, $onepiece);

        return $featured;
    }
}