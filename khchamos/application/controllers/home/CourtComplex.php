
<?php


/*
 * CourtComplex
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : complex_t
 * @function   : Insertion, Updation, Deletion of CourtComplexs
 * 
 *
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class CourtComplex extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Court Complex',
                            'is_active'         => 'court-complex',
                            'main_heading'      => 'Manage Court Complex',
                            'form_heading'      => 'Court Complex',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Court Complex List',
                            'breadcrumbs1'      => 'Court Complex',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $table                  = 'complex_t';
        $condition              = array('complex_t.is_active'=>'Y');
        $join                   = array(
                                    array('table' => 'district_t', 'condition' => 'complex_t.district_id = district_t.id', 'type' => 'left'),
                                   );
        $select                 = "build_type_id, dilapidate_status, district_id,district_name, complex_t.id, complex_name, complex_code";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join); 
        $data['district_names'] = $this->CoreModel->selectForReport('*','','district_t',array(),array(),'id','ASC',$limit=NULL,$start=NULL,array());
        $data['nodel_off_name'] = $this->CoreModel->selectRecord('staff_name, jo_code, id', 'staff_t', array('designation_id ' => 1, 'is_active' => 'Y'), array()); 
        $data['main_content']   = 'home/form_complex';
        $this->load->view('templates/standard', $data);
    }
    function crudData($action) {
        $db_data = array();
        $table   = 'complex_t';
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
