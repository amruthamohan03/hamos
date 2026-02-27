
<?php

 /** Office
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : court_t
 * @function   : Insertion, Updation, Deletion of Offices
 * 
  */


if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Office extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Office',
                            'is_active'         => 'court',
                            'main_heading'      => 'Manage Office',
                            'form_heading'      => 'Office',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Office List',
                            'breadcrumbs1'      => 'Office',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $table                  = 'court_t';
        $condition              = array('court_t.is_active'=>'Y');
        $join                   = array(
                                    array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
                                    array('table' => 'complex_t', 'condition' => 'court_t.complex_id = complex_t.id', 'type' => 'left'),
                                   );
        $select                 = "court_t.district_id,district_name,complex_id,complex_name, court_t.id, court_name, court_code, court_t.phone_no, court_t.email";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join); 
        $data['district_names'] = $this->CoreModel->selectData('district_t', '*');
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
            $result   = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $dlete_id[0]);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result);
        }
    }

}


