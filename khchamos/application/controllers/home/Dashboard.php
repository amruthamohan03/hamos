
 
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

class Dashboard extends CI_Controller {

    function index() {
        
        $user_type_id   = $this->session->userdata('user_type_id');
        if($user_type_id == 5) {
            redirect('kelsa-home', 'refresh');
        }
        $court_id       = $this->session->userdata('court_id');
        $district_id    = $this->session->userdata('district_id');
        $join           = array();
        $data           =   array(  'title'             => 'Home',
                                    'main_heading'      => 'Dashboard',
                                 ); 
        
            
   //        -------------------------------------------------------------------------For Pending service Calls......................
       
        if($user_type_id == 3) { //DISTRICT ADMIN
            $join               = array(
                                    array('table' => 'court_t', 'condition' => 'complaint_t.court_id = court_t.id', 'type' => 'left')
                                    ); 
            $select             = 'count(complaint_t.id) as pending_count';
            
            $condition          = array('complaint_t.is_active'  => 'Y',
                                        'court_t.district_id'    => $district_id,
                                        'complaint_t.status'     => '1');
            $data['pend_calls'] = $this->CoreModel->selectForReport($select,'','complaint_t',$condition,$join,'',$sorttype=NULL,$limit=10,$start=NULL,NULL);
        } else if($user_type_id == 4) { //COURT USER
            $join               = array(
                                    array('table' => 'court_t', 'condition' => 'complaint_t.court_id = court_t.id', 'type' => 'left')
                                    ); 
            $select             = 'count(complaint_t.id) as pending_count';
            $condition          = array('complaint_t.is_active'  => 'Y',
                                    'court_t.district_id' => $district_id,
                                    'complaint_t.court_id'=>$court_id,
                                    'complaint_t.status'  => '1');
            $data['pend_calls'] = $this->CoreModel->selectForReport($select,'','complaint_t',$condition,$join,'',$sorttype=NULL,$limit=10,$start=NULL,NULL);
        } else if($user_type_id == 5) { //KELSA DISTRICT ADMIN 
            $join               = array(
                                    array('table' => 'kelsa_t', 'condition' => 'kelsa_complaint_t.kelsa_id = kelsa_t.id', 'type' => 'left')
                                    ); 
            $select             = 'count(kelsa_complaint_t.id) as pending_count';
            
            $condition          = array('kelsa_complaint_t.is_active'  => 'Y',
                                        'kelsa_t.district_id'    => $district_id,
                                        'kelsa_complaint_t.status'     => '1');
            $data['pend_calls'] = $this->CoreModel->selectForReport($select,'','kelsa_complaint_t',$condition,$join,'',$sorttype=NULL,$limit=10,$start=NULL,NULL);
        } else if($user_type_id == 6) { //KELSA OFFICE USER
            $join               = array(
                                    array('table' => 'kelsa_t', 'condition' => 'kelsa_complaint_t.kelsa_id = kelsa_t.id', 'type' => 'left')
                                    ); 
            $select             = 'count(kelsa_complaint_t.id) as pending_count';
            
            $condition          = array('kelsa_complaint_t.is_active'  => 'Y',
                                        'kelsa_t.district_id'    => $district_id,
                                        'kelsa_complaint_t.court_id'=>$kelsa_id,
                                        'kelsa_complaint_t.status'     => '1');
            $data['pend_calls'] = $this->CoreModel->selectForReport($select,'','kelsa_complaint_t',$condition,$join,'',$sorttype=NULL,$limit=10,$start=NULL,NULL);
        }
        else if($user_type_id == 1 || $user_type_id == 2) { //STATE LEVEL USER
	    
            $data['pend_calls'] = array();
        }
        
        $join           = array();
        $select         = '';
        
//        -------------------------------------------------------------------------For Pending service Calls......................
        
        
        
        if($user_type_id == 3) { //DISTRICT ADMIN
            $join       = array(
                               array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left')
                               ); 
	    
            $condition_all              = array('distribution_t.is_active'  => 'Y',
						'court_t.district_id'       => $district_id);
	    
            $condition_amc_or_warranty  = array('distribution_t.is_active'  => 'Y',
                                                'to_date>='                 => date('Y-m-d'),
                                                'court_t.district_id'       => $district_id);
	    
            $data['item_count_all']		    = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_all, $join);
            $data['item_count_amc_or_warranty']     = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_amc_or_warranty, $join);
            
        } else if($user_type_id == 4) { // COURT USER
	    
            $condition_all              = array('distribution_t.is_active'  => 'Y',
						'court_id'       => $court_id);
	    
            $condition_amc_or_warranty  = array('distribution_t.is_active'  => 'Y',
                                                'to_date>=' => date('Y-m-d'),
                                                'court_id'       => $court_id);
	    
            $data['item_count_all']		    = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_all, $join);
            $data['item_count_amc_or_warranty']     = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_amc_or_warranty, $join);
        
	} else { //STATE LEVEL USER
	    
	    $condition_all              = array('distribution_t.is_active'  => 'Y');
	    
            $condition_amc_or_warranty  = array('distribution_t.is_active'  => 'Y',
                                                'to_date>=' => date('Y-m-d'));
	    
            $data['item_count_all']		    = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_all, $join);
            $data['item_count_amc_or_warranty']     = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_amc_or_warranty, $join);
            
        }
        
