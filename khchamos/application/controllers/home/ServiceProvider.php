
<?php

/*
 *  * ServiceProvider
 *
 * @category e-Court services/Masters
 * @since 05-11-2018
 * @main_table : service_provider_t
 * @function   : Insertion, Updation, Deletion of Service Providers
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ServiceProvider extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Service Provider',
                            'is_active'         => 'service_provider',
                            'main_heading'      => 'Manage Service Provider',
                            'form_heading'      => 'Service Provider',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Service Provider List',
                            'breadcrumbs1'      => 'Service Provider',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $table                  = 'service_provider_t';
        $condition              = array('service_provider_t.is_active'=>'Y');
        $join                   = array(
                                    array('table' => 'district_t', 'condition' => 'service_provider_t.district_id = district_t.id', 'type' => 'left'),
                                   );
        $select                 = "service_provider_t.district_id,district_name, service_provider_t.id, service_provider_name, address, pincode, contact_no, email_id";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join); 
        $data['district_names'] = $this->CoreModel->selectForReport('*','','district_t',array(),array(),'id','ASC',$limit=NULL,$start=NULL,array());
        $data['designations']   = $this->CoreModel->selectData('designation_t', '*');
        $data['main_content']   = 'home/form_service_provider';
        $this->load->view('templates/standard', $data);
    }
    function crudData($action) {
        $db_data = array();
        $result  = array();
        $table   = 'service_provider_t';
        parse_str($this->input->post('db_data'), $db_data);
        $dbdata = array(
            'service_provider_name' => $db_data['service_provider_name'],
            'address'               => $db_data['address'],
            'district_id'           => $db_data['district_id'],
            'pincode'               => $db_data['pincode'],
            'contact_no'            => $db_data['contact_no'],
            'email_id'              => $db_data['email_id']
        );
        if($action == 'Insertion') {
            $result_id = $this->CoreModel->insertData($table, $dbdata);
            if($db_data['exmet']){
                $count  = count($db_data['cp']);
                for ($i = 0; $i < $count; $i++) {
                    $priority    = $i+1;
                    $data = array(
                        'service_provider_id'   => $result_id,
                        'priority_id'           => $priority,
                        'contact_name'          => $db_data['cp'][$i],
                        'cp_mobile_no'          => $db_data['cp_no'][$i],
                        'cp_landline_no'        => $db_data['cp_land_no'][$i],
                        'cp_email'              => $db_data['cp_mail'][$i],
                        'cp_address'            => $db_data['cp_address'][$i],
                        'designation_id'        => $db_data['designation_id'][$i]
                    );
                    $result = $this->CoreModel->insertData('escalation_matrix_t', $data);
                }
            } else {
                    $data = array(
                        'service_provider_id'   => $result_id,
                        'priority_id'           => 1,
                        'contact_name'          => $db_data['service_provider_name'],
                        'cp_mobile_no'          => $db_data['contact_no'],
                        'cp_landline_no'        => 0,
                        'cp_email'              => $db_data['email_id'],
                        'cp_address'            => $db_data['address'],
                        'designation_id'        => 0
                    );
                    $result = $this->CoreModel->insertData('escalation_matrix_t', $data);
            }
            $this->session->set_flashdata('message', 'Data Saved Successfully...!!');
            echo json_encode($result);
        } else if($action == 'Updation') {
            $result = $this->CoreModel->updateWhere($table, $dbdata, 'id', $db_data['id']);
            if($db_data['exmet']==1){
                $count  = count($db_data['cp']);
				$this->CoreModel->deleteWhere('escalation_matrix_t', 'service_provider_id', $db_data['id']);
                for ($i = 0; $i < $count; $i++) {
                    $priority    = $i+1;
                    $data = array(
                        'service_provider_id'   => $db_data['id'],
                        'priority_id'           => $priority,
                        'contact_name'          => $db_data['cp'][$i],
                        'cp_mobile_no'          => $db_data['cp_no'][$i],
                        'cp_landline_no'        => $db_data['cp_land_no'][$i],
                        'cp_email'              => $db_data['cp_mail'][$i],
                        'cp_address'            => $db_data['cp_address'][$i],
                        'designation_id'        => $db_data['designation_id'][$i]
                    );
                    $result = $this->CoreModel->insertData('escalation_matrix_t', $data);
                }
            }
            $this->session->set_flashdata('message', 'Updation Successful...!!');
            echo json_encode($result);
        } else if($action == 'Deletion') {
            $dlete_id = array_keys($db_data);
            $result   = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $dlete_id[0]);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result);
        }
    }
    
    function printPdf() {
        $table                  = 'service_provider_t';
        $condition              = array('service_provider_t.is_active'=>'Y');
        $join                   = array(
                                    array('table' => 'district_t', 'condition' => 'service_provider_t.district_id = district_t.id', 'type' => 'left'),
                                   );
        $select                 = "service_provider_t.district_id,district_name, service_provider_t.id, service_provider_name, address, pincode, contact_no, email_id";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join);
        $html                   = $this->load->view('reports/pdf_provider', $data, true);
        $this->load->helper(array('dompdf'));
        $print['Attachment']    = false;
        pdf_create($html, 'ServiceProvider', $print);
    }

}


