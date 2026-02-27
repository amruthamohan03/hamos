
 
<?php

/*
 * Dashboard
 *
 * @category Dashboard
 * @since 05-12-2018
 * @main_tables: distribution_t, order_details_t
 * @function   : Display Contents from different Tables
 * 
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class SplitUp extends CI_Controller {

    function index($view) {
        $user_type_id   = $this->session->userdata('user_type_id');
        if($user_type_id == 5) {
            redirect('kelsa-home', 'refresh');
        }
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Itemwise SplitUp',
                                 ); 
        $condition      = " distribution_t.is_active = 'Y' ";
        if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
            $condition .= '';
        } else if($this->session->userdata('user_type_id') == 3){
            $condition .= " AND court_t.district_id = ".$this->session->userdata('district_id');

        } else {
            $condition .= " AND currently_at = ".$this->session->userdata('court_id');
        }
        $select_fields = ' item_name, count(distribution_t.id) as count, distribution_t.item_id ';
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
        $data['main_content']   = 'home/form_itemwise_splitup';     
        
        $this->load->view('templates/standard', $data);
    }
    function splitUpDetails($itemId, $view){ $status = explode('-', $_GET['status']);
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Itemwise SplitUp',
                                 ); 
        $select         = ' court_name,serial_no,court_id, item_name, item_id';
        $condition      = " distribution_t.is_active = 'Y' AND item_id = $itemId";
        if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
            $condition .= '';
            if($status[0] == 5) {
                $condition .= " AND court_t.district_id = ".$status[1];
            }
        } else if($this->session->userdata('user_type_id') == 3){
            $condition .= " AND court_t.district_id = ".$this->session->userdata('district_id');
        } else {
            $condition .= " AND currently_at = ".$this->session->userdata('court_id');
        }
        if($view == 1) {
           $condition   .= '';
        } else if($view == 2) {
            $condition   .= ' AND maintenance_type_id IN (1,2) ';
        } else if($view == 0){
            $condition   .= ' AND status_id= '.$status[0];
        } else {
            $condition   .= ' AND maintenance_type_id NOT IN (1,2) ';
        }       
        $sql                    = $this->queryBuilder($condition, $select,'');
        $data['item_details']   = $this->CoreModel->custom_fn($sql); 
        $data['main_content']   = 'home/form_itemwise_splitup_detail';
        $this->load->view('templates/standard', $data);
    }
    
    function donetData($view_type) {
        $user_type_id   = $this->session->userdata('user_type_id');
        if($user_type_id == 5) {
            redirect('kelsa-home', 'refresh');
        }
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Itemwise SplitUp',
                                 ); 
        $condition      = " distribution_t.is_active = 'Y' AND status_id = $view_type";
        if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
            $condition .= '';
        } else if($this->session->userdata('user_type_id') == 3){
            $condition .= " AND court_t.district_id = ".$this->session->userdata('district_id');

        } else {
            $condition .= " AND currently_at = ".$this->session->userdata('court_id');
        }
        $select_fields          = ' item_name, count(distribution_t.id) as count, distribution_t.item_id ';
        $groupby                = ' GROUP BY item_name, item_id ';
        $sql                    = $this->queryBuilder($condition, $select_fields,$groupby); 
        $data['results']        = $this->CoreModel->custom_fn($sql);
        $data['status']           = $view_type;
        $data['main_content']   = 'home/form_itemwise_splitup';     
        
        $this->load->view('templates/standard', $data);
    }
    function splitUpDetailsDonut($itemId, $view){
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Itemwise SplitUp',
                                 ); 
        $select         = ' court_name,serial_no,court_id, item_name,$itemId ';
        $condition      = " distribution_t.is_active = 'Y' AND item_id = $itemId AND status_id=$view";
        if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
            $condition .= '';
        } else if($this->session->userdata('user_type_id') == 3){
            $condition .= " AND court_t.district_id = ".$this->session->userdata('district_id');
        } else {
            $condition .= " AND currently_at = ".$this->session->userdata('court_id');
        }              
        $sql                    = $this->queryBuilder($condition, $select,''); 
        $data['item_details']   = $this->CoreModel->custom_fn($sql); 
        $data['main_content']   = 'home/form_itemwise_splitup_detail';
        $this->load->view('templates/standard', $data);
    }
    
    function individualData($itemId,$serial_no) {
        $user_type_id   = $this->session->userdata('user_type_id');
        if($user_type_id == 5) {
            redirect('kelsa-home', 'refresh');
        }
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Item Description',
                                 ); 
        $join               = array(
                                       array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left'),
                                       array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
                                       array('table' => 'complex_t', 'condition' => 'court_t.complex_id = complex_t.id', 'type' => 'left'),
                                       array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
                                       array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left'),                   
                                       array('table' => 'order_t', 'condition' => 'distribution_t.order_id = order_t.id', 'type' => 'left'),
                                       array('table' => 'maintenance_type_t', 'condition' => 'distribution_t.maintenance_type_id = maintenance_type_t.id', 'type' => 'left'),
                                       array('table' => 'status_t', 'condition' => 'distribution_t.status_id = status_t.id', 'type' => 'left')
                                       );
        $condition              = array('distribution_t.is_active' => 'Y','serial_no' => $serial_no,'distribution_t.item_id'=>$itemId);
        $select                 = 'order_no, distribution_t.id,item_name,installation_date,serial_no,model_name,make_name,district_name,complex_name,court_name,service_provider_name, maintenance_type_name, from_date, to_date, status_name';
        $data['item']        = $this->CoreModel->selectForReport($select,'','distribution_t',$condition,$join,'','',$limit=NULL,$start=NULL,$groupby=NULL); 
        $data['main_content']   = 'home/form_individual_item';     
        
        $this->load->view('templates/standard', $data);
    }
    
    function individualComplaint($itemId,$serial_no) {
        $user_type_id   = $this->session->userdata('user_type_id');
        if($user_type_id == 5) {
            redirect('kelsa-home', 'refresh');
        }
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Complaint Description',
                                 ); 
        $join               = array(
                                       array('table' => 'item_t', 'condition' => 'complaint_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'distribution_t', 'condition' => 'complaint_t.serial_no = distribution_t.serial_no', 'type' => 'left'),
                                       array('table' => 'court_t', 'condition' => 'complaint_t.court_id = court_t.id', 'type' => 'left'),
                                       array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
                                       array('table' => 'complex_t', 'condition' => 'court_t.complex_id = complex_t.id', 'type' => 'left'),
                                       array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
                                       array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left'),                   
                                       array('table' => 'order_t', 'condition' => 'distribution_t.order_id = order_t.id', 'type' => 'left'),
                                       array('table' => 'maintenance_type_t', 'condition' => 'distribution_t.maintenance_type_id = maintenance_type_t.id', 'type' => 'left'),
                                       array('table' => 'status_t', 'condition' => 'distribution_t.status_id = status_t.id', 'type' => 'left')
                                       );
        $condition              = array('complaint_t.is_active' => 'Y','complaint_t.serial_no' => $serial_no,'complaint_t.item_id'=>$itemId);
        $select                 = 'order_no, distribution_t.id,item_name,installation_date,complaint_t.serial_no,model_name,make_name,district_name,complex_name,court_name,service_provider_name, maintenance_type_name, from_date, to_date, status_name, complaint,date_cured, date_registration';
        $data['item']        = $this->CoreModel->selectForReport($select,'','complaint_t',$condition,$join,'','',$limit=NULL,$start=NULL,$groupby=NULL); 
        $data['main_content']   = 'home/form_individual_complaint';     
        
        $this->load->view('templates/standard', $data);
    }
    
    
    function queryBuilder($condition,$select, $groupby){
       return $sql = "  SELECT $select FROM distribution_t
                        LEFT JOIN item_t ON distribution_t.item_id = item_t.id 
                        LEFT JOIN court_t ON distribution_t.currently_at = court_t.id 
                        LEFT JOIN district_t ON court_t.district_id = district_t.id 
                        WHERE $condition 
                        $groupby ";
    }
	
	function searchIndividualData() {
        $serial_no		= $this->input->post('device_id');
        $user_type_id   = $this->session->userdata('user_type_id');
        if($user_type_id == 5) {
            redirect('kelsa-home', 'refresh');
        }
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Item Description',
                                 ); 
        $join               = array(
                                       array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left'),
                                       array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
                                       array('table' => 'complex_t', 'condition' => 'court_t.complex_id = complex_t.id', 'type' => 'left'),
                                       array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
                                       array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left'),                   
                                       array('table' => 'order_t', 'condition' => 'distribution_t.order_id = order_t.id', 'type' => 'left'),
                                       array('table' => 'maintenance_type_t', 'condition' => 'distribution_t.maintenance_type_id = maintenance_type_t.id', 'type' => 'left'),
                                       array('table' => 'status_t', 'condition' => 'distribution_t.status_id = status_t.id', 'type' => 'left')
                                       );
        $condition              = array('distribution_t.is_active' => 'Y','serial_no' => $serial_no);
        $condition_device_id    = array('distribution_t.is_active' => 'Y','distribution_t.id' => $serial_no);
        $select                 = 'order_no, distribution_t.id,item_name,installation_date,serial_no,model_name,make_name,district_name,complex_name,court_name,service_provider_name, maintenance_type_name, from_date, to_date, status_name';
        $data['item']           = $this->CoreModel->selectForReport($select,'','distribution_t',$condition,$join,'','',$limit=NULL,$start=NULL,$groupby=NULL); 
		if(empty($data['item'])) {
			$data['item']        = $this->CoreModel->selectForReport($select,'','distribution_t',$condition_device_id,$join,'','',$limit=NULL,$start=NULL,$groupby=NULL);
		}
        $data['main_content']   = 'home/form_individual_item';     
        
        $this->load->view('templates/standard', $data);
    }

}


