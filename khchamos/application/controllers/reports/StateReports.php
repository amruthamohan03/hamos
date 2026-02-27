
<?php


/*
 ** StateReports
 *
 * @category Reports
 * @since 28-12-2018
 * @function   : PDF for Statewise Report 
 */



if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class StateReports extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        // Your own constructor code
        ini_set("memory_limit", "100000M");
        ini_set('max_execution_time', '1000000');
    }
    
    /*
     ** orderInfo($view)
     *
     * @category Reports
     * @since 28-12-2018
     * @main_table : court_t,order_details_t
     * $view       : html/json/pdf 
     * @function   : PDF for  List of Orders in HAMOS
     */
    
    function orderInfo($view) {
        $db_data  = array();
        $title    = '';
         $join_extra          = array();
        if($_POST) {
            if($view != 'pdf') {
                parse_str($this->input->post('db_data'), $db_data);
            } else {
                $db_data = $_POST;
            }
            $condition              = array('order_t.is_active'=>'Y');
            if($db_data['scheme_id']!='') {
                $scheme_condition = array('scheme_id'=>$db_data['scheme_id']);
                $condition        = array_merge($condition, $scheme_condition);
                $title           .= 'SCHEME - <i>'.$db_data['scheme_text'].'</i>,';
            }
            if($db_data['from_date']!='') {
                $from_condition = array('order_date >'=>$db_data['from_date']);
                $condition      = array_merge($condition, $from_condition);
                $title         .= 'ORDER FROM <i>'.$db_data['from_date'].',';
            }
            if($db_data['to_date']!='') {
                $to_condition   = array('order_date <'=>$db_data['to_date']);
                $condition      = array_merge($condition, $to_condition);
                $title         .= 'TO '.$db_data['to_date'].'</i>,';
            }
            if($db_data['item_id']!='') {
                $item_condition = array('order_details_t.item_id'=>$db_data['item_id']);
                $condition      = array_merge($condition, $item_condition);
                $title         .= 'ITEM - <i>'.$db_data['item_text'].'</i>,';
            }
            if($db_data['maintenance_type_id']!='') {
                $maint_condition = array('maintenance_type_id'=>$db_data['maintenance_type_id']);
                $condition       = array_merge($condition, $maint_condition);
                $title          .= 'MAINTENANCE TYPE - <i>'.$db_data['main_text'].'</i>,';
            }
            if($db_data['service_provider_id']!='') {
                $provider_condition = array('service_provider_id'=>$db_data['service_provider_id']);
                $condition          = array_merge($condition, $provider_condition);
                $title             .= 'SERVICE PROVIDER - <i>'.$db_data['provider_text'].'</i>,';
                $join_extra         = array(
                                            array('table' => 'order_details_t', 'condition' => 'order_t.id = order_details_t.order_id', 'type' => 'left'),
                                            array('table' => 'service_provider_t ', 'condition' => 'order_details_t.service_provider_id = service_provider_t .id', 'type' => 'left')
                                            );
            }
            
            $title  = rtrim($title,',');
            $title  = str_replace(","," AND ",$title);
        } else {
            $condition = array('order_t.is_active'=>'Y');
        }
        $pdf_data      = array(  'title'        => 'Home | Order',
                            'is_active'         => 'order',
                            'main_heading'      => 'ORDER LIST',
                            'form_heading'      => 'Order',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Order List',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'Order',
                            'head'              =>  $title
                    );
        
        $table                  = 'order_t';
        $join                   = array(
                                    array('table' => 'order_details_t', 'condition' => 'order_t.id = order_details_t.order_id', 'type' => 'left'),
//                                    array('table' => 'service_provider_t ', 'condition' => 'order_details_t.service_provider_id = service_provider_t .id', 'type' => 'left'),
//                                    array('table' => 'item_t', 'condition' => 'order_details_t.item_id = item_t.id', 'type' => 'left'),
                                    array('table' => 'scheme_t', 'condition' => 'order_t.scheme_id = scheme_t.id', 'type' => 'left'),                                   
                                    array('table' => 'maintenance_type_t', 'condition' => 'order_t.maintenance_type_id = maintenance_type_t.id', 'type' => 'left'),
//                                    array('table' => 'make_t', 'condition' => 'order_details_t.make_id = make_t.id', 'type' => 'left'),
//                                    array('table' => 'model_t', 'condition' => 'order_details_t.model_id = model_t.id', 'type' => 'left')
                                   );
        
        $select                 = "order_t.id, order_no,order_date,total_amount, maintenance_type_name, scheme_name";
//        $select                 = "order_t.id, model_name, make_name, order_no,order_date,total_amount, maintenance_type_name, scheme_name, item_name, service_provider_name";
        $pdf_data['records']    = $pdf_data['records']            = $this->CoreModel->selectForReport($select,'',$table,$condition,$join,$sortfield='order_date',$sorttype='desc',$limit=NULL,$start=NULL,'order_no, order_t.id, maintenance_type_t.maintenance_type_name, scheme_t.scheme_name');
        if($view == 'html') {
            $pdf_data['district_names']     = $this->CoreModel->selectData('district_t', '*');
            $pdf_data['provider_names']     = $this->CoreModel->selectData('service_provider_t', '*');
            $pdf_data['item_names']         = $this->CoreModel->selectData('item_t', '*');
            $pdf_data['scheme_names']       = $this->CoreModel->selectData('scheme_t', '*');
            $pdf_data['maintenances']       = $this->CoreModel->selectData('maintenance_type_t', '*');
            $join                           = array_merge($join,$join_extra);
            $pdf_data['ordersno']           = $this->CoreModel->selectRecord('order_no', 'order_t',array('order_t.is_active' => 'Y'), NULL);  
            $pdf_data['records']            = $this->CoreModel->selectForReport($select,'',$table,$condition,$join,$sortfield='order_date',$sorttype='desc',$limit=NULL,$start=NULL,'order_no, order_t.id, maintenance_type_t.maintenance_type_name, scheme_t.scheme_name');
            $pdf_data['main_content']       = 'reports/report_order';
            $this->load->view('templates/standard', $pdf_data);
        } 
        else if($view == 'json') {
            $records = $pdf_data['records'];
            echo json_encode($records);
        } else if($view == 'pdf') {
            
            $join                = array_merge($join,$join_extra);
            $pdf_data['records'] = $this->CoreModel->selectForReport($select,'',$table,$condition,$join,$sortfield='order_date',$sorttype='desc',$limit=NULL,$start=NULL,'order_no, order_t.id, maintenance_type_t.maintenance_type_name, scheme_t.scheme_name');
            $html                = $this->load->view('reports/pdf_order', $pdf_data, true);
            $this->printPdf($html, 'order');
        }
    }
    
    /*
     ** orderInfo($view)
     *
     * @category Reports
     * @since 28-12-2018
     * @main_table : court_t,order_details_t
     * $view       : html/json/pdf 
     * @function   : PDF for  List of Orders in HAMOS
     */
    
    function orderInfoView($view) {
        $db_data  = array();
        $title    = '';
        if($_POST) {
            if($view != 'pdf') {
                parse_str($this->input->post('db_data'), $db_data);
            } else {
                $db_data = $_POST;
            }
            $condition              = array('order_t.is_active'=>'Y');
            if($db_data['scheme_id']!='') {
                $scheme_condition = array('scheme_id'=>$db_data['scheme_id']);
                $condition        = array_merge($condition, $scheme_condition);
                $title           .= 'SCHEME - <i>'.$db_data['scheme_text'].'</i>,';
            }
            if($db_data['from_date']!='') {
                $from_condition = array('order_date >'=>$db_data['from_date']);
                $condition      = array_merge($condition, $from_condition);
                $title         .= 'ORDER FROM <i>'.$db_data['from_date'].',';
            }
            if($db_data['to_date']!='') {
                $to_condition   = array('order_date <'=>$db_data['to_date']);
                $condition      = array_merge($condition, $to_condition);
                $title         .= 'TO '.$db_data['to_date'].'</i>,';
            }
            if($db_data['item_id']!='') {
                $item_condition = array('order_details_t.item_id'=>$db_data['item_id']);
                $condition      = array_merge($condition, $item_condition);
                $title         .= 'ITEM - <i>'.$db_data['item_text'].'</i>,';
            }
            if($db_data['maintenance_type_id']!='') {
                $maint_condition = array('maintenance_type_id'=>$db_data['maintenance_type_id']);
                $condition       = array_merge($condition, $maint_condition);
                $title          .= 'MAINTENANCE TYPE - <i>'.$db_data['main_text'].'</i>,';
            }
            if($db_data['service_provider_id']!='') {
                $provider_condition = array('service_provider_id'=>$db_data['service_provider_id']);
                $condition          = array_merge($condition, $provider_condition);
                $title             .= 'SERVICE PROVIDER - <i>'.$db_data['provider_text'].'</i>,';
            }
            $title  = rtrim($title,',');
            $title  = str_replace(","," AND ",$title);
        } else {
            $condition = array('order_t.is_active'=>'Y');
        }
        $pdf_data      = array(  'title'        => 'Home | Order',
                            'is_active'         => 'order',
                            'main_heading'      => 'ORDER LIST',
                            'form_heading'      => 'Order',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Order List',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'Order',
                            'head'              =>  $title
                    );
        
        $table                  = 'order_t';
        $join                   = array(
                                    array('table' => 'order_details_t', 'condition' => 'order_t.id = order_details_t.order_id', 'type' => 'left'),
                                    array('table' => 'service_provider_t ', 'condition' => 'order_details_t.service_provider_id = service_provider_t .id', 'type' => 'left'),
                                    array('table' => 'item_t', 'condition' => 'order_details_t.item_id = item_t.id', 'type' => 'left'),
                                    array('table' => 'scheme_t', 'condition' => 'order_t.scheme_id = scheme_t.id', 'type' => 'left'),                                   
                                    array('table' => 'maintenance_type_t', 'condition' => 'order_t.maintenance_type_id = maintenance_type_t.id', 'type' => 'left'),
                                    array('table' => 'make_t', 'condition' => 'order_details_t.make_id = make_t.id', 'type' => 'left'),
                                    array('table' => 'model_t', 'condition' => 'order_details_t.model_id = model_t.id', 'type' => 'left')
                                   );
        
        $select                 = "order_t.id, model_name, make_name, order_no,order_date,total_amount, maintenance_type_name, scheme_name, item_name, service_provider_name";
        $pdf_data['records']    = $this->CoreModel->selectRecord($select, $table, $condition, $join);
        if($view == 'html') {
            $pdf_data['district_names']     = $this->CoreModel->selectData('district_t', '*');
            $pdf_data['provider_names']     = $this->CoreModel->selectData('service_provider_t', '*');
            $pdf_data['item_names']         = $this->CoreModel->selectData('item_t', '*');
            $pdf_data['scheme_names']       = $this->CoreModel->selectData('scheme_t', '*');
            $pdf_data['maintenances']       = $this->CoreModel->selectData('maintenance_type_t', '*');
            $pdf_data['ordersno']           = $this->CoreModel->selectRecord('order_no', 'order_t',array('order_t.is_active' => 'Y'), NULL);  
            $pdf_data['records']            = $this->CoreModel->selectForReport($select,'',$table,$condition,$join,$sortfield='',$sorttype='',$limit=NULL,$start=NULL,'order_no');
            $pdf_data['main_content']       = 'reports/report_order';
            $this->load->view('templates/standard', $pdf_data);
        } 
        else if($view == 'json') {
            $records = $pdf_data['records'];
            echo json_encode($records);
        } else if($view == 'pdf') {
            $pdf_data['records'] = $this->CoreModel->selectRecord($select, $table, $condition, $join);
            $html                = $this->load->view('reports/pdf_order', $pdf_data, true);
            $this->printPdf($html, 'order');
        }
    }
    
    
    
    /*
     ** userInfo($view)
     *
     * @category Reports
     * @since 28-12-2018
     * @main_table : user_t
     * $view       : html/json/pdf 
     * @function   : PDF for  List of Users in HAMOS
     */
    
    
    function userInfo($view) {
        $user_type_id   = $this->input->post('user_type_id');
        $pdf_data       =   array(  'title'         => 'Home | User',
                                'is_active'         => 'court',
                                'main_heading'      => 'USER LIST',
                                'form_heading'      => 'User',
                                'form_sub_heading'  => 'New Entry',
                                'table_heading'     => 'User List',
                                'breadcrumbs1'      => 'Reports',
                                'breadcrumbs2'      => 'User'
                            );
        $table          = 'user_t';
        if($user_type_id == NULL){
            $condition          = array('user_t.is_active'=>'Y');
        } else if($user_type_id != NULL )  {
            $condition          = array('user_t.is_active'=>'Y', 'user_t.user_type_id' => $user_type_id);
        }
        $join                           = array(
                                            array('table' => 'user_type_t', 'condition' => 'user_t.user_type_id = user_type_t.id', 'type' => 'left'),
                                            array('table' => 'district_t', 'condition' => 'user_t.district_id = district_t.id', 'type' => 'left'),
                                           );
        $select                         = "user_t.user_type_id,user_type_name, name, user_t.id, username, district_name";
        $pdf_data['records']            = $this->CoreModel->selectRecord($select, $table, $condition, $join);
        if($view == 'html') {
            $pdf_data['user_types']     = $this->CoreModel->selectData('user_type_t', '*');
            $pdf_data['main_content']   = 'reports/report_user';
            $this->load->view('templates/standard', $pdf_data);
        } else if($view == 'json') {
            $records = $pdf_data['records'];
            echo json_encode($records);
        } else if($view == 'pdf') {
            $html = $this->load->view('reports/pdf_user', $pdf_data, true);
            $this->printPdf($html, 'user');
        }
    }
    
    
    
    /*
     ** itemCountInfo()
     *
     * @category Reports
     * @since 28-12-2018
     * @main_table : order_details_t
     * $view       : html/json/pdf 
     * @function   : PDF for  List of items in state
     */
    
    
    function itemCountInfo() { 
        $data['records']    = array();
        $join               = array(
                                        array('table' => 'item_t', 'condition' => 'order_details_t.item_id = item_t.id', 'type' => 'left'),
                                        array('table' => 'order_t', 'condition' => 'order_details_t.order_id = order_t.id', 'type' => 'left'),
                                        array('table' => 'make_t', 'condition' => 'order_details_t.make_id = make_t.id', 'type' => 'left'),
                                        array('table' => 'model_t', 'condition' => 'order_details_t.model_id = model_t.id', 'type' => 'left')
                                       );
        $groupby            = 'order_no, order_details_t.item_id, item_name, make_name,model_name,order_t.created_at';
        $table              = 'order_details_t';
        $condition          = array('order_details_t.is_active'=>'Y','order_t.is_active'=>'Y');
        $select             = "sum(quantity) as purchase_no,
                                item_name,sum(no_distribution) as distribution_no, 
                                order_no,
                                order_t.created_at,
                                make_name,
                                model_name";
        $data['records']    = $this->CoreModel->selectForReport($select,'order_details_t.item_id',$table,$condition,$join,'order_t.created_at','desc',$limit=NULL,$start=NULL,$groupby);
        $html               = $this->load->view('reports/pdf_statewise_item', $data, true);
        $this->printPdf($html, 'item');
    }
    
    /*
     ** viewOrder($action)
     *
     * @category Reports
     * @since 28-12-2018
     * @main_table : order_t
     * $action     : html/print 
     * @function   : PDF for  List of Users in HAMOS
     */
    
    function viewOrder($action) {         
        $pdf_data   =   array(  'title'         => 'Home | Order Summary',
                            'main_heading'      => 'ORDER SUMMARY',
                            'form_sub_heading'  => 'Reports',
                            'form_heading'      => 'ORDER SUMMARY',
                            'table_heading'     => 'Order Summary',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'Order Summary'
                    );
        
        if($action == 'html'){
            $pdf_data['main_content']   = 'reports/form_view_order';
            $this->load->view('templates/standard', $pdf_data);
        } else {
            $order_id   = $this->input->get_post('order_id');
            $type       = $this->input->get_post('type');
            $table      = 'order_t';
            $condition  = array('order_details_t.is_active'=>'Y',
                                'order_t.is_active'        => 'Y',
                                'order_t.id'               => $order_id
                            );
            $join       = array(
                                array('table' => 'order_details_t', 'condition' => 'order_t.id = order_details_t.order_id', 'type' => 'left'),
                                array('table' => 'service_provider_t ', 'condition' => 'order_details_t.service_provider_id = service_provider_t .id', 'type' => 'left'),
                                array('table' => 'item_t', 'condition' => 'order_details_t.item_id = item_t.id', 'type' => 'left'),
                                array('table' => 'scheme_t', 'condition' => 'order_t.scheme_id = scheme_t.id', 'type' => 'left'),                                   
                                array('table' => 'maintenance_type_t', 'condition' => 'order_t.maintenance_type_id = maintenance_type_t.id', 'type' => 'left'),
                                array('table' => 'court_t', 'condition' => "split_part(order_t.issued_from, ',', 3) :: int = court_t.id", 'type' => 'left'),
                                array('table' => 'district_t', 'condition' => "split_part(order_t.issued_from, ',', 1) :: int = district_t.id", 'type' => 'left'),
                                array('table' => 'complex_t', 'condition' => "split_part(order_t.issued_from, ',', 2) :: int = complex_t.id", 'type' => 'left'),
                                array('table' => 'make_t', 'condition' => 'order_details_t.make_id = make_t.id', 'type' => 'left'),
                                array('table' => 'model_t', 'condition' => 'order_details_t.model_id = model_t.id', 'type' => 'left'),
                            );
            $select     = "order_t.id as order_id, 
                            complex_name, 
                            district_name, 
                            court_name, 
                            make_name, 
                            model_name, 
                            order_no, 
                            order_date,
                            total_amount, 
                            maintenance_type_name, 
                            scheme_name, 
                            item_name, 
                            service_provider_name, 
                            total_amount, 
                            quantity, 
                            unit_price,
                            issued_from,
                            issued_from_dist,  	
                            issued_from_complex, 
                            issued_from_court";
            $pdf_data['order']  = $this->CoreModel->selectForReport($select,$distinct= NULL,$table,$condition,$join,$sortfield=NULL,$sorttype=NULL,$limit=NULL,$start=NULL,$groupby=NULL);
            $fromDistrict       = array();
            $fromComplex        = array();
            $fromCourt          = array();
            $issued             = array();
            foreach($pdf_data['order'] as $single_order){
                $tempDistrictSplit  = explode(",",$single_order->issued_from_dist); 
            }
            if($tempDistrictSplit[0]!=0){
                for($i=1;$i<=count($tempDistrictSplit);$i++){
                    $sql = "SELECT 
                                court_t.id as court_id, 
                                district_t.id as district_id, 
                                complex_t.id as complex_id, 
                                complex_name,                            
                                district_name, 
                                court_name 
                            FROM order_t 
                            LEFT JOIN court_t ON split_part(order_t.issued_from_court, ',', $i) :: int = court_t.id
                            LEFT JOIN district_t ON split_part(order_t.issued_from_dist, ',', $i) :: int = district_t.id 
                            LEFT JOIN complex_t ON split_part(order_t.issued_from_complex, ',', $i) :: int = complex_t.id 
                            WHERE order_t.is_active = 'Y' AND order_t.id = '$single_order->order_id'";
                    $temp     = $this->CoreModel->custom_fn($sql);
                    $issued = array_merge($issued,$temp);
                }
                $pdf_data['issued'] = $issued;
            }
            if($type == "details"){//For Detailed view of particular order
                $table                      = 'distribution_t';
                if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
                        $condition_temp = array();
                    } else if($this->session->userdata('user_type_id') == 3){
                        $condition_temp = array('court_t.district_id' => $this->session->userdata('district_id'));

                    } else {
                        $condition_temp = array('currently_at' => $this->session->userdata('court_id'));
                    }
                $condition                  = array('distribution_t.is_active'=> 'Y',
                                                    'distribution_t.order_id'       => $order_id
                                                );
                $condition                  = array_merge($condition,$condition_temp);
                $join                       = array(
                                                    array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                                    array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left'),
                                                    array('table' => 'district_t', 'condition' => "court_t.district_id = district_t.id", 'type' => 'left'),
                                                    array('table' => 'complex_t', 'condition' => "court_t.complex_id = complex_t.id", 'type' => 'left')
                                                );
                $select                     = "item_name, 
                                                installation_date, 
                                                currently_at ,
                                                serial_no, 
                                                court_name,
                                                district_name,
                                                complex_name";
                $groupby                    = "item_name,                                                
                                                district_name,
                                                complex_name,
                                                court_name,
                                                currently_at ,
                                                installation_date, 
                                                serial_no";
                $pdf_data['order_details']  = $this->CoreModel->selectForReport($select,$distinct= NULL,$table,$condition,$join,$sortfield=$groupby,$sorttype=NULL,$limit=NULL,$start=NULL,$groupby);                
            } 
            
             if ($action == 'print') { 
                $html = $this->load->view('reports/pdf_view_order', $pdf_data, true);
                $this->printPdf($html, 'Order View');
             }
            echo json_encode($pdf_data);
        }
    }
    
    /*
     ** activityLog()
     *
     * @category Reports
     * @since 04-04-2019
     * @main_table : user_log_t
     * $view       : html/json/pdf 
     * @function   : PDF for  Activity Log
     */
    
    
    function activityLog() { 
        $user_type_id       = $this->session->userdata('user_type_id');
        $district_id        = $this->session->userdata('district_id');
        $condition          = array();
        if($user_type_id == 3 ){
            $condition          = array('user_t.district_id' =>$district_id);
            $data['dist_name']  =  $this->CoreModel->selectRecord('district_name', 'district_t', array('id'=>$district_id), array());
        }
        $data['records']    = array();
        $join               = array(
                                       array('table' => 'user_t', 'condition' => 'user_log_t.user_id = user_t.id', 'type' => 'left')
                                       );
        $groupby            = '';
        $table              = 'user_log_t';
        
        $select             = "name,session_start_to,session_end_to,description,ip,user_log_t.id, activity_time, activity_id";        
        $data['records']    = $this->CoreModel->selectForReport($select,'user_id',$table,$condition,$join,$sortfield='user_log_t.id',$sorttype='DESC',$limit=100,$start=NULL,$groupby);
        $html               = $this->load->view('reports/pdf_statewise_activity_log', $data, true);
        $this->printPdf($html, 'Activity_log');
    }
    
    
    
    
    /*
     ** staffInfo($view)
     *
     * @category Reports
     * @since 06-05-2019
     * @main_table : staff_t
     * $view       : html/json/pdf 
     * @function   : PDF for  List of Staff under e-Court Project
     */
    
    function staffInfo($view) {
        $db_data  = array();
        $title    = '';
        if($_POST) {
            if($view != 'pdf') {
                parse_str($this->input->post('db_data'), $db_data);
            } else {
                $db_data = $_POST;
            }
            $condition              = array('staff_t.is_active'=>'Y');
            if($db_data['designation_id']!=0) {
                $desig_condition = array('designation_id'=>$db_data['designation_id']);
                $condition        = array_merge($condition, $desig_condition);
//                $title           .= 'DESIGNATION - <i>'.$db_data['designation_text'].'</i>,';
            }
            if($db_data['district_id']!=0) {
                $dist_condition = array('staff_t.district_id '=>$db_data['district_id']);
                $condition      = array_merge($condition, $dist_condition);
//                $title         .= 'DISTRICT <i>'.$db_data['district_id'].',';
            }
            if($db_data['complex_id']!=0) {
                $complex_condition   = array('staff_t.complex_id '=>$db_data['complex_id']);
                $condition      = array_merge($condition, $complex_condition);
//                $title         .= 'COMPLEX '.$db_data['complex_id'].'</i>,';
            }
            if($db_data['court_id']!=0) {
                $court_condition = array('staff_t.court_id'=>$db_data['court_id']);
                $condition      = array_merge($condition, $court_condition);
//                $title         .= 'COURT NAME - <i>'.$db_data['court_text'].'</i>,';
            }
            
//            $title  = rtrim($title,',');
//            $title  = str_replace(","," AND ",$title);
        } else {
            $condition = array('staff_t.is_active'=>'Y');
        }
        $pdf_data      = array(  'title'        => 'Home | Staff',
                            'is_active'         => 'order',
                            'main_heading'      => 'STAFF LIST',
                            'form_heading'      => 'Staff',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Staff List',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'Staff',
                            'head'              =>  $title
                    );
        
        $table                  = 'staff_t';
        $join                   = array(
                                    array('table' => 'designation_t', 'condition' => 'staff_t.id = designation_t.id', 'type' => 'left'),                 array('table' => 'court_t', 'condition' => "staff_t.court_id=court_t.id", 'type' => 'left'),
                                    array('table' => 'district_t', 'condition' => "staff_t.district_id=district_t.id", 'type' => 'left'),
                                    array('table' => 'complex_t', 'condition' => "staff_t.complex_id=complex_t.id", 'type' => 'left'),
                                   );
        
        $select                 = "staff_t.*,designation_name,court_name,complex_name,district_name";
        $pdf_data['records']    =  $this->CoreModel->selectForReport($select,'',$table,$condition,$join,$sortfield='',$sorttype='',$limit=NULL,$start=NULL,NULL);
       
        if($view == 'html') {
            $pdf_data['district_names']     = $this->CoreModel->selectData('district_t', '*');
            $pdf_data['designations']   = $this->CoreModel->selectData('designation_t', '*');
            $pdf_data['ordersno']           = $this->CoreModel->selectRecord('*', 'staff_t',array('staff_t.is_active' => 'Y'), NULL);  
            $pdf_data['records']            = $this->CoreModel->selectForReport($select,'',$table,$condition,$join,$sortfield='',$sorttype='',$limit=NULL,$start=NULL,NULL);
            $pdf_data['main_content']       = 'reports/report_staff';
            $this->load->view('templates/standard', $pdf_data);
        } 
        else if($view == 'json') {
            $pdf_data['records']            = $this->CoreModel->selectForReport($select,'',$table,$condition,$join,$sortfield='',$sorttype='',$limit=NULL,$start=NULL,NULL); 
            $records = $pdf_data['records'];
            echo json_encode($records);
        } else if($view == 'pdf') {
            
            
            $pdf_data['records'] = $this->CoreModel->selectForReport($select,'',$table,$condition,$join,$sortfield='',$sorttype='',$limit=NULL,$start=NULL,NULL);
            $html                = $this->load->view('reports/pdf_staff', $pdf_data, true);
            $this->printPdf($html, 'order');
        }
    }
    
    
    
    
    /*
     ** printPdf($html, $title)
     *
     * @category common pdf function
     * @since 28-12-2018
     * $html       : content of pdf
     * $title      : Title of downloaded pdf file 
     * @function   : To setup PDF 
     */
        
       
    function printPdf($html, $title) {
        $this->load->helper(array('dompdf'));
        $print['Attachment'] = false;
        pdf_create($html, $title, $print);
    }

}

