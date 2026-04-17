<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lorcana_Import extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Ensure this is only runnable by admin or CLI
        // if (!$this->ion_auth->is_admin()) { show_404(); }
    }

    public function index() {
        echo "<h1>Disney Lorcana Import Tool</h1>";
        echo "<ul>";
        echo "<li><a href='".site_url('lorcana_import/sync_local')."'>Sync from Local JSON (data/lorcana.json)</a></li>";
        echo "<li><hr></li>";
        echo "<li><small>API Sync (Requires Internet & Browser):</small></li>";
        echo "<li><a href='".site_url('lorcana_import/sync_sets')."'>Sync Sets from API</a></li>";
        echo "<li><a href='".site_url('lorcana_import/sync_cards')."'>Sync All Cards from API</a></li>";
        echo "</ul>";
    }

    public function sync_local() {
        $filePath = FCPATH . 'data/lorcana.json';
        if (!file_exists($filePath)) {
            die("Local file not found at: " . $filePath);
        }

        $json = file_get_contents($filePath);
        $cards = json_decode($json);
        if (!$cards) {
            die("Failed to parse JSON file.");
        }

        echo "<h2>Processing " . count($cards) . " cards...</h2>";

        $sets = [];
        $cards_count = 0;

        // First pass: Collect Sets
        foreach ($cards as $card) {
            if (isset($card->Set_ID)) {
                $sets[$card->Set_ID] = [
                    'id' => $card->Set_ID,
                    'name' => $card->Set_Name ?? $card->Set_ID,
                    'set_num' => $card->Set_Num ?? null,
                    'release_date' => null // Local JSON doesn't always have this
                ];
            }
        }

        // Upsert Sets
        foreach ($sets as $set) {
            $sql = "INSERT INTO lorcana_sets (id, name, set_num, release_date) 
                    VALUES (?, ?, ?, ?) 
                    ON DUPLICATE KEY UPDATE name=VALUES(name), set_num=VALUES(set_num)";
            $this->db->query($sql, array_values($set));
        }
        echo "<p>Synced " . count($sets) . " sets.</p>";

        // Second pass: Upsert Cards
        foreach ($cards as $card) {
            $data = [
                'unique_id' => $card->Unique_ID,
                'name' => $card->Name,
                'type' => $card->Type ?? null,
                'set_id' => $card->Set_ID,
                'set_name' => $card->Set_Name ?? null,
                'card_num' => $card->Card_Num ?? null,
                'color' => $card->Color ?? null,
                'rarity' => $card->Rarity ?? null,
                'image_url' => $card->Image ?? null,
                'cost' => $card->Cost ?? 0,
                'inkable' => ($card->Inkable ?? false) ? 1 : 0,
                'strength' => $card->Strength ?? 0,
                'willpower' => $card->Willpower ?? 0,
                'lore' => $card->Lore ?? 0,
                'body_text' => $card->Body_Text ?? null,
                'flavor_text' => $card->Flavor_Text ?? null,
                'franchise' => $card->Franchise ?? null,
                'artist' => $card->Artist ?? null
            ];

            $sql = "INSERT INTO lorcana_cards (unique_id, name, type, set_id, set_name, card_num, color, rarity, image_url, cost, inkable, strength, willpower, lore, body_text, flavor_text, franchise, artist) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) 
                    ON DUPLICATE KEY UPDATE 
                        name=VALUES(name), 
                        type=VALUES(type), 
                        set_id=VALUES(set_id), 
                        set_name=VALUES(set_name), 
                        card_num=VALUES(card_num), 
                        color=VALUES(color), 
                        rarity=VALUES(rarity), 
                        image_url=VALUES(image_url), 
                        cost=VALUES(cost), 
                        inkable=VALUES(inkable), 
                        strength=VALUES(strength), 
                        willpower=VALUES(willpower), 
                        lore=VALUES(lore), 
                        body_text=VALUES(body_text), 
                        flavor_text=VALUES(flavor_text), 
                        franchise=VALUES(franchise), 
                        artist=VALUES(artist)";
            
            $this->db->query($sql, array_values($data));
            $cards_count++;
        }

        echo "<p>Successfully synced $cards_count Lorcana cards from local JSON.</p>";
        echo "<br><a href='".site_url('lorcana_import')."'>Back to Import Tool</a>";
    }
}
