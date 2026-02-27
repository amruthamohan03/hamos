

<?php

/*
 *  * Staff
 *
 * @category eCourt Service / District Level
 * @since 23-12-2018
 * @main_table : staff_t
 * @function   : Insertion, Updation, Deletion of Staffs
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Staff extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Staff',
                            'is_active'         => 'staff',
                            'main_heading'      => 'Manage Staff',
                            'form_heading'      => 'Staff',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Staff List',
                            'breadcrumbs1'      => 'Staff',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $table                  = 'staff_t';
        $condition              = array('staff_t.is_active'=>'Y');
        $join                   = array(
                                    array('table' => 'designation_t', 'condition' => 'staff_t.designation_id = designation_t.id', 'type' => 'left'),
                                   );
        $select                 = "jo_code, nodel_status, designation_id,staff_t.id, designation_name, staff_name, contact_no,email_id,address, district_id ,complex_id, court_id, doj";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join); 
        $data['designations']   = $this->CoreModel->selectData('designation_t', '*');
        if($this->session->userdata('user_type_id') == 3) {
            $data['district_names'] = $this->CoreModel->selectForReport('*','','district_t',array('id' => $this->session->userdata('district_id')),array(),'id','ASC',$limit=NULL,$start=NULL,array());
        } else {
            $data['district_names'] = $this->CoreModel->selectForReport('*','','district_t',array(),array(),'id','ASC',$limit=NULL,$start=NULL,array());
        }
        $data['main_content']   = 'home/form_staffs';
        $this->load->view('templates/standard', $data);
    }
    function crudData($action) {
        $db_data    = array();
        $table      = 'staff_t';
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
