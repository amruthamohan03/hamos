<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Message extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Message',
                            'is_active'         => 'message',
                            'main_heading'      => 'Manage Messages',
                            'form_heading'      => 'Message',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Outbox',
                            'breadcrumbs1'      => 'Message',
                            'breadcrumbs2'      => 'New Entry'
                    );
        
        $dist_array = array();
        $district =  $this->CoreModel->selectForReport('*','','district_t',array(),array(),'id','ASC',$limit=NULL,$start=NULL,array());
        foreach($district as $dist){
            $dist_array[$dist->id]  = $dist->district_name;
        }
        $data['dist_array'] = $dist_array;
        $complex_array = array();
        $complex = $this->CoreModel->selectData('complex_t', 'id,complex_name');
        foreach($complex as $comp){
            $complex_array[$comp->id]  = $comp->complex_name;
        }
        
        $court_array = array();
        $court = $this->CoreModel->selectData('court_t', 'id,court_name');
        foreach($court as $court_name){
            $court_array[$court_name->id]  = $court_name->court_name;
        }
        $data['court_array']    = $court_array;
        $data['district_names']      = $this->CoreModel->selectForReport('*','','district_t',array(),array(),'id','ASC',$limit=NULL,$start=NULL,array());
        $select                 = ' is_read, message_t.id, subject, content, message_from,message_to, CAST(message_t.created_at as date) as send_date';
        $condition = array('message_t.is_active' => 'Y','created_by' => $this->session->userdata('user_id') );
        $data['records']      = $this->CoreModel->selectRecord($select, 'message_t', $condition,array());
        $data['main_content'] = 'home/form_message';
        $this->load->view('templates/standard', $data);
    }
    
    function crudData($action) {
        
        $db_data = array();
        $table   = 'message_t';
        parse_str($this->input->post('db_data'), $db_data);
        $court   = $db_data['court_id'];
        $data       = array('message_to'   => $db_data['district_id'].'-'.$db_data['complex_id'].'-'.$db_data['court_id'],
                            'message_from' => $this->session->userdata('district_id').'-'.$this->session->userdata('complex_id').'-'.$this->session->userdata('court_id').'-'.$this->session->userdata('user_id'),
                            'subject'      => $db_data['subject'],
                            'content'      => $db_data['content']);
        if($action == 'Insertion') {
            $result = $this->CoreModel->insertData($table, $data);
            $this->session->set_flashdata('message', 'Message Sent Successfully...!!');
            echo json_encode($result);
        } else if($action == 'Updation') {
            $result = $this->CoreModel->updateWhere($table, $db_data, 'id', $db_data['id']);
            $this->session->set_flashdata('message', 'Updation Successfully...!!');
            echo json_encode($result);
        } else if($action == 'Deletion') {
            $dlete_id   = array_keys($db_data);
            $result     = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $dlete_id[0]);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result);
        }
    }

}
