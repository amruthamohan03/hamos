
<?php

/*
 *  * MaintenanceType
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : maintenance_type_t
 * @function   : Insertion, Updation, Deletion of MaintenanceTypes
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MaintenanceType extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Maintenance Type',
                            'is_active'         => 'maintenance _type',
                            'main_heading'      => 'Manage Maintenance Type',
                            'form_heading'      => 'Maintenance Type',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Maintenance Type List',
                            'breadcrumbs1'      => 'Maintenance Type',
                            'breadcrumbs2'      => 'New Entry'
                    );
        
        $data['records'] = $this->CoreModel->selectRecord('*', 'maintenance_type_t', array('is_active' => 'Y'),array());
        
        $data['main_content'] = 'home/form_maintenance_type';
        $this->load->view('templates/standard', $data);
    }
    
    function crudData($action) {
        $db_data = array();
        $table   = 'maintenance_type_t';
        parse_str($this->input->post('db_data'), $db_data);
        if($action == 'Insertion') {
            unset($db_data['id']);
            $result = $this->CoreModel->insertData($table, array('maintenance_type_name' => $db_data['maintenance_type_name']));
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