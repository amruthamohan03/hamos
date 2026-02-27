
<?php

/*
 *  * Scheme
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : scheme_t
 * @function   : Insertion, Updation, Deletion of Schemes
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Scheme extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Scheme',
                            'is_active'         => 'scheme',
                            'main_heading'      => 'Manage Scheme',
                            'form_heading'      => 'Scheme',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Scheme List',
                            'breadcrumbs1'      => 'Scheme',
                            'breadcrumbs2'      => 'New Entry'
                    );
        
        $data['records'] = $this->CoreModel->selectRecord('*', 'scheme_t', array('is_active' => 'Y'), array());
        
        $data['main_content'] = 'home/form_scheme';
        $this->load->view('templates/standard', $data);
    }
    
    function crudData($action) {
        $db_data = array();
        $table   = 'scheme_t';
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
