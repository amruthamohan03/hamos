
<?php

/*
 *  * UserType
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : user_type_t
 * @function   : Insertion, Updation, Deletion of User Types/Roles
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class UserType extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | User Type',
                            'is_active'         => 'user_type',
                            'main_heading'      => 'Manage User Type',
                            'form_heading'      => 'User Type',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'User Type List',
                            'breadcrumbs1'      => 'User Type',
                            'breadcrumbs2'      => 'New Entry'
                    );

        $data['records']      = $this->CoreModel->selectRecord('*', 'user_type_t', array('is_active' => 'Y'), array());
        $data['main_content'] = 'home/form_user_type';
        $this->load->view('templates/standard', $data);
    }

    function crudData($action) {
        $db_data = array();
        parse_str($this->input->post('db_data'), $db_data);
        if($action == 'Insertion') {
            unset($db_data['id']);
            $result = $this->CoreModel->insertData('user_type_t', $db_data);
            $this->session->set_flashdata('message', 'Data Saved Successfully...!!');
            echo json_encode($result);
        } else if($action == 'Updation') {
            $result = $this->CoreModel->updateWhere('user_type_t', $db_data, 'id', $db_data['id']);
            $this->session->set_flashdata('message', 'Updation Successful...!!');
            echo json_encode($result);
        } else if($action == 'Deletion') {
            $dlete_id = array_keys($db_data);
            $result   = $this->CoreModel->updateWhere('user_type_t', array('is_active' => 'N'), 'id', $dlete_id[0]);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result);
        }
    }

}
