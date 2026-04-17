<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends CI_Controller {
    public function index() {
        $fields = $this->db->list_fields('orders');
        header('Content-Type: application/json');
        echo json_encode($fields);
    }
}
