
<?php

/*
 * Designation
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : designation_t
 * @function   : Insertion, Updation, Deletion of Court Complexes
 * 
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Designation extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Designation',
                            'main_heading'      => 'Manage Designation',
                            'form_heading'      => 'Designation',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Designation List',
                            'breadcrumbs1'      => 'Designation',
                            'breadcrumbs2'      => 'New Entry'
                    );
        
        $data['records'] = $this->CoreModel->selectRecord('*', 'designation_t', array('is_active' => 'Y'), array());
        
        $data['main_content'] = 'home/form_designation';
        $this->load->view('templates/standard', $data);
    }
    
    function crudData($action) {
        $db_data    = array();
        $table      = 'designation_t';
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
            $result = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $dlete_id[0]);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result);
        }
    }

}