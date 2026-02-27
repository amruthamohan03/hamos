<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MessageView extends CI_Controller {

    function index($id, $status) {
		$user_id = $this->session->userdata('user_id');
        $data                   =  array(  'title'             => 'Home | Message',
                                            'is_active'         => 'message',
                                            'main_heading'      => 'Manage Messages',
                                            'form_heading'      => 'Message',
                                            'form_sub_heading'  => 'New Entry',
                                            'table_heading'     => 'Message List',
                                            'breadcrumbs1'      => 'Message',
                                            'breadcrumbs2'      => 'New Entry'
                                    );
//        $join                   = array(
//                                    array('table' => 'court_t', 'condition' => 'message_t.message_from = court_t.id', 'type' => 'left'));
//        $select                 = 'court_name, message_t.id, subject, content, message_from, message_t.created_at as send_date';
//        $data['records']        = $this->CoreModel->selectRecord($select, 'message_t', array('message_t.is_active' => 'Y', 'message_t.id'=>$id),$join);
        
        $sql = "select s.*,fc.court_name as from_court, fx.complex_name as from_complex, fd.district_name as from_district from "
                    . "("
                        . "SELECT  message_t.id,"
                        . "subject, content, "
                        . "message_from, "
                        . "created_by,"
                        . "message_t.created_at as send_date, "
                        . "split_part(message_to,'-',1)::int as t_district_id,"
                        . "split_part(message_to,'-',2)::int as t_complex_id,  "
                        . "split_part(message_to,'-',3)::int as t_court_id, "
                        . "split_part(message_from,'-',1)::int as f_district_id,"
                        . "split_part(message_from,'-',2)::int as f_complex_id,  "
                        . "split_part(message_from,'-',3)::int as f_court_id "
                        . "FROM message_t  "
                        . "WHERE message_t.is_active = 'Y' AND message_t.id = $id"
                    . ") s "
                    . "LEFT JOIN court_t fc on fc.id = s.f_court_id "
                    . "LEFT JOIN complex_t fx on fx.id = s.f_complex_id "
                    . "LEFT JOIN district_t fd on fd.id = s.f_district_id ";
        
        
        $data['records'] = $this->CoreModel->custom_fn($sql);
        
//        $result                 = $this->CoreModel->updateWhere('message_t', array('is_read' => '1'), 'id', $id);
		if($status == '0') {
			$custom_sql = "update message_t set is_read = is_read || ',$user_id,' where id = $id";
			$result		= $this->CoreModel->custom_fn_update($custom_sql);
		}
        $data['main_content']   = 'home/form_message_view';
        $this->load->view('templates/standard', $data);
    }
}