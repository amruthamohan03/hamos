
<?php



/*
 ** DistributionReport
 *
 * @category Reports
 * @since 28-12-2018
 * @main_table : distribution_t
 * @function   : PDF for Statewise Distribution Report 
 */


if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class DistributionReport extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        // Your own constructor code
        ini_set("memory_limit", "100000M");
        ini_set('max_execution_time', '1000000');
    }
            
    function distributionInfo($view) {
        $table       = 'distribution_t';
        $condition   = array('distribution_t.is_active'=>'Y');
        $district_id = $this->input->get_post('district_id');
        $complex_id  = $this->input->get_post('complex_id');
        $court_id    = $this->input->get_post('court_id');
        $fromdate    = $this->input->get_post('fromdate');
        $todate      = $this->input->get_post('todate');
        $main_type   = $this->input->get_post('maintenance_type_id');
        $make_id     = $this->input->get_post('make_id');
        $provider_id = $this->input->get_post('service_provider_id');
        $item_id     = $this->input->get_post('item_id');
        $this->session->userdata('district_id');
        $condition_court  = array();
        if($district_id!=NULL){
            $temp = array('court_t.district_id' => $district_id);
            $condition = array_merge($condition,$temp);
        }
        if($complex_id!=NULL){
            $temp = array('complex_id' => $complex_id);
            
            $condition = array_merge($condition,$temp);
        }
        if($court_id!=NULL){
            $temp = array('currently_at' => $court_id);
            $condition = array_merge($condition,$temp);
        }
        if($fromdate!=NULL){
            $temp = array(' installation_date >=' => $fromdate);
            $condition = array_merge($condition,$temp);
        }
        if($todate!=NULL){
            $temp = array(' installation_date <=' => $todate);
            $condition = array_merge($condition,$temp);
        }
        if($main_type!=NULL){
            $temp = array('distribution_t.maintenance_type_id' => $main_type);
            $condition = array_merge($condition,$temp);
        }
        
        if($make_id!=NULL){
            $temp = array('distribution_t.make_id' => $make_id);
            $condition = array_merge($condition,$temp);
        }
        if($provider_id!=NULL){
            $temp = array('distribution_t.service_provider_id' => $provider_id);
            $condition = array_merge($condition,$temp);
        }
        if($item_id!=NULL){
            $temp = array('distribution_t.item_id' => $item_id);
            $condition = array_merge($condition,$temp);
        }
        if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
                $condition_temp = array();
            } else if($this->session->userdata('user_type_id') == 3){
                $condition_temp = array('court_t.district_id' => $this->session->userdata('district_id'));
                
            } else {
                $condition_temp = array('currently_at' => $this->session->userdata('court_id'));
            }
        $condition = array_merge($condition,$condition_temp);
        $pdf_data      = array(  'title'        => 'Home | Distribution',
                            'main_heading'      => 'DISTRIBUTION LIST',
                            'table_heading'     => 'Distribution List',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'Distribution'
                    );
        $join               = array(
                                       array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left'),
                                       array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
                                       array('table' => 'complex_t', 'condition' => 'court_t.complex_id = complex_t.id', 'type' => 'left'),
                                       array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
                                       array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left'),                   
                                       array('table' => 'order_t', 'condition' => 'distribution_t.order_id = order_t.id', 'type' => 'left')
                                       );
        $groupby                = '';
        $select                 = 'order_no, distribution_t.id,item_name,installation_date,serial_no,model_name,make_name,district_name,complex_name,court_name,service_provider_name';
        $pdf_data['records']    = $this->CoreModel->selectForReport($select,'','distribution_t',$condition,$join,$sortfield='installation_date',$sorttype='desc',$limit=NULL,$start=NULL,$groupby);
        $table                  = '';
        if($view == 'html') {            
            if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
                $condition = array();
            } else {
                $condition = array('id' => $this->session->userdata('district_id'));
                
            }
            $pdf_data['district_names'] = $this->CoreModel->selectForReport('*','','district_t',$condition,array(),'id','ASC',$limit=NULL,$start=NULL,array());
            $pdf_data['maintenances']   = $this->CoreModel->selectData('maintenance_type_t', '*');
            $pdf_data['makes']          = $this->CoreModel->selectData('make_t', '*');
            $pdf_data['providers']      = $this->CoreModel->selectData('service_provider_t', '*');
            $pdf_data['items']          = $this->CoreModel->selectData('item_t', '*');
            $pdf_data['main_content']   = 'reports/report_distribution';
            $this->load->view('templates/standard', $pdf_data);
        } 
        else if($view == 'json') {
            $records = $pdf_data['records'];
            echo json_encode($records);
        } else if($view == 'pdf') {
            $condition_complex          = array('district_id' => $district_id);
            $pdf_data['complexs']       = $this->CoreModel->selectRecord('*','complex_t',$condition_complex,array());
            
            $pdf_data['court_names']    = $this->CoreModel->selectRecord('*','court_t',$condition_court,array());
            $pdf_data['records']        = $this->CoreModel->selectForReport($select,'','distribution_t',$condition,$join,$sortfield=NULL,$sorttype=NULL,$limit=NULL,$start=NULL,$groupby);
            
            $html                       = $this->load->view('reports/pdf_distribution', $pdf_data, true);
            $this->printPdf($html, 'distribution');
        }
    }
    
    
    /*
     ** expiredInfo($view)
     *
     * @category Reports
     * @since 25-03-2019
     * @main_table : distribution_t
     * $view       : html/json/pdf 
     * @function   : PDF for  items that expired soon
     */
    function expiredInfo() {
        $court_id        = $this->session->userdata('court_id');
        $district_id     = $this->session->userdata('district_id');
        $user_type_id    = $this->session->userdata('user_type_id');
        $pdf_data      = array(  'title'         => 'Home | Court',
                            'main_heading'      => 'Items which will expired shortly',
                            'form_heading'      => 'Expired',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Expired within 30 days',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'Court'
                    );
        if($user_type_id == 4) {
           $sql = 'SELECT to_date,district_name,serial_no,day,court_name,make_name,model_name,item_name,installation_date ,complex_name FROM 
                   (
                    SELECT to_date,serial_no,make_id,model_id,item_id,installation_date ,currently_at,is_active,cast( ((extract(epoch from to_date ::date) - extract(epoch from from_date ::date))/(60*60*24)::integer) as int) as day FROM distribution_t  WHERE distribution_t.is_active = '."'Y'".'
                   )s  
                    LEFT JOIN court_t ON s.currently_at = court_t.id 
                    LEFT JOIN district_t ON court_t.district_id = district_t.id 
                    LEFT JOIN item_t ON s.item_id = item_t.id
                    LEFT JOIN make_t ON s.make_id = make_t.id
                    LEFT JOIN model_t ON s.model_id = model_t.id 
                    LEFT JOIN complex_t ON court_t.complex_id = complex_t.id   
                    WHERE currently_at = '.$court_id.' AND court_t.is_active = '."'Y'".' AND s.is_active = '."'Y'".' and s.day < 30 and s.day>0';
            
        }
        else if($user_type_id == 3) {
            
            $sql = 'SELECT to_date,district_name,serial_no,day,court_name,make_name,model_name,item_name,installation_date ,complex_name FROM 
                   (
                    SELECT to_date,serial_no,make_id,model_id,item_id,installation_date ,currently_at,is_active,cast( ((extract(epoch from to_date ::date) - extract(epoch from from_date ::date))/(60*60*24)::integer) as int) as day FROM distribution_t WHERE distribution_t.is_active = '."'Y'".'
                   )s  
                    LEFT JOIN court_t ON s.currently_at = court_t.id 
                    LEFT JOIN district_t ON court_t.district_id = district_t.id 
                    LEFT JOIN item_t ON s.item_id = item_t.id
                    LEFT JOIN make_t ON s.make_id = make_t.id
                    LEFT JOIN model_t ON s.model_id = model_t.id 
                    LEFT JOIN complex_t ON court_t.complex_id = complex_t.id   
                    WHERE court_t.is_active = '."'Y'".' AND court_t.district_id = '.$district_id.' AND s.day < 30 and s.day>0';
           
        } else {
            $sql = 'SELECT to_date,district_name,serial_no,day,court_name,make_name,model_name,item_name,installation_date ,complex_name FROM 
                   (
                    SELECT to_date,serial_no,make_id,model_id,item_id,installation_date ,currently_at,is_active,cast( ((extract(epoch from to_date ::date) - extract(epoch from from_date ::date))/(60*60*24)::integer) as int) as day FROM distribution_t WHERE distribution_t.is_active = '."'Y'".'
                   )s  
                    LEFT JOIN court_t ON s.currently_at = court_t.id 
                    LEFT JOIN district_t ON court_t.district_id = district_t.id 
                    LEFT JOIN item_t ON s.item_id = item_t.id
                    LEFT JOIN make_t ON s.make_id = make_t.id
                    LEFT JOIN model_t ON s.model_id = model_t.id 
                    LEFT JOIN complex_t ON court_t.complex_id = complex_t.id   
                    WHERE court_t.is_active = '."'Y'".' AND s.is_active = '."'Y'".' and s.day < 30 and s.day>0';
            
        }
//        $join               = array(
//                                       array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
//                                       array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left'),
//                                       array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
//                                       array('table' => 'complex_t', 'condition' => 'court_t.complex_id = complex_t.id', 'type' => 'left'),
//                                       array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
//                                       array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
//                                       array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left'),                   
//                                       array('table' => 'order_t', 'condition' => 'distribution_t.order_id = order_t.id', 'type' => 'left')
//                                    );
//        $select                 = 'order_no, distribution_t.id,item_name,installation_date,serial_no,model_name,make_name,district_name,complex_name,court_name,service_provider_name, from_date, to_date';
//        
//        $pdf_data['records']    = $this->CoreModel->selectForReport($select,'',$table,$condition,$join,$sortfield='installation_date',$sorttype='desc',$limit=NULL,$start=NULL,$groupby=NULL);
//      
        
        $pdf_data['records']    = $this->CoreModel->custom_fn($sql);
        $html = $this->load->view('reports/pdf_expired', $pdf_data, true);
        $this->printPdf($html, 'Expired');
    }
    
    function distributionStatus($view) {
        $table       = 'distribution_t';
        $condition   = array('distribution_t.is_active'=>'Y');
        $district_id = $this->input->get_post('district_id');
        $complex_id  = $this->input->get_post('complex_id');
        $court_id    = $this->input->get_post('court_id');
        $fromdate    = $this->input->get_post('fromdate');
        $todate      = $this->input->get_post('todate');
        $main_type   = $this->input->get_post('maintenance_type_id');
        $make_id     = $this->input->get_post('make_id');
        $provider_id = $this->input->get_post('service_provider_id');
        $item_id     = $this->input->get_post('item_id');
        $order_id    = $this->input->get_post('order_id');
        $scheme_id   = $this->input->get_post('scheme_id');
        $report_id   = $this->input->get_post('report_id');
        $this->session->userdata('district_id');
        $condition_court  = array();
        if($district_id!=NULL){
            $temp = array('court_t.district_id' => $district_id);
            $condition = array_merge($condition,$temp);
        }
        if($complex_id!=NULL){
            $temp = array('complex_id' => $complex_id);
            
            $condition = array_merge($condition,$temp);
            $condition_court    = array('complex_id' => $complex_id);
        }
        if($court_id!=NULL){
            $temp = array('currently_at' => $court_id);
            $condition = array_merge($condition,$temp);
        }
//        if($fromdate!=NULL){
//            $temp = array(' installation_date >=' => $fromdate);
//            $condition = array_merge($condition,$temp);
//        }
//        if($todate!=NULL){
//            $temp = array(' installation_date <=' => $todate);
//            $condition = array_merge($condition,$temp);
//        }
//        if($main_type!=NULL){
//            $temp = array('distribution_t.maintenance_type_id' => $main_type);
//            $condition = array_merge($condition,$temp);
//        }
//        
//        if($make_id!=NULL){
//            $temp = array('distribution_t.make_id' => $make_id);
//            $condition = array_merge($condition,$temp);
//        }
//        if($provider_id!=NULL){
//            $temp = array('distribution_t.service_provider_id' => $provider_id);
//            $condition = array_merge($condition,$temp);
//        }
//        if($item_id!=NULL){
//            $temp = array('distribution_t.item_id' => $item_id);
//            $condition = array_merge($condition,$temp);
//        }
        
        if($order_id!=NULL){
            $temp = array('distribution_t.order_id' => $order_id);
            $condition = array_merge($condition,$temp);
            $pdf_data['order_no']= $order_id;
        }else {
            
            $condition = array_merge($condition,array());
        }
        
        if($scheme_id!=NULL){
            $temp = array('order_t.scheme_id' => $scheme_id);
            $condition = array_merge($condition,$temp);
        }
        
        if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
                $condition_temp = array();
            } else if($this->session->userdata('user_type_id') == 3){
                $condition_temp = array('court_t.district_id' => $this->session->userdata('district_id'));
                
            } else {
                $condition_temp = array('currently_at' => $this->session->userdata('court_id'));
            }
        $condition  = array_merge($condition,$condition_temp);  
        $condition1 = array_merge($condition,$condition_temp); 
        $pdf_data      = array(  'title'        => 'Home | Distribution',
                            'main_heading'      => 'DISTRIBUTION LIST',
                            'table_heading'     => 'Distribution List',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'Distribution'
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
                                       array('table' => 'scheme_t', 'condition' => 'order_t.scheme_id = scheme_t.id', 'type' => 'left')
                                       );
        $groupby                = 'district_name,complex_name,court_name,item_name,make_name,model_name';
        $select                 = 'district_name,complex_name,item_name,count(*),court_name,max(scheme_name) as scheme_name,make_name,model_name';
        $pdf_data['records']    = $this->CoreModel->selectForReport($select,'','distribution_t',$condition,$join,$sortfield='court_name',$sorttype='asc',$limit=NULL,$start=NULL,$groupby);
        $table                  = '';
        if($view == 'html') {            
            if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
                $condition = array();
            } else {
                $condition = array('id' => $this->session->userdata('district_id'));
                
            }
            $pdf_data['district_names'] = $this->CoreModel->selectForReport('*','','district_t',$condition,array(),'id','ASC',$limit=NULL,$start=NULL,array());
            $pdf_data['maintenances']   = $this->CoreModel->selectForReport('*','','maintenance_type_t',array('is_active' =>'Y'),array(),'id','ASC');
            $pdf_data['makes']          = $this->CoreModel->selectForReport('*','','make_t',array('is_active' =>'Y'),array(),'make_name','ASC');
            $pdf_data['providers']      = $this->CoreModel->selectForReport('*','','service_provider_t',array('is_active' =>'Y'),array(),'service_provider_name','ASC');
            $pdf_data['items']          = $this->CoreModel->selectForReport('*','','item_t',array('is_active' =>'Y'),array(),'item_name','ASC');
            $pdf_data['orders']         = $this->CoreModel->selectForReport('*','','order_t',array('is_active' =>'Y'),array(),'id','ASC');
            $pdf_data['schemes']         = $this->CoreModel->selectForReport('*','','scheme_t',array('is_active' =>'Y'),array(),'scheme_name','ASC');
            $pdf_data['main_content']   = 'reports/report_distribution_status'; 
            $this->load->view('templates/standard', $pdf_data);
        } 
        else if($view == 'json') {
            $records = $pdf_data['records'];
            echo json_encode($records);
        } else if($view == 'pdf') {
            $condition_complex          = array('district_id' => $district_id);
            $pdf_data['order_no'] = $this->input->get_post('order_no');
            
//            $pdf_data['complexs']       = $this->CoreModel->selectRecord('*','complex_t',$condition_complex,array());    
//            $pdf_data['court_names']    = $this->CoreModel->selectRecord('*','court_t',$condition_court,array());
            $pdf_data['records']        = $this->CoreModel->selectForReport($select,'','distribution_t',$condition1,$join,$sortfield=$groupby,$sorttype=NULL,$limit=NULL,$start=NULL,$groupby);
            
            $html                       = $this->load->view('reports/pdf_distribution_status', $pdf_data, true);
            $this->printPdf($html, 'distribution');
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


