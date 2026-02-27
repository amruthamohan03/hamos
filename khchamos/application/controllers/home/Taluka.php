
<?php


/*
 * Taluka
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : taluka_t
 * @function   : Insertion, Updation, Deletion of Talukas
 * 
 *
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Taluka extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Taluka',
                            'is_active'         => 'taluka',
                            'main_heading'      => 'Manage Taluka',
                            'form_heading'      => 'Taluka',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Taluka List',
                            'breadcrumbs1'      => 'Taluka',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $table                  = 'taluka_t';
        $condition              = array('taluka_t.is_active'=>'Y');
        $join                   = array(
                                    array('table' => 'district_t', 'condition' => 'taluka_t.district_id = district_t.id', 'type' => 'left'),
                                   );
        $select                 = "district_id,district_name, taluka_t.id, taluka_name";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join); 
        $data['district_names'] = $this->CoreModel->selectData('district_t', '*');
        $data['main_content']   = 'home/form_taluka';
        $this->load->view('templates/standard', $data);
    }
    function crudData($action) {
        $db_data = array();
        $table   = 'taluka_t';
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
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result);
        }
    }

}
