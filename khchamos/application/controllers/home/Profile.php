<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Profile extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Change Password',
                            'is_active'         => 'scheme',
                            'main_heading'      => 'Change Password',
                            'form_heading'      => 'Change Password',
                            'form_sub_heading'  => '',
                            'breadcrumbs1'      => 'Password',
                            'breadcrumbs2'      => 'Change'
                    );
        $user_id              = $this->session->userdata('user_id');
        $data['password']     = $this->CoreModel->selectRecord('password', 'user_t', array('id' => $user_id), array());
        $data['main_content'] = 'home/form_change_password';
        $this->load->view('templates/standard', $data);
    }
    
    function crudData() {
        $db_data = array();
        $table   = 'user_t';
        $db_data = array( 'password' => $this->input->post('newPassword'));  
        $result  = $this->CoreModel->updateWhere($table, $db_data, 'id', $this->session->userdata('user_id'));
        $this->session->set_flashdata('message', 'Data Saved Successfully...!!');
        echo json_encode($result);
    }

}
