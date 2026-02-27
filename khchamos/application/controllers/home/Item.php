
<?php

/*
 * * Item
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : item_t
 * @function   : Insertion, Updation, Deletion of Items
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Item extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Item',
                            'is_active'         => 'item',
                            'main_heading'      => 'Manage Item',
                            'form_heading'      => 'Item',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Item List',
                            'breadcrumbs1'      => 'Item',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $item_names           = $this->CoreModel->selectData('item_t', '*');
        $data['item_names']   = $item_names;
        $parent_items = array();
        foreach ($item_names as $items){
            $data['parent_items'][$items->id] = $items->item_name;
        }
        $data['records']      = $this->CoreModel->selectRecord('*', 'item_t', array('is_active' => 'Y'), array());
        $data['main_content'] = 'home/form_item';
        $this->load->view('templates/standard', $data);
    }
    
    function crudData($action) {
        $db_data = array();
        $table   = 'item_t';
        parse_str($this->input->post('db_data'), $db_data);
        if($action == 'Insertion') {
            unset($db_data['id']);
            unset($db_data['item_type_id']);
            $result = $this->CoreModel->insertData($table, $db_data);
            $this->session->set_flashdata('message', 'Data Saved Successfully...!!');
            echo json_encode($result);
        } else if($action == 'Updation') {
            unset($db_data['item_type_id']);
            $result = $this->CoreModel->updateWhere($table, $db_data, 'id', $db_data['id']);
            $this->session->set_flashdata('message', 'Updation Successful...!!');
            echo json_encode($result);
        } else if($action == 'Deletion') {
            $dlete_id = array_keys($db_data);
            $result   = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $dlete_id[0]);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result);
        }
    }

}
