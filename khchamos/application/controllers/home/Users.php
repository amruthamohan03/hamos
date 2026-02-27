
<?php

/*
 *  * Users
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : user_t
 * @function   : Insertion, Updation, Deletion of Users
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Users extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Users',
                            'is_active'         => 'users',
                            'main_heading'      => 'Manage Users',
                            'form_heading'      => 'Users',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Users List',
                            'breadcrumbs1'      => 'Users',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $table                  = 'user_t';
        $condition              = array('user_t.is_active'=>'Y');
        $join                   = array(
                                    array('table' => 'user_type_t', 'condition' => 'user_t.user_type_id = user_type_t.id', 'type' => 'left'),
                                   );
        $select                 = "user_type_id, user_t.id, user_type_name, username, name, district_id ,complex_id, court_id";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join); 
        $data['user_types']     = $this->CoreModel->selectData('user_type_t', '*');
        $data['main_content']   = 'home/form_users';
        $this->load->view('templates/standard', $data);
    }
    function crudData($action) {
        $db_data = array();
        parse_str($this->input->post('db_data'), $db_data);
        if($action == 'Insertion') {
            unset($db_data['id']);
            $result = $this->CoreModel->insertData('user_t', $db_data);
            $this->session->set_flashdata('message', 'Data Saved Successfully...!!');
            echo json_encode($result);
        } else if($action == 'Updation') {
            $result = $this->CoreModel->updateWhere('user_t', $db_data, 'id', $db_data['id']);
            $this->session->set_flashdata('message', 'Updation Successful...!!');
            echo json_encode($result);
        } else if($action == 'Deletion') {
            $dlete_id = array_keys($db_data);
            $result   = $this->CoreModel->updateWhere('user_t', array('is_active' => 'N'), 'id', $dlete_id[0]);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result);
        }
    }
    
    function districtUsers() {
        $data   =   array(  'title'             => 'Home | Users',
                            'is_active'         => 'users',
                            'main_heading'      => 'Manage Users',
                            'form_heading'      => 'Users',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Users List',
                            'breadcrumbs1'      => 'Users',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $table                  = 'user_t';
        $condition              = array('user_t.is_active'=>'Y', 'user_t.district_id' => $this->session->userdata('district_id'));
        $join                   = array(
                                    array('table' => 'user_type_t', 'condition' => 'user_t.user_type_id = user_type_t.id', 'type' => 'left'),
                                   );
        $select                 = "user_type_id, user_t.id, user_type_name, username, name, district_id ,complex_id, court_id";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join); 
        $data['district']       = $this->CoreModel->selectRecord('district_name, id', 'district_t', array('id' => $this->session->userdata('district_id'), 'is_active'=>'Y')); 
        $data['user_types']     = $this->CoreModel->selectData('user_type_t', '*');
        $data['main_content']   = 'home/form_district_users';
        $this->load->view('templates/standard', $data);
    }
    
    function crudDataDistrict($action) {
        $db_data = array();
        parse_str($this->input->post('db_data'), $db_data);
        if($action == 'Insertion') {
            unset($db_data['id']);
            $result = $this->CoreModel->insertData('user_t', $db_data);
            echo json_encode($result);
        } else if($action == 'Updation') {
            $result = $this->CoreModel->updateWhere('user_t', $db_data, 'id', $db_data['id']);
            echo json_encode($result);
        } else if($action == 'Deletion') {
            $dlete_id = array_keys($db_data);
            $result   = $this->CoreModel->updateWhere('user_t', array('is_active' => 'N'), 'id', $dlete_id[0]);
            echo json_encode($result);
        }
    }

}