//        For Donut Chart-------------------------------------------------------------------------------------------
        
        if($user_type_id == 3) { //DISTRICT ADMIN
            $join               = array(
                                    array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left')
                                    ); 
            $condition_work     = array('distribution_t.is_active'  => 'Y',
                                    'court_t.district_id'       => $district_id,
                                    'status_id'                 => 1);	    
            $data['item_work']  = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_work, $join);
            $condition_not      = array('distribution_t.is_active'  => 'Y',
                                    'court_t.district_id'       => $district_id,
                                    'status_id'                 => 2);	    
            $data['item_not']   = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_not, $join);
            $condition_trans    = array('distribution_t.is_active'  => 'Y',
                                    'court_t.district_id'       => $district_id,
                                    'status_id'                 => 3);	    
            $data['item_trans'] = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_trans, $join);
            $condition_obsolete = array('distribution_t.is_active'  => 'Y',
                                    'court_t.district_id'       => $district_id,
                                    'status_id'                 => 4);	    
            $data['item_obsolate']  = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_obsolete, $join);
           
            
        } else if($user_type_id == 4) { // COURT USER
	    
            $condition_work     = array('distribution_t.is_active'  => 'Y',
                                    'court_id'       => $court_id,
                                    'status_id'                 => 1);	    
            $data['item_work']  = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_work, $join);
            $condition_not      = array('distribution_t.is_active'  => 'Y',
                                    'court_id'       => $court_id,
                                    'status_id'                 => 2);	    
            $data['item_not']   = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_not, $join);
            $condition_trans    = array('distribution_t.is_active'  => 'Y',
                                    'court_id'       => $court_id,
                                    'status_id'                 => 3);	    
            $data['item_trans'] = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_trans, $join);
            $condition_obsolete = array('distribution_t.is_active'  => 'Y',
                                    'court_id'       => $court_id,
                                    'status_id'                 => 4);	    
            $data['item_obsolate']  = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_obsolete, $join);
        
	} else { //STATE LEVEL USER
	    
	    $condition_work     = array('distribution_t.is_active'  => 'Y',
                                    'status_id'                 => 1);	    
            $data['item_work']  = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_work, $join);
            $condition_not      = array('distribution_t.is_active'  => 'Y',
                                    'status_id'                 => 2);	    
            $data['item_not']   = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_not, $join);
            $condition_trans    = array('distribution_t.is_active'  => 'Y',
                                    'status_id'                 => 3);	    
            $data['item_trans'] = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_trans, $join);
            $condition_obsolete = array('distribution_t.is_active'  => 'Y',
                                    'status_id'                 => 4);	    
            $data['item_obsolate']  = $this->CoreModel->selectRecord(' count(distribution_t.id) as items', 'distribution_t',$condition_obsolete, $join);
        }
        
        
    //        For Bar Chart-------------------------------------------------------------------------------------------
        
        if($user_type_id == 3) { //DISTRICT ADMIN
            $join               = array(
                                    array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left'),
                                    array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left')
                                    ); 
            $condition     = array('distribution_t.is_active'  => 'Y',
                                    'court_t.district_id'       => $district_id);
            $select             = 'item_name, count(distribution_t.id) as item_count';
            $groupby            = 'item_name';
            $data['items']  = $this->CoreModel->selectForReport($select,'','distribution_t',$condition,$join,'item_count',$sorttype='DESC',$limit=10,$start=NULL,$groupby);
            
        } else if($user_type_id == 4) { // COURT USER
	     $join               = array(
                                    array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left')
                                    ); 
            $condition     = array('distribution_t.is_active'  => 'Y',
                                    'court_id'       => $court_id);
            $select             = 'item_name, count(distribution_t.id) as item_count';
            $groupby            = 'item_name';
            $data['items']  = $this->CoreModel->selectForReport($select,'','distribution_t',$condition,$join,'item_count',$sorttype='DESC',$limit=10,$start=NULL,$groupby);
            
	} else { //STATE LEVEL USER
	    
	     $join               = array(
                                    array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left')
                                    ); 
            $condition     = array('distribution_t.is_active'  => 'Y');
            $select             = 'item_name, count(distribution_t.id) as item_count';
            $groupby            = 'item_name';
            $data['items']  = $this->CoreModel->selectForReport($select,'','distribution_t',$condition,$join,'item_count',$sorttype='DESC',$limit=10,$start=NULL,$groupby);
            
        }
        
          
        $condition              = array('distribution_t.is_active' => 'Y');
        $join                   = array(
                                    array('table' => 'order_details_t', 'condition' => 'order_details_t.order_id = order_t.id', 'type' => 'left')
                                   ); 
        $data['main_content']   = 'home/form_dashboard';
        
        //Fetch Districtwise Items//
        $condition = array('distribution_t.is_active' => 'Y');
        $join                   = array(
                                       array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left'),
                                       array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
                                       );
        $groupby                = array('distribution_t.item_id', 'district_t.id', 'item_t.item_name');
        $select                 = 'item_name, district_name, count(distribution_t.id) as count, distribution_t.item_id';
        $data['districtwise_item_count']    = $this->CoreModel->selectForReport($select,'','distribution_t',$condition,$join,'district_t.id',$sorttype=NULL,$limit=NULL,$start=NULL,$groupby);
        //Fetch Districtwise Items//
        
        
        //Fetch districts//
        $table                  = 'district_t';
        $join                   = array();
        $select                 = "district_name,district_t.id";
		if($user_type_id == 3) {
			$condition              = array('is_active'=>'Y', 'id' => $district_id);
                        $data['districts']      = $this->CoreModel->selectForReport($select,'',$table,$condition,$join,'id','ASC',$limit=NULL,$start=NULL,array());
//			$data['districts']      = $this->CoreModel->selectRecord($select, $table, $condition, $join);
		} else if($user_type_id == 4) {
			//Fetch Courtwise Items//
			$condition = array('distribution_t.is_active' => 'Y');
			$join                   = array(
										   array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
										   array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left')
										   );
			$groupby                = array('distribution_t.item_id', 'court_t.id', 'item_t.item_name');
			$select                 = 'item_name, court_name, count(distribution_t.id) as count, distribution_t.item_id';
			$data['districtwise_item_count']    = $this->CoreModel->selectForReport($select,'','distribution_t',$condition,$join,$sortfield=NULL,$sorttype=NULL,$limit=NULL,$start=NULL,$groupby);
			//Fetch Courtwise Items//
			$condition              = array('is_active'=>'Y', 'id' => $court_id);
			$data['districts']      = $this->CoreModel->selectRecord('court_name as district_name,district_id as id', 'court_t', $condition, array());
		} else {
			$condition              = array('is_active'=>'Y');
			$data['districts']      = $this->CoreModel->selectForReport($select,'',$table,array_merge($condition, array('id !=' => 17)),$join,'id','ASC',$limit=NULL,$start=NULL,array());
		}
        //Fetch districts//
        
        
        //Fetch Item Details//
        $condition = array('distribution_t.is_active' => 'Y');
        $join                   = array(
                                       array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left')
                                       );
        $groupby                = array('distribution_t.item_id', 'distribution_t.make_id', 'item_t.item_name', 'make_t.make_name');
        $select                 = 'item_name, make_name, count(distribution_t.id) as count, distribution_t.item_id';
        $data['item_details']   = $this->CoreModel->selectForReport($select,'','distribution_t',$condition,$join,$sortfield=NULL,$sorttype=NULL,$limit=NULL,$start=NULL,$groupby);
        //Fetch Item Details//
        
        $this->load->view('templates/standard', $data);
    }

}


