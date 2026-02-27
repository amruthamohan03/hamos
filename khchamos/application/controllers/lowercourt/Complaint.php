
<?php

/*
 ** Complaint
 *
 * @category Lower Courts
 * @since 28-12-2018
 * @main_table : complaint_t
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
        $court_id               = $this->session->userdata('court_id');
        $item_id                = $this->session->userdata('session_item_id');
        if($this->session->userdata('user_type_id') == 3) {
            $data['court_names']    = $this->CoreModel->selectRecord('id, court_name', 'court_t',array('district_id' => $district_id), array());
        } else {
            $data['court_names']    = $this->CoreModel->selectRecord('id, court_name', 'court_t',array('id' => $court_id), array());
        }
//        echo date('Y-M-d H:i:s', strtotime('2019-07-14 02:00:00 + 100 hours'));exit;
        $table                  = 'complaint_t';
         if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
            $condition              = array('complaint_t.is_active'=>'Y');
        } else if($this->session->userdata('user_type_id')== 3) {
            $condition = array('court_t.district_id' => $this->session->userdata('district_id'),'complaint_t.is_active'=>'Y');
        } else  if($this->session->userdata('user_type_id')== 4){
            $condition = array('court_t.district_id' => $this->session->userdata('district_id'),'complaint_t.is_active'=>'Y','court_t.id' => $this->session->userdata('court_id'));
        }
        $join                   = array(
                              
                                    array('table' => 'item_t', 'condition' => 'complaint_t.item_id = item_t.id', 'type' => 'left'),
                                    array('table' => 'distribution_t', 'condition' => 'complaint_t.serial_no = distribution_t.serial_no', 'type' => 'left'),       
                                    array('table' => 'court_t', 'condition' => 'complaint_t.court_id = court_t.id', 'type' => 'left'),
                                    array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
                                       array('table' => 'complex_t', 'condition' => 'court_t.complex_id = complex_t.id', 'type' => 'left'),
                                   );
        $select                 = "complaint_t.id,item_name,complaint,complaint_t.serial_no,complaint_t.item_id, date_registration, complaint_t.status, down_end_time, court_name, district_name,complex_name";
        $data['records']        = $this->CoreModel->selectRecord($select, $table, $condition, $join);
        
        $data['main_content']   = 'lowercourt/form_complaint';
        $this->load->view('templates/standard', $data);
    }
            
    function crudData($action) {
        if($action == 'Deletion') {
            $result = $this->CoreModel->updateWhere('complaint_t', array('is_active' => 'N'), 'id', $this->input->post('id'));
            echo json_encode($result); exit;
        }
        $db_data    = array();
        $tdate      = date("Y-m-d");
        $table      = 'complaint_t';
        parse_str($this->input->post('db_data'), $db_data);
        unset($db_data['id']);
        $downtime       = $this->CoreModel->selectRecord('down_time', 'distribution_t', array('serial_no' => $db_data['serial_no'], 'item_id' => $db_data['item_id']), array());
        $down_time_end  = date('Y-m-d H:i:s', strtotime(''.date("Y-m-d H:i:s").' + '.$downtime[0]->down_time.' hours'));
//        echo 'gggggggggg: '.date('d-m-Y H:i:s', strtotime($down_time_end));exit;
        $db_data    = array_merge($db_data, array('date_registration'=> $tdate, 'down_end_time' => $down_time_end));
        
        $join               = array(
                                       array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left'),
                                       array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
                                       array('table' => 'complex_t', 'condition' => 'court_t.complex_id = complex_t.id', 'type' => 'left'),
                                       array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
                                       array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left'),
                                       array('table' => 'maintenance_type_t', 'condition' => 'distribution_t.maintenance_type_id = maintenance_type_t.id', 'type' => 'left'),
                                       array('table' => 'escalation_matrix_t', 'condition' => 'distribution_t.service_provider_id = escalation_matrix_t.service_provider_id', 'type' => 'left'),
                                       );
        
        
        if($action == 'Insertion') {
            if($db_data['matrix_id']!=NULL){
                $select     = 'escalation_matrix_t.contact_name as contact_name,cp_email as cp_email,cp_mobile_no as c_no, item_name, serial_no, complex_name, court_name, district_name, service_provider_name, make_name, model_name, court_t.phone_no, court_t.email as court_mail, maintenance_type_name';
                $condition  = array('serial_no' => $db_data['serial_no'],'escalation_matrix_t.id' => $db_data['matrix_id']);
            } else {
                $select     = 'service_provider_t.contact_no  as c_no, service_provider_t.email_id  as cp_email, item_name, serial_no, complex_name, court_name, district_name, service_provider_name,service_provider_name as contact_name, make_name, model_name, court_t.phone_no, court_t.email as court_mail, maintenance_type_name';
                $condition  = array('serial_no' => $db_data['serial_no']);
            }
            $select_values = $this->CoreModel->selectRecord($select, 'distribution_t', $condition, $join);
           
            require 'PHPMailer-master/class.phpmailer.php';
            
            $mail  = new PHPMailer();
            $body  = '<html>'
                    . '<body>'
                    . '<h3>Complaint Registration</h3>'
                    . '<table border="1" style="border-collapse: collapse;">'
                    . '<tr><td><b>Name of the Organization</b></td><td><b>'.$select_values[0]->court_name.'</b></td></tr>'
                    . '<tr><td>Address of the Service Unit</td><td>'.$select_values[0]->complex_name.'<br/>,'.$select_values[0]->district_name.'</td></tr>'
                    . '<tr><td>Contact person Name</td><td>'.$this->session->userdata('username').'</td></tr>'
                    . '<tr><td>Contact Number</td><td>'.$select_values[0]->phone_no.'</td></tr>'
//                    . '<tr><td>Contact Email ID</td><td>'.($select_values[0]->court_mail!='')?$select_values[0]->court_mail:''.'</td></tr>'
                    . '<tr><td>Problematic Unit Serial Number</td><td>'.$select_values[0]->serial_no.'</td></tr>'
                    . '<tr><td>Problematic Unit Model Number / Description</td><td> '.$select_values[0]->make_name.' '.$select_values[0]->model_name.'</td></tr>'
                    . '<tr><td>Type of Support (AMC/Warranty)</td><td>'.$select_values[0]->maintenance_type_name.'</td></tr>'
                    . '<tr><td>Problem Description</td><td>'.$db_data['complaint'].'</td></tr>'
                    . '</table>'
                    . '</body>'
                    . '</html>'; 
            $mail->IsSMTP();
            $mail->Host          = 'mail.gov.in';
            $mail->SMTPSecure    = 'ssl';
            $mail->SMTPAuth      = true;
            $mail->SMTPDebug     = 2;
            $mail->Port          = 465;
            $mail->Username      = 'ecc.kerala@nic.in';
            $mail->Password      = 'LRspd#ecc14';
            $mail->SetFrom('ecc.kerala@nic.in', 'ecourt');
            $mail->Subject       = 'Hardware Complaint from '.$select_values[0]->court_name;
            $mail->AltBody       = 'To view the message, please use an HTML compatible email viewer!';
            $mail->MsgHTML($body);
//            $mail->AddAddress($select_values[0]->cp_email, $select_values[0]->contact_name);
            $mail->AddAddress('amruthamohan03@gmail.com', 'Amms');
            $mail->AddCC('govind.mirror@gmail.com');
            $mail->AddReplyTo("ecc.kerala@nic.in", 'ecourt');
//            $mail->AddReplyTo($select_values[0]->court_mail, $select_values[0]->court_name);
         
            if(!$mail->Send()) {
              echo "Mailer Error: " . $mail->ErrorInfo; echo !extension_loaded('openssl')?"Not Available":"Available";
            } else {
              $result = $this->CoreModel->insertData($table, $db_data);
              echo json_encode($result);
            }
            $mail->ClearAddresses();
            $mail->ClearAttachments();
            $msg    = 'Hardware Complaint from '.$select_values[0]->court_name.' for '.$select_values[0]->make_name.' '.$select_values[0]->model_name.'serial no: '.$select_values[0]->serial_no;
            $data   = $select_values[0]->c_no;
            $this->sendSMS( $msg,array(9995610704,9633750628));
        } else if($action == 'Updation') {
            $result = $this->CoreModel->updateWhere($table, $db_data, 'id', $db_data['id']);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result);
        }
    }
    function sessionCourtId() {
        $court_id = $this->input->post('court_id');
        $item_id = $this->input->post('item_id');
        $this->session->set_userdata('session_item_id', $item_id);
        $this->session->set_userdata('session_court_id', $court_id);
    }
    
    function updateStatus() {
        $complaint_id = $this->input->post('complaint_id');
        $status       = $this->input->post('status');
        if($status == 1) {
            $this->CoreModel->updateWhere('complaint_t', array('status' => 0), 'id', $complaint_id);
        } else {
            $this->CoreModel->updateWhere('complaint_t', array('status' => 1), 'id', $complaint_id);
        }
    }
    
    /*
     ** sendSMS()
     *
     * @since 07-06-2019
     * @function   : For sending SMS
     * @return     : Output
     */
    function sendSMS( $msg, $data ) {
        $sender = urlencode("COURTS");
        $uname = urlencode("hccis.sms");
        $pass = urlencode("nbxt9g2v");
        $numbers = '9995610704';
        $msg = substr( 'hii', 0, 480 );
        $URL ='https://smsgw.sms.gov.in/failsafe/HttpLink';
        // Create and initialize a new cURL resource
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_VERBOSE, true);  
        curl_setopt($ch, CURLOPT_URL,$URL);
        curl_setopt($ch,CURLOPT_POSTFIELDS,"username=$uname&pin=$pass&message=$msg&mnumber=$numbers&signature=$sender");
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 300);
        curl_setopt($ch, CURLOPT_TIMEOUT, 300);
        curl_setopt($ch, CURLOPT_HEADER, 1);
        $curl_output = curl_exec($ch);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_close( $ch );
        return $curl_output;
    }
}


