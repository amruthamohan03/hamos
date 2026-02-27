<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MessageInbox extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Message',
                            'is_active'         => 'message',
                            'main_heading'      => 'Manage Messages',
                            'form_heading'      => 'Message',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Message List',
                            'breadcrumbs1'      => 'Message',
                            'breadcrumbs2'      => 'New Entry'
                    );
        
        
        $user_type_id       = $this->session->userdata('user_type_id');
        $complex_id         = $this->session->userdata('complex_id');
        $district_id        = $this->session->userdata('district_id');
        $court_id           = $this->session->userdata('court_id');
        $user_id            = $this->session->userdata('user_id');
        if($user_type_id == 4) {
            $sql = "select s.*,fc.court_name as from_court, fx.complex_name as from_complex, fd.district_name as from_district from "
                    . "("
                        . "SELECT  message_t.id,"
                        . "subject, content, "
                        . "message_from, "
                        . "created_by, is_read,"
                        . "message_t.created_at as send_date, "
                        . "split_part(message_to,'-',1)::int as t_district_id,"
                        . "split_part(message_to,'-',2)::int as t_complex_id,  "
                        . "split_part(message_to,'-',3)::int as t_court_id, "
                        . "split_part(message_from,'-',1)::int as f_district_id,"
                        . "split_part(message_from,'-',2)::int as f_complex_id,  "
                        . "split_part(message_from,'-',3)::int as f_court_id "
                        . "FROM message_t  "
                        . "WHERE  message_t.is_active = 'Y'"
                    . ") s "
                    . "LEFT JOIN court_t fc on fc.id = s.f_court_id "
                    . "LEFT JOIN complex_t fx on fx.id = s.f_complex_id "
                    . "LEFT JOIN district_t fd on fd.id = s.f_district_id "
                    . "WHERE (s.t_district_id=$district_id AND (s.t_complex_id=0 OR (s.t_complex_id=$complex_id AND (s.t_court_id=$court_id OR s.t_court_id = 0))) AND s.created_by != $user_id)"
                    . "ORDER BY s.send_date DESC "
                    . "LIMIT 20";
        } else if($user_type_id == 3) {
            $sql = "select s.*,fc.court_name as from_court, fx.complex_name as from_complex, fd.district_name as from_district from "
                    . "("
                        . "SELECT  message_t.id,"
                        . "subject, content, "
                        . "message_from, "
                        . "created_by, is_read,"
                        . "message_t.created_at as send_date, "
                        . "split_part(message_to,'-',1)::int as t_district_id,"
                        . "split_part(message_to,'-',2)::int as t_complex_id,  "
                        . "split_part(message_to,'-',3)::int as t_court_id, "
                        . "split_part(message_from,'-',1)::int as f_district_id,"
                        . "split_part(message_from,'-',2)::int as f_complex_id,  "
                        . "split_part(message_from,'-',3)::int as f_court_id "
                        . "FROM message_t  "
                        . "WHERE  message_t.is_active = 'Y'"
                    . ") s "
                    . "LEFT JOIN court_t fc on fc.id = s.f_court_id "
                    . "LEFT JOIN complex_t fx on fx.id = s.f_complex_id "
                    . "LEFT JOIN district_t fd on fd.id = s.f_district_id "
                    . "WHERE (s.t_district_id=$district_id OR s.t_district_id=0) AND s.created_by != $user_id"
                    . "ORDER BY s.send_date DESC "
                    . "LIMIT 50";
        } else if($user_type_id == 1 || $user_type_id == 2) {
            $sql = "select s.*,fc.court_name as from_court, fx.complex_name as from_complex, fd.district_name as from_district from "
                    . "("
                        . "SELECT  message_t.id,"
                        . "subject, content, "
                        . "message_from, "
                        . "created_by, is_read,"
                        . "message_t.created_at as send_date, "
                        . "split_part(message_to,'-',1)::int as t_district_id,"
                        . "split_part(message_to,'-',2)::int as t_complex_id,  "
                        . "split_part(message_to,'-',3)::int as t_court_id, "
                        . "split_part(message_from,'-',1)::int as f_district_id,"
                        . "split_part(message_from,'-',2)::int as f_complex_id,  "
                        . "split_part(message_from,'-',3)::int as f_court_id "
                        . "FROM message_t  "
                        . "WHERE  message_t.is_active = 'Y'"
                    . ") s "
                    . "LEFT JOIN court_t fc on fc.id = s.f_court_id "
                    . "LEFT JOIN complex_t fx on fx.id = s.f_complex_id "
                    . "LEFT JOIN district_t fd on fd.id = s.f_district_id "
                    . "WHERE s.t_district_id = 0 AND s.created_by != $user_id"
                    . "ORDER BY s.send_date DESC "
                    . "LIMIT 20 ";
        }
        $data['records'] = $this->CoreModel->custom_fn($sql);
        $data['main_content'] = 'home/form_message_folder';
        $this->load->view('templates/standard', $data);
    }
    
    function crudData($action) {
        $db_data = array();
        $table   = 'message_t';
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
            $dlete_id   = array_keys($db_data);
            $result     = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $dlete_id[0]);
            echo json_encode($result);
        }
    }

}
