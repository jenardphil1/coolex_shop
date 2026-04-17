<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class OnePiece_Import extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Ensure this is only runnable by admin or CLI if needed
    }

    public function index() {
        echo "<h1>One Piece TCG Import Tool</h1>";
        echo "<ul>";
        echo "<li><a href='".site_url('onepiece_import/sync_local')."'>Sync from Local JSON (sets & cards)</a></li>";
        echo "</ul>";
    }

    public function sync_local() {
        $setsPath = FCPATH . 'data/onepiece_sets.json';
        $cardsPath = FCPATH . 'data/onepiece_cards.json';

        if (!file_exists($setsPath) || !file_exists($cardsPath)) {
            die("Local files not found in data/ directory.");
        }

        // Sync Sets
        $setsJson = file_get_contents($setsPath);
        $setsData = json_decode($setsJson);
        if ($setsData) {
            foreach ($setsData as $set) {
                $data = [
                    'id' => $set->set_id,
                    'name' => $set->set_name
                ];
                $sql = "INSERT INTO onepiece_sets (id, name) VALUES (?, ?) 
                        ON DUPLICATE KEY UPDATE name=VALUES(name)";
                $this->db->query($sql, array_values($data));
            }
            echo "<p>Synced " . count($setsData) . " One Piece sets.</p>";
        }

        // Sync Cards
        $cardsJson = file_get_contents($cardsPath);
        $cardsData = json_decode($cardsJson);
        if ($cardsData) {
            $cards_count = 0;
            foreach ($cardsData as $card) {
                $data = [
                    'card_id' => $card->card_set_id,
                    'name' => $card->card_name,
                    'type' => $card->card_type ?? null,
                    'set_id' => $card->set_id,
                    'rarity' => $card->rarity ?? null,
                    'color' => $card->card_color ?? null,
                    'cost' => (isset($card->card_cost) && $card->card_cost !== null && $card->card_cost !== "") ? (int)$card->card_cost : null,
                    'power' => (isset($card->card_power) && $card->card_power !== null && $card->card_power !== "") ? (int)$card->card_power : null,
                    'life' => (isset($card->life) && $card->life !== null && $card->life !== "") ? (int)$card->life : null,
                    'attribute' => $card->attribute ?? null,
                    'sub_types' => $card->sub_types ?? null,
                    'counter' => (isset($card->counter_amount) && $card->counter_amount !== null && $card->counter_amount !== "") ? (int)$card->counter_amount : null,
                    'body_text' => $card->card_text ?? null,
                    'image_url' => $card->card_image ?? null
                ];

                $sql = "INSERT INTO onepiece_cards (card_id, name, type, set_id, rarity, color, cost, power, life, attribute, sub_types, counter, body_text, image_url) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) 
                        ON DUPLICATE KEY UPDATE 
                            name=VALUES(name), 
                            type=VALUES(type), 
                            set_id=VALUES(set_id), 
                            rarity=VALUES(rarity), 
                            color=VALUES(color), 
                            cost=VALUES(cost), 
                            power=VALUES(power), 
                            life=VALUES(life), 
                            attribute=VALUES(attribute), 
                            sub_types=VALUES(sub_types), 
                            counter=VALUES(counter), 
                            body_text=VALUES(body_text), 
                            image_url=VALUES(image_url)";
                
                $this->db->query($sql, array_values($data));
                $cards_count++;
            }
            echo "<p>Successfully synced $cards_count One Piece cards.</p>";
        }

        echo "<br><a href='".site_url('onepiece_import')."'>Back to Import Tool</a>";
    }
}
