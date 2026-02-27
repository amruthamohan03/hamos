
<?php

/*
 *  * District
 *
 * @category Masters
 * @since 05-11-2018
 * @main_table : district_t
 * @function   : Insertion, Updation, Deletion of Districts
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class District extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | District',
                            'is_active'         => 'district',
                            'main_heading'      => 'Manage District',
                            'form_heading'      => 'District',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'District List',
                            'breadcrumbs1'      => 'District',
                            'breadcrumbs2'      => 'New Entry'
                    );
        
        $table                  = 'district_t';
        $condition              = array('is_active'=>'Y');
        $join                   = array();
        $select                 = "district_name, id";
        $data['records']      = $this->CoreModel->selectForReport($select,'',$table,$condition,$join,'id','ASC',$limit=NULL,$start=NULL,array()); 
        $data['main_content']   = 'home/form_district';
        $this->load->view('templates/standard', $data);
    }
    
    function crudData($action) {
        $db_data    = array();
        $table      = 'district_t';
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