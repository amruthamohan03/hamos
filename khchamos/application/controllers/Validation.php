<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Validation extends CI_Controller {


    public function availability() {
        $check_val  = $this->input->post('check_val');
        $condition  = $this->input->post('db_field');
        $condition = array_merge($condition, array('is_active' => 'Y'));
        $table      = $this->input->post('table_name');
        if (isset($check_val)) {
            $val = $this->CoreModel->selectRecord('*', $table, $condition, array());
            if (sizeof($val)) {
                echo json_encode(1);
            } else {
                echo json_encode(0);
            }
        }
    }
    
    public function checkTally() {
        $condition  = $this->input->post('db_field');
        $table      = $this->input->post('table_name');
        $val = $this->CoreModel->selectRecord('*', $table, $condition, array());
        if (sizeof($val)) {
            if(($val[0]->quantity - $val[0]->no_distribution) <= 0) {
                echo json_encode(1);
            } else {
                echo json_encode(0);
            }
        } else {
            echo json_encode(0);
        }
    }
    
}