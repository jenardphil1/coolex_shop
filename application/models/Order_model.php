<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {

    public function create_order($customer_id, $shipping_address, $phone_number, $total_amount)
    {
        $data = array(
            'customer_id' => $customer_id,
            'shipping_address' => $shipping_address,
            'phone_number' => $phone_number,
            'total_amount' => $total_amount,
            'status' => 'To Pay'
        );

        if ($this->db->insert('orders', $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    public function add_order_items($order_id, $cart_items)
    {
        $order_items_payload = array();

        foreach ($cart_items as $item) {
            $category = isset($item['options']['category']) ? $item['options']['category'] : 'pokemon';
            
            $order_items_payload[] = array(
                'order_id' => $order_id,
                'card_id'  => $item['id'],
                'category' => $category,
                'quantity' => $item['qty'],
                'price'    => $item['price']
            );

            // Deduct stock from the correct physical table
            if ($category === 'pokemon') {
                $this->db->set('stock', 'stock - ' . (int)$item['qty'], FALSE);
                $this->db->where('card_id', $item['id']);
                $this->db->update('store_inventory');
            } elseif ($category === 'magic') {
                $this->db->set('stock', 'stock - ' . (int)$item['qty'], FALSE);
                $this->db->where('card_id', $item['id']);
                $this->db->where('category', 'magic');
                $this->db->update('store_inventory');
            } elseif ($category === 'lorcana') {
                $this->db->set('stock', 'stock - ' . (int)$item['qty'], FALSE);
                $this->db->where('unique_id', $item['id']);
                $this->db->update('lorcana_cards');
            } elseif ($category === 'onepiece') {
                $this->db->set('stock', 'stock - ' . (int)$item['qty'], FALSE);
                $this->db->where('card_id', $item['id']);
                $this->db->update('onepiece_cards');
            } elseif ($category === 'custom') {
                $this->db->set('stock', 'stock - ' . (int)$item['qty'], FALSE);
                $this->db->where('id', $item['id']);
                $this->db->update('custom_products');
            }
        }

        $this->db->insert_batch('order_items', $order_items_payload);
    }

    // ADMIN: Fetch all orders with customer details
    public function get_all_orders()
    {
        $this->db->select('orders.*, customers.first_name, customers.last_name, customers.email');
        $this->db->from('orders');
        $this->db->join('customers', 'customers.id = orders.customer_id');
        $this->db->order_by('orders.id', 'DESC');
        return $this->db->get()->result();
    }

    // ADMIN: Fetch specific order details
    public function get_order_by_id($order_id)
    {
        $this->db->select('orders.*, customers.first_name, customers.last_name, customers.email');
        $this->db->from('orders');
        $this->db->join('customers', 'customers.id = orders.customer_id');
        $this->db->where('orders.id', $order_id);
        return $this->db->get()->row();
    }

    public function get_order_items($order_id)
    {
        $this->db->where('order_id', $order_id);
        return $this->db->get('order_items')->result();
    }

    public function get_orders_by_customer($customer_id)
    {
        $this->db->where('customer_id', $customer_id);
        $this->db->order_by('id', 'DESC');
        return $this->db->get('orders')->result();
    }

    public function get_order_items_detailed($order_id)
    {
        $this->db->where('order_id', $order_id);
        $items = $this->db->get('order_items')->result();
        
        // We fetching names from physical tables based on category
        foreach($items as &$item) {
            $item->name = "Unknown Card"; // Default
            if ($item->category == 'pokemon') {
                $this->db->select('name_en');
                $this->db->from('cards');
                $this->db->where('id', $item->card_id);
                $card = $this->db->get()->row();
                if ($card) $item->name = $card->name_en;
            } else if ($item->category == 'magic') {
                $this->db->select('name');
                $this->db->from('mtg_cards');
                $this->db->where('uuid', $item->card_id);
                $card = $this->db->get()->row();
                if ($card) $item->name = $card->name;
            } else if ($item->category == 'lorcana') {
                $this->db->select('name');
                $this->db->from('lorcana_cards');
                $this->db->where('unique_id', $item->card_id);
                $card = $this->db->get()->row();
                if ($card) $item->name = $card->name;
            } else if ($item->category == 'onepiece') {
                $this->db->select('name');
                $this->db->from('onepiece_cards');
                $this->db->where('card_id', $item->card_id);
                $card = $this->db->get()->row();
                if ($card) $item->name = $card->name;
            } else if ($item->category == 'custom') {
                $this->db->select('name');
                $this->db->from('custom_products');
                $this->db->where('id', $item->card_id);
                $card = $this->db->get()->row();
                if ($card) $item->name = $card->name;
            }
        }
        return $items;
    }

    public function update_order_status($order_id, $new_status)
    {
        // 1. Fetch the OLD status of the order before updating
        $this->db->where('id', $order_id);
        $old_order = $this->db->get('orders')->row();
        if (!$old_order) return false;

        $old_status = $old_order->status;

        // 2. Wrap EVERYTHING in a Database Transaction for safety!
        $this->db->trans_start();

        // 3. Logic: If changing TO 'Cancelled', we INCREMENT (Restock)
        //    Else, if changing FROM 'Cancelled', we DECREMENT (Re-Stock)
        if ($new_status === 'Cancelled' && $old_status !== 'Cancelled') {
            $this->_handle_stock_restoration($order_id, 'increment');
        } elseif ($old_status === 'Cancelled' && $new_status !== 'Cancelled') {
            $this->_handle_stock_restoration($order_id, 'decrement');
        }

        // 4. Perform the actual text-based status update
        $this->db->where('id', $order_id);
        $this->db->update('orders', ['status' => $new_status]);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    /*
     * Private helper to loop items and update the correct physical tables!
     */
    private function _handle_stock_restoration($order_id, $direction = 'increment')
    {
        $items = $this->get_order_items($order_id);
        $operator = ($direction === 'increment') ? ' + ' : ' - ';

        foreach ($items as $item) {
            $qty = (int)$item->quantity;

            if ($item->category === 'pokemon') {
                $this->db->set('stock', 'stock' . $operator . $qty, FALSE);
                $this->db->where('card_id', $item->card_id);
                $this->db->update('store_inventory');
            } elseif ($item->category === 'magic') {
                $this->db->set('stock', 'stock' . $operator . $qty, FALSE);
                $this->db->where('card_id', $item->card_id);
                $this->db->where('category', 'magic');
                $this->db->update('store_inventory');
            } elseif ($item->category === 'lorcana') {
                $this->db->set('stock', 'stock' . $operator . $qty, FALSE);
                $this->db->where('unique_id', $item->card_id);
                $this->db->update('lorcana_cards');
            } elseif ($item->category === 'onepiece') {
                $this->db->set('stock', 'stock' . $operator . $qty, FALSE);
                $this->db->where('card_id', $item->card_id);
                $this->db->update('onepiece_cards');
            } elseif ($item->category === 'custom') {
                $this->db->set('stock', 'stock' . $operator . $qty, FALSE);
                $this->db->where('id', $item->card_id);
                $this->db->update('custom_products');
            }
        }
    }
}
