<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Json_m extends CI_Model {

    public function get_item_by_id($item_id) {
        $qry = $this->db->select('*')->from('whole_items')->where('id', $item_id)->get();
        return $qry->result();
    }
    
    public function get_temp_lab_sub_by_id($item_id) {
        $qry = $this->db->select('*')->from('temp_lab_sub')->where('id', $item_id)->get();
        return $qry->result();
    }
    
    public function get_lab_sub_by_id($item_id) {
        $qry = $this->db->select('*')->from('lab_sub')->where('id', $item_id)->get();
        return $qry->result();
    }

}

?>
