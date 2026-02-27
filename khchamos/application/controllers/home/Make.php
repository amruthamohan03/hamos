

<?php
/*
 *  * Make
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : make_t
 * @function   : Insertion, Updation, Deletion of Makes
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Make extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Make',
                            'is_active'         => 'make',
                            'main_heading'      => 'Manage Make',
                            'form_heading'      => 'Make',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Make List',
                            'breadcrumbs1'      => 'Make',
                            'breadcrumbs2'      => 'New Entry'
                    );
        
        $data['records'] = $this->CoreModel->selectRecord('*', 'make_t', array('is_active' => 'Y'), array());
        
        $data['main_content'] = 'home/form_make';
        $this->load->view('templates/standard', $data);
    }
    
    function crudData($action) {
        $db_data = array();
        $table   = 'make_t';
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
