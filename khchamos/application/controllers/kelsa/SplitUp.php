
 
<?php

/*
 * SplitUp
 *
 * @category SplitUp
 * @since 28-06-2019
 * @main_tables: kelsa_distribution_t, order_details_t,kelsa_complaint_t_t_t
 * @function   : Display Contents from different Tables
 * 
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class SplitUp extends CI_Controller {

    function index($view) {
        $user_type_id   = $this->session->userdata('user_type_id');
//        if($user_type_id == 5) {
//            redirect('kelsa-home', 'refresh');
//        }
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Itemwise SplitUp',
                                 ); 
        $condition      = " kelsa_distribution_t.is_active = 'Y' ";
        if($this->session->userdata('user_type_id') == 5){
            $condition .= " AND kelsa_t.district_id = ".$this->session->userdata('district_id');
        } else if($this->session->userdata('user_type_id') == 6){
            $condition .= " AND currently_at = ".$this->session->userdata('kelsa_id');
        }
        $select_fields = ' item_name, count(kelsa_distribution_t.id) as count, kelsa_distribution_t.item_id ';
        if($view == 1) {
           $condition   .= '';
        } else if($view == 2) {
            $condition   .= ' AND maintenance_type_id IN (1,2) ';
        } else {
            $condition   .= ' AND maintenance_type_id NOT IN (1,2) ';
        }
        $groupby                = ' GROUP BY item_name, item_id ';
        $sql                    = $this->queryBuilder($condition, $select_fields,$groupby); 
        $data['results']        = $this->CoreModel->custom_fn($sql);
        $data['view']           = $view;
        $data['main_content']   = 'kelsa/form_itemwise_splitup';     
        
        $this->load->view('templates/kelsa_template', $data);
    }
    function splitUpDetails($itemId, $view){ $status = $_GET['status'];
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Itemwise SplitUp',
                                 ); 
        $select         = ' kelsa_name,serial_no,kelsa_id, item_name, item_id';
        $condition      = " kelsa_distribution_t.is_active = 'Y' AND item_id = $itemId";
        if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
            $condition .= '';
        } else if($this->session->userdata('user_type_id') == 5){
            $condition .= " AND kelsa_t.district_id = ".$this->session->userdata('district_id');
        } else {
            $condition .= " AND currently_at = ".$this->session->userdata('kelsa_id');
        }
        if($view == 1) {
           $condition   .= '';
        } else if($view == 2) {
            $condition   .= ' AND maintenance_type_id IN (1,2) ';
        } else if($view == 0){
            $condition   .= ' AND status_id= '.$status;
        } else {
            $condition   .= ' AND maintenance_type_id NOT IN (1,2) ';
        }       
        $sql                    = $this->queryBuilder($condition, $select,'');
        $data['item_details']   = $this->CoreModel->custom_fn($sql); 
        $data['main_content']   = 'kelsa/form_itemwise_splitup_detail';
        $this->load->view('templates/kelsa_template', $data);
    }
    
    function donetData($view_type) {
        $user_type_id   = $this->session->userdata('user_type_id');
//        if($user_type_id == 5) {
//            redirect('kelsa-home', 'refresh');
//        }
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Itemwise SplitUp',
                                 ); 
        $condition      = " kelsa_distribution_t.is_active = 'Y' AND status_id = $view_type";
        if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
            $condition .= '';
        } else if($this->session->userdata('user_type_id') == 5){
            $condition .= " AND kelsa_t.district_id = ".$this->session->userdata('district_id');

        } else {
            $condition .= " AND currently_at = ".$this->session->userdata('kelsa_id');
        }
        $select_fields          = ' item_name, count(kelsa_distribution_t.id) as count, kelsa_distribution_t.item_id ';
        $groupby                = ' GROUP BY item_name, item_id ';
        $sql                    = $this->queryBuilder($condition, $select_fields,$groupby); 
        $data['results']        = $this->CoreModel->custom_fn($sql);
        $data['status']           = $view_type;
        $data['main_content']   = 'kelsa/form_itemwise_splitup';     
        
        $this->load->view('templates/kelsa_template', $data);
    }
    function splitUpDetailsDonut($itemId, $view){
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Itemwise SplitUp',
                                 ); 
        $select         = ' kelsa_name,serial_no,kelsa_id, item_name,$itemId ';
        $condition      = " kelsa_distribution_t.is_active = 'Y' AND item_id = $itemId AND status_id=$view";
        if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
            $condition .= '';
        } else if($this->session->userdata('user_type_id') == 5){
            $condition .= " AND kelsa_t.district_id = ".$this->session->userdata('district_id');
        } else {
            $condition .= " AND currently_at = ".$this->session->userdata('kelsa_id');
        }              
        $sql                    = $this->queryBuilder($condition, $select,''); 
        $data['item_details']   = $this->CoreModel->custom_fn($sql); 
        $data['main_content']   = 'kelsa/form_itemwise_splitup_detail';
        $this->load->view('templates/kelsa_template', $data);
    }
    
    function individualData($itemId,$serial_no) {
        $user_type_id   = $this->session->userdata('user_type_id');
//        if($user_type_id == 5) {
//            redirect('kelsa-home', 'refresh');
//        }
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Item Description',
                                 ); 
        $join               = array(
                                       array('table' => 'item_t', 'condition' => 'kelsa_distribution_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'kelsa_t', 'condition' => 'kelsa_distribution_t.currently_at = kelsa_t.id', 'type' => 'left'),
                                       array('table' => 'district_t', 'condition' => 'kelsa_t.district_id = district_t.id', 'type' => 'left'),
                                       array('table' => 'taluka_t', 'condition' => 'kelsa_t.taluka_id = taluka_t.id', 'type' => 'left'),
                                       array('table' => 'service_provider_t', 'condition' => 'kelsa_distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'kelsa_distribution_t.make_id = make_t.id', 'type' => 'left'),
                                       array('table' => 'model_t', 'condition' => 'kelsa_distribution_t.model_id = model_t.id', 'type' => 'left'),                   
                                       array('table' => 'order_t', 'condition' => 'kelsa_distribution_t.order_id = order_t.id', 'type' => 'left'),
                                       array('table' => 'maintenance_type_t', 'condition' => 'kelsa_distribution_t.maintenance_type_id = maintenance_type_t.id', 'type' => 'left'),
                                       array('table' => 'status_t', 'condition' => 'kelsa_distribution_t.status_id = status_t.id', 'type' => 'left')
                                       );
        $condition              = array('kelsa_distribution_t.is_active' => 'Y','serial_no' => $serial_no,'kelsa_distribution_t.item_id'=>$itemId);
        $select                 = 'order_no, kelsa_distribution_t.id,item_name,installation_date,serial_no,model_name,make_name,district_name,taluka_name,kelsa_name,service_provider_name, maintenance_type_name, from_date, to_date, status_name';
        $data['item']        = $this->CoreModel->selectForReport($select,'','kelsa_distribution_t',$condition,$join,'','',$limit=NULL,$start=NULL,$groupby=NULL);
        $data['main_content']   = 'kelsa/form_individual_item';     
        
        $this->load->view('templates/kelsa_template', $data);
    }
    
    function individualComplaint($itemId,$serial_no) {
        $user_type_id   = $this->session->userdata('user_type_id');
//        if($user_type_id == 5) {
//            redirect('kelsa-home', 'refresh');
//        }
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Complaint Description',
                                 ); 
        $join               = array(
                                       array('table' => 'item_t', 'condition' => 'kelsa_complaint_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'kelsa_distribution_t', 'condition' => 'kelsa_complaint_t.serial_no = kelsa_distribution_t.serial_no', 'type' => 'left'),
                                       array('table' => 'kelsa_t', 'condition' => 'kelsa_complaint_t.kelsa_id = kelsa_t.id', 'type' => 'left'),
                                       array('table' => 'district_t', 'condition' => 'kelsa_t.district_id = district_t.id', 'type' => 'left'),
                                       array('table' => 'taluka_t', 'condition' => 'kelsa_t.taluka_id = taluka_t.id', 'type' => 'left'),
                                       array('table' => 'service_provider_t', 'condition' => 'kelsa_distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'kelsa_distribution_t.make_id = make_t.id', 'type' => 'left'),
                                       array('table' => 'model_t', 'condition' => 'kelsa_distribution_t.model_id = model_t.id', 'type' => 'left'),                   
                                       array('table' => 'order_t', 'condition' => 'kelsa_distribution_t.order_id = order_t.id', 'type' => 'left'),
                                       array('table' => 'maintenance_type_t', 'condition' => 'kelsa_distribution_t.maintenance_type_id = maintenance_type_t.id', 'type' => 'left'),
                                       array('table' => 'status_t', 'condition' => 'kelsa_distribution_t.status_id = status_t.id', 'type' => 'left')
                                       );
        $condition              = array('kelsa_complaint_t.is_active' => 'Y','kelsa_complaint_t.serial_no' => $serial_no,'kelsa_complaint_t.item_id'=>$itemId);
        $select                 = 'order_no, kelsa_distribution_t.id,item_name,installation_date,kelsa_complaint_t.serial_no,model_name,make_name,district_name,taluka_name,kelsa_name,service_provider_name, maintenance_type_name, from_date, to_date, status_name, complaint,date_cured, date_registration';
        $data['item']        = $this->CoreModel->selectForReport($select,'','kelsa_complaint_t',$condition,$join,'','',$limit=NULL,$start=NULL,$groupby=NULL); 
        $data['main_content']   = 'kelsa/form_individual_complaint';     
        
        $this->load->view('templates/kelsa_template', $data);
    }
    
    
    function queryBuilder($condition,$select, $groupby){
       return $sql = "  SELECT $select FROM kelsa_distribution_t
                        LEFT JOIN item_t ON kelsa_distribution_t.item_id = item_t.id 
                        LEFT JOIN kelsa_t ON kelsa_distribution_t.currently_at = kelsa_t.id 
                        LEFT JOIN district_t ON kelsa_t.district_id = district_t.id 
                        WHERE $condition 
                        $groupby ";
    }

}


