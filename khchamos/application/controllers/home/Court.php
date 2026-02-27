
<?php

 /** Court
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : court_t
 * @function   : Insertion, Updation, Deletion of Courts
  * 
  */


if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Court extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Court',
                            'is_active'         => 'court',
                            'main_heading'      => 'Manage Court',
                            'form_heading'      => 'Court',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Court List',
                            'breadcrumbs1'      => 'Court',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $table                  = 'court_t';
        $condition              = array('court_t.is_active'=>'Y');
        $join                   = array(
                                    array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
                                    array('table' => 'complex_t', 'condition' => 'court_t.complex_id = complex_t.id', 'type' => 'left'),
                                   );
        $select                 = "court_t.district_id,district_name,complex_id,complex_name, court_t.id, court_name, court_code, court_t.phone_no, court_t.email";
        
        if($this->session->userdata('user_type_id') == 3) {
            $condition              = array_merge($condition, array('district_t.id' => $this->session->userdata('district_id')));
            $data['district_names'] = $this->CoreModel->selectRecord('*', 'district_t',array('id' => $this->session->userdata('district_id')),array());
        }else if($this->session->userdata('user_type_id') == 4) { 
            $condition              = array_merge($condition, array('court_t.id' => $this->session->userdata('court_id')));
            $data['district_names'] = $this->CoreModel->selectRecord('*', $table,array('court_t.id' => $this->session->userdata('court_id')),$join);
            
        }else {
            $data['district_names']      = $this->CoreModel->selectForReport('*','','district_t',array(),array(),'id','ASC',$limit=NULL,$start=NULL,array());
//            $data['district_names'] = $this->CoreModel->selectData('district_t', '*');
        }
        
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join);
        $data['current_complex']= $this->CoreModel->selectRecord('complex_name', 'complex_t', array('id' =>$this->session->userdata('complex_id')), array()); 
        $data['main_content']   = 'home/form_court';
        $this->load->view('templates/standard', $data);
    }
    
    function crudData($action) {
        $db_data = array();
        $table   = 'court_t';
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


