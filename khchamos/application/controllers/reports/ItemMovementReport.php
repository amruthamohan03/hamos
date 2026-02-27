
<?php



/*
 ** ItemMovementReport
 *
 * @category Reports
 * @since 01-06-2019
 * @main_table : item_movement_t
 * @function   : PDF for Item Movement Report 
 */


if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ItemMovementReport extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        // Your own constructor code
        ini_set("memory_limit", "100000M");
        ini_set('max_execution_time', '1000000');
    }
            
    function movementInfo($view) {
        $table       = 'item_movement_td';
        $condition   = array('item_movement_t.is_active'=>'Y');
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
            $temp = array('uc.district_id' => $district_id);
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
            $temp = array('transfer_date>=' => $fromdate);
            $condition = array_merge($condition,$temp);
        }
        if($todate!=NULL){
            $temp = array('transfer_date <=' => $todate);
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
            $condition_temp = array('uc.district_id' => $this->session->userdata('district_id'));

        } else if($this->session->userdata('user_type_id') == 4){
            $condition_temp = array('item_movement_t.court_id' => $this->session->userdata('court_id'));
        }
        $condition = array_merge($condition,$condition_temp);
        $pdf_data      = array(  'title'        => 'Home | Item Movement',
                            'main_heading'      => 'ITEM MOVEMENT REPORT',
                            'table_heading'     => 'Item Movement Report',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'Item Movement'
                    );
        $join               = array(
                                       array('table' => 'distribution_t', 'condition' => 'item_movement_t.serial_no = distribution_t.serial_no', 'type' => 'left'),
                                       array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'court_t as ft', 'condition' => 'item_movement_t.from_court_id = ft.id', 'type' => 'left'),
                                        array('table' => 'court_t as tt', 'condition' => 'item_movement_t.to_court_id = tt.id', 'type' => 'left'),
                                       array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
                                       array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left'),                   
                                       array('table' => 'order_t', 'condition' => 'distribution_t.order_id = order_t.id', 'type' => 'left'),
                                       array('table' => 'court_t as uc', 'condition' => 'distribution_t.court_id = uc.id', 'type' => 'left'),
                                       );
        $groupby                = '';
        $select                 = 'item_name,model_name,make_name,service_provider_name,item_movement_t.id,item_movement_t.serial_no,item_movement_t.item_id, item_movement_t.from_court_id, to_court_id, transfer_date, ft.court_name as from_court,tt.court_name as to_court';
        $pdf_data['records']    = $this->CoreModel->selectForReport($select,'','item_movement_t',$condition,$join,$sortfield='installation_date',$sorttype='desc',$limit=NULL,$start=NULL,$groupby); 
        $table                  = '';
        $courts   = $this->CoreModel->selectData('court_t', '*'); 
        foreach($courts as $court){
            $temp[$court->id] = $court->court_name;
        }
        $pdf_data['courts']   = $temp;
        if($view == 'html') {   
            if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
                $condition_dist = array();
            } else {
                $condition_dist = array('id' => $this->session->userdata('district_id'));                
            }
            $pdf_data['district_names'] = $this->CoreModel->selectForReport('*','','district_t',$condition_dist,array(),'id','ASC',$limit=NULL,$start=NULL,array());
            $pdf_data['maintenances']   = $this->CoreModel->selectData('maintenance_type_t', '*');
            $pdf_data['makes']          = $this->CoreModel->selectData('make_t', '*');
            $pdf_data['providers']      = $this->CoreModel->selectData('service_provider_t', '*');
            $pdf_data['items']          = $this->CoreModel->selectData('item_t', '*');
            $pdf_data['main_content']   = 'reports/report_item_transfer';
            $this->load->view('templates/standard', $pdf_data);
        } 
        else if($view == 'json') {
            $records = $pdf_data['records']; 
            echo json_encode($records);
        } else if($view == 'pdf') {
            $condition_complex          = array('district_id' => $district_id);
            $pdf_data['complexs']       = $this->CoreModel->selectRecord('*','complex_t',$condition_complex,array());
            $pdf_data['court_names']    = $this->CoreModel->selectRecord('*','court_t',array(),array());
            $pdf_data['records']        = $this->CoreModel->selectForReport($select,'','item_movement_t',$condition,$join,$sortfield='installation_date',$sorttype='desc',$limit=NULL,$start=NULL,$groupby);
            $html                       = $this->load->view('reports/pdf_item_transfer', $pdf_data, true);
            $this->printPdf($html, 'complaint');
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


