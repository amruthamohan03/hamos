<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ManageComplaint extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Complaint',
                            'main_heading'      => 'Manage Complaint',
                            'table_heading'     => 'Complaint List',
                            'breadcrumbs1'      => 'Complaint',
                            'breadcrumbs2'      => 'Manage'
                    );
        
        $table                  = 'complaint_t';
        $condition              = array('complaint_t.is_active'=>'Y');
        $join                   = array(
                              
            array('table' => 'item_t', 'condition' => 'complaint_t.item_id = item_t.id', 'type' => 'left'),                                   
                                   );
        $select                 = "complaint_t.id,item_name,complaint,serial_no,item_id, date_registration, status";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join);
        $data['main_content'] = 'home/form_manage_complaint';
        $this->load->view('templates/standard', $data);
    }
}