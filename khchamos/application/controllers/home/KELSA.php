
<?php

 /** KELSA
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : kelsa_t
 * @function   : Insertion, Updation, Deletion of KELSAs
  * 
  */


if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class KELSA extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | KELSA',
                            'is_active'         => 'kelsa',
                            'main_heading'      => 'Manage KELSA',
                            'form_heading'      => 'KELSA',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'KELSA List',
                            'breadcrumbs1'      => 'KELSA',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $table                  = 'kelsa_t';
        $condition              = array('kelsa_t.is_active'=>'Y');
        $join                   = array(
                                    array('table' => 'district_t', 'condition' => 'kelsa_t.district_id = district_t.id', 'type' => 'left'),
                                    array('table' => 'taluka_t', 'condition' => 'kelsa_t.taluka_id = taluka_t.id', 'type' => 'left')
                                   );
        $select                 = "kelsa_t.district_id,district_name,taluka_name ,kelsa_t.id, kelsa_name, kelsa_code, kelsa_t.phone_no, kelsa_t.email";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join); 
        $data['district_names'] = $this->CoreModel->selectData('district_t', '*');
        $data['taluka_names']   = $this->CoreModel->selectData('taluka_t', '*');
        $data['main_content']   = 'home/form_kelsa_master';
        $this->load->view('templates/standard', $data);
    }
    
    function crudData($action) {
        $db_data = array();
        $table   = 'kelsa_t';
        parse_str($this->input->post('db_data'), $db_data);
        if($action == 'Insertion') {
            unset($db_data['id']);
            $result = $this->CoreModel->insertData($table, $db_data);
            echo json_encode($result);
        } else if($action == 'Updation') {
            $result = $this->CoreModel->updateWhere($table, $db_data, 'id', $db_data['id']);
            echo json_encode($result);
        } else if($action == 'Deletion') {
            $dlete_id = array_keys($db_data);
            $result = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $dlete_id[0]);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result);
        }
    }

}


