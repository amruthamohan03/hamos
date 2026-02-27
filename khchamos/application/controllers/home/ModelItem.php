

<?php

/*
 *  * ModelItem
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : model_t
 * @function   : Insertion, Updation, Deletion of different Items Models
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ModelItem extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Model',
                            'is_active'         => 'model',
                            'main_heading'      => 'Manage Model',
                            'form_heading'      => 'Model',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Model List',
                            'breadcrumbs1'      => 'Model',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $table                  = 'model_t';
        $condition              = array('model_t.is_active'=>'Y');
        $join                   = array(
                                    array('table' => 'item_t', 'condition' => 'model_t.item_id = item_t.id', 'type' => 'left'),
                                    array('table' => 'make_t', 'condition' => 'model_t.make_id = make_t.id', 'type' => 'left'),
                                   );
        $select                 = "model_t.item_id,model_t.make_id,make_name,item_name, model_t.id, model_name, model_spec";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join); 
        $data['item_names']     = $this->CoreModel->selectData('item_t', '*');
        $data['make_names']     = $this->CoreModel->selectData('make_t', '*');
        $data['main_content']   = 'home/form_item_model';
        $this->load->view('templates/standard', $data);
    }
    function crudData($action) {
        $db_data = array();
        $table   = 'model_t';
        parse_str($this->input->post('db_data'), $db_data); 
        if($action == 'Insertion') {
            unset($db_data['id']);
            $result = $this->CoreModel->insertData($table, $db_data);
            $this->session->set_flashdata('message', 'Data Saved Successfully...!!');
            echo json_encode($result);
        } else if($action == 'Updation') { 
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


