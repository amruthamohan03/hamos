

<?php

/*
 *  * MoveItem
 *
 * @category eCourt Service / District Level
 * @since 23-12-2018
 * @main_table : item_movement_t, distribution_t
 * @function   : trasferItem :- transfer item from one place to another 
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MoveItem extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Item Transfer',
                            'is_active'         => 'item_movement',
                            'main_heading'      => 'Manage Item Movement',
                            'form_heading'      => 'Item Movement',
                            'form_sub_heading'  => 'New Transfer',
                            'table_heading'     => 'Recent Transfers',
                            'breadcrumbs1'      => 'Item Movement',
                            'breadcrumbs2'      => 'New Transfer'
                    );

        $data['records']        = $this->CoreModel->selectData('scheme_t', '*');
        $data['item_names']     = $this->CoreModel->selectData('item_t', '*');
        $join                   = array(
                                        array('table' => 'item_t', 'condition' => 'item_movement_t.item_id = item_t.id', 'type' => 'left'),
                                        array('table' => 'make_t', 'condition' => 'item_movement_t.make_id = make_t.id', 'type' => 'left'),
                                        array('table' => 'model_t', 'condition' => 'item_movement_t.model_id = model_t.id', 'type' => 'left'),
                                        array('table' => 'court_t as ft', 'condition' => 'item_movement_t.from_court_id = ft.id', 'type' => 'left'),
                                        array('table' => 'court_t as tt', 'condition' => 'item_movement_t.to_court_id = tt.id', 'type' => 'left')
                                        );
        $table                  = 'item_movement_t';
        $condition              = array('item_movement_t.is_active' => 'Y');
        $selected_fields        = 'transfer_date, item_name,model_name,make_name,ft.court_name as from_court,tt.court_name as to_court, item_movement_t.id,from_court_id,to_court_id';
        $data['records']        = $this->CoreModel->selectRecord($selected_fields, $table, $condition, $join); 
        $data['main_content']   = 'home/form_item_movement';
        $this->load->view('templates/standard', $data);
    }

    function trasferItem() {
        $table   = 'item_movement_t';
        parse_str($this->input->post('db_data'), $db_data); 
        $count   = count($db_data['distribution_id']);
            for($i=0; $i<$count; $i++) {
                $distribution_id= $db_data['distribution_id'][$i];
                $insert_data    = array(
                                    'from_court_id'       => $db_data['from_court_id'],
                                    'to_court_id'         => $db_data['to_court_id'],
                                    'model_id'            => $db_data['model_id_'.$distribution_id],
                                    'item_id'             => $db_data['item_id_'.$distribution_id],
                                    'make_id'             => $db_data['make_id_'.$distribution_id],
                                    'serial_no'           => $db_data['serial_no_'.$distribution_id],
                                    'transfer_date'       => date('Y-m-d')
                                    );
                $update_data    = array(
                                    'currently_at'        => $db_data['to_court_id']
                                    );
                $result         = $this->CoreModel->insertData($table, $insert_data);
                $result2        = $this->CoreModel->updateWhere('distribution_t', $update_data, 'id', $db_data['distribution_id'][$i]);
            }
			$this->session->set_flashdata('message', 'Item Moved Successfully...!!');
            echo json_encode($result);
    }

}
