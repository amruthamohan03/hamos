
<?php

/*
 ** Complaint
 *
 * @category Lower Courts
 * @since 28-12-2018
 * @main_table : kelsa_complaint_t
 * @function   : Register Complaints to Service Provider
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Complaint extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Complaint Registration',
                            'main_heading'      => 'Manage Complaint',
                            'form_heading'      => 'Complaint',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Complaint List',
                            'breadcrumbs1'      => 'Complaint',
                            'breadcrumbs2'      => 'New Entry'
                    ); 
        
        $data['item_names']     = $this->CoreModel->selectData('item_t', '*');
        $district_id            = $this->session->userdata('district_id');
        $kelsa_id               = $this->session->userdata('kelsa_id');
        $item_id                = $this->session->userdata('session_item_id');
        if($this->session->userdata('user_type_id') == 5) {
            $data['kelsa_names']    = $this->CoreModel->selectRecord('id, kelsa_name', 'kelsa_t',array('district_id' => $district_id), array());
        } else {
            $data['kelsa_names']    = $this->CoreModel->selectRecord('id, kelsa_name', 'kelsa_t',array('id' => $kelsa_id),array());
        }
        $table                  = 'kelsa_complaint_t';
        $condition              = array('kelsa_complaint_t.is_active'=>'Y');
        $join                   = array(
                              
            array('table' => 'item_t', 'condition' => 'kelsa_complaint_t.item_id = item_t.id', 'type' => 'left'),                                   
                                   );
        $select                 = "kelsa_complaint_t.id,item_name,complaint,serial_no,item_id, date_registration, status, down_end_time";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join);
        
        $data['main_content']   = 'kelsa/form_complaint';
        $this->load->view('templates/kelsa_template', $data);
    }
            
    function crudData($action) {
        $db_data    = array();
        $tdate      = date("Y-m-d");
        $table      = 'kelsa_complaint_t';
        if($action == 'Deletion') {
            $result = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $this->input->post('id'));
            echo json_encode($result); exit;
        }
        parse_str($this->input->post('db_data'), $db_data);
        $db_data    = array_merge($db_data, array('date_registration'=> $tdate,'kelsa_id' => $this->session->userdata('session_kelsa_id') ));
        
        $join               = array(
                                       array('table' => 'item_t', 'condition' => 'kelsa_distribution_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'kelsa_t', 'condition' => 'kelsa_distribution_t.currently_at = kelsa_t.id', 'type' => 'left'),
                                       array('table' => 'district_t', 'condition' => 'kelsa_t.district_id = district_t.id', 'type' => 'left'),
                                       array('table' => 'service_provider_t', 'condition' => 'kelsa_distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'kelsa_distribution_t.make_id = make_t.id', 'type' => 'left'),
                                       array('table' => 'model_t', 'condition' => 'kelsa_distribution_t.model_id = model_t.id', 'type' => 'left'),
                                       array('table' => 'maintenance_type_t', 'condition' => 'kelsa_distribution_t.maintenance_type_id = maintenance_type_t.id', 'type' => 'left'),
                                       );        
        
        if($action == 'Insertion') {
            $select_values = $this->CoreModel->selectRecord('item_name, serial_no, kelsa_name, district_name, service_provider_name, make_name, model_name, service_provider_t.email_id, kelsa_t.phone_no, kelsa_t.email, maintenance_type_name', 'kelsa_distribution_t', array('serial_no' => $db_data['serial_no']), $join);            
            
            require 'PHPMailer-master/class.phpmailer.php';
            
            $mail  = new PHPMailer();
            $body  = '<html>'
                    . '<body>'
                    . '<h3>Complaint Registration</h3>'
                    . '<table border="1" style="border-collapse: collapse;">'
                    . '<tr><td><b>Name of the Organization</b></td><td><b>'.$select_values[0]->kelsa_name.'</b></td></tr>'
                    . '<tr><td>Address of the Service Unit</td>'.$select_values[0]->district_name.'</td></tr>'
                    . '<tr><td>Contact person Name</td><td>'.$this->session->userdata('username').'</td></tr>'
                    . '<tr><td>Contact Number</td><td>'.$select_values[0]->phone_no.'</td></tr>'
                    . '<tr><td>Contact Email ID</td><td>'.$select_values[0]->email.'</td></tr>'
                    . '<tr><td>Problematic Unit Serial Number</td><td>'.$select_values[0]->serial_no.'</td></tr>'
                    . '<tr><td>Problematic Unit Model Number / Description</td><td> '.$select_values[0]->make_name.' '.$select_values[0]->model_name.'</td></tr>'
                    . '<tr><td>Type of Support (AMC/Warranty)</td><td>'.$select_values[0]->maintenance_type_name.'</td></tr>'
                    . '<tr><td>Problem Description</td><td>'.$db_data['complaint'].'</td></tr>'
                    . '</table>'
                    . '</body>'
                    . '</html>';
            $mail->IsSMTP();
            $mail->Host          = 'email.gov.in';
            $mail->SMTPSecure    = 'ssl';
            $mail->SMTPAuth      = true;
            $mail->SMTPDebug     = 2;
            $mail->Port          = 465;
            $mail->Username      = 'ecc.kerala@nic.in';
            $mail->Password      = 'LRspd#ecc14';
            $mail->SetFrom('ecc.kerala@nic.in', 'ecourt');
            $mail->Subject       = 'Hardware Complaint from '.$select_values[0]->kelsa_name;
            $mail->AltBody     = 'To view the message, please use an HTML compatible email viewer!';
            $mail->MsgHTML($body);
            $mail->AddAddress('amrutha.mohan03@gmail.com', 'Amrutha');
            $mail->AddCC('govind.mirror@gmail.com');
            $mail->AddReplyTo('ecc.kerala@nic.in', 'ecourt');
            if(!$mail->Send()) {
              echo "Mailer Error: " . $mail->ErrorInfo; echo !extension_loaded('openssl')?"Not Available":"Available";
            } else {
              unset($db_data['id']);
              $result = $this->CoreModel->insertData($table, $db_data);
              $this->session->set_flashdata('message', 'Data Saved Successfully...!!');
              echo json_encode($result);
            }
            $mail->ClearAddresses();
            $mail->ClearAttachments();
            
        } else if($action == 'Updation') {
            $result = $this->CoreModel->updateWhere($table, $db_data, 'id', $db_data['id']);
            $this->session->set_flashdata('message', 'Data Updated Successfully...!!');
            echo json_encode($result);
        } else if($action == 'Deletion') {
            $dlete_id = array_keys($db_data);
            $result = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $dlete_id[0]);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result);
        }
    }
    function sessionKelsaId() {
        $kelsa_id = $this->input->post('kelsa_id');
        $item_id = $this->input->post('item_id');
        $this->session->set_userdata('session_item_id', $item_id);
        $this->session->set_userdata('session_kelsa_id', $kelsa_id);
    }
    function updateStatus() {
        $complaint_id = $this->input->post('complaint_id');
        $status       = $this->input->post('status');
        if($status == 1) {
            $this->CoreModel->updateWhere('kelsa_complaint_t', array('status' => 0), 'id', $complaint_id);
        } else {
            $this->CoreModel->updateWhere('kelsa_complaint_t', array('status' => 1), 'id', $complaint_id);
        }
    }
}


