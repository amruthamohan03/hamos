
<?php



/*
 ** DistributionReport
 *
 * @category Reports
 * @since 28-12-2018
 * @main_table : kelsa_kelsa_distribution_t
 * @function   : PDF for Statewise Distribution Report for KELSA
 */


if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class DistributionReport extends CI_Controller {
            
    function distributionInfo($view) {
        $table       = 'kelsa_distribution_t';
        $condition   = array('kelsa_distribution_t.is_active'=>'Y');
        $district_id = $this->input->get_post('district_id');
        $kelsa_id    = $this->input->get_post('kelsa_id');
        $fromdate    = $this->input->get_post('fromdate');
        $todate      = $this->input->get_post('todate');
        $main_type   = $this->input->get_post('maintenance_type_id');
        $make_id     = $this->input->get_post('make_id');
        $provider_id = $this->input->get_post('service_provider_id');
        $item_id     = $this->input->get_post('item_id');
        $this->session->userdata('district_id');
        if($district_id!=NULL){
            $temp = array('kelsa_t.district_id' => $district_id);
            $condition = array_merge($condition,$temp);
        }
        if($kelsa_id!=NULL){
            $temp = array('currently_at' => $kelsa_id);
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
            $temp = array('kelsa_distribution_t.maintenance_type_id' => $main_type);
            $condition = array_merge($condition,$temp);
        }
        
        if($make_id!=NULL){
            $temp = array('kelsa_distribution_t.make_id' => $make_id);
            $condition = array_merge($condition,$temp);
        }
        if($provider_id!=NULL){
            $temp = array('kelsa_distribution_t.service_provider_id' => $provider_id);
            $condition = array_merge($condition,$temp);
        }
        if($item_id!=NULL){
            $temp = array('kelsa_distribution_t.item_id' => $item_id);
            $condition = array_merge($condition,$temp);
        }
        if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
                $condition_temp = array();
            } else if($this->session->userdata('user_type_id') == 5){
                $condition_temp = array('kelsa_t.district_id' => $this->session->userdata('district_id'));
                
            } else {
                $condition_temp = array('currently_at' => $this->session->userdata('kelsa_id'));
            }
        $condition = array_merge($condition,$condition_temp);
        $pdf_data      = array(  'title'        => 'Home | Distribution',
                            'main_heading'      => 'DISTRIBUTION LIST',
                            'table_heading'     => 'Distribution List',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'Distribution'
                    );
        $join               = array(
                                       array('table' => 'item_t', 'condition' => 'kelsa_distribution_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'kelsa_t', 'condition' => 'kelsa_distribution_t.currently_at = kelsa_t.id', 'type' => 'left'),
                                       array('table' => 'district_t', 'condition' => 'kelsa_t.district_id = district_t.id', 'type' => 'left'),
                                       array('table' => 'service_provider_t', 'condition' => 'kelsa_distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'kelsa_distribution_t.make_id = make_t.id', 'type' => 'left'),
                                       array('table' => 'model_t', 'condition' => 'kelsa_distribution_t.model_id = model_t.id', 'type' => 'left'),                   
                                       array('table' => 'order_t', 'condition' => 'kelsa_distribution_t.order_id = order_t.id', 'type' => 'left')
                                       );
        $groupby                = '';
        $select                 = 'order_no, kelsa_distribution_t.id,item_name,installation_date,serial_no,model_name,make_name,district_name, kelsa_name,service_provider_name, kelsa_distribution_t.item_id';
        $pdf_data['records']    = $this->CoreModel->selectForReport($select,'','kelsa_distribution_t',$condition,$join,$sortfield='installation_date',$sorttype='desc',$limit=NULL,$start=NULL,$groupby);
        $table                  = '';
        if($view == 'html') {            
            if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
                $condition = array();
            } else {
                $condition = array('id' => $this->session->userdata('district_id'));
            }
            $pdf_data['district_names']      = $this->CoreModel->selectForReport('*','','district_t',$condition,array(),'id','ASC',$limit=NULL,$start=NULL,array());
            $pdf_data['maintenances']   = $this->CoreModel->selectData('maintenance_type_t', '*');
            $pdf_data['makes']          = $this->CoreModel->selectData('make_t', '*');
            $pdf_data['providers']      = $this->CoreModel->selectData('service_provider_t', '*');
            $pdf_data['items']          = $this->CoreModel->selectData('item_t', '*');
            $pdf_data['main_content']   = 'kelsa/reports/report_distribution';
            $this->load->view('templates/kelsa_template', $pdf_data);
        } 
        else if($view == 'json') {
            $records = $pdf_data['records'];
            echo json_encode($records);
        } else if($view == 'pdf') {
            $condition_kelsa            = array('district_id' => $district_id);
            $pdf_data['kelsa_names']    = $this->CoreModel->selectRecord('*','kelsa_t',$condition_kelsa,array());
            $pdf_data['records']        = $this->CoreModel->selectForReport($select,'','kelsa_distribution_t',$condition,$join,$sortfield=NULL,$sorttype=NULL,$limit=NULL,$start=NULL,$groupby);
            
            $html                       = $this->load->view('kelsa/reports/pdf_distribution', $pdf_data, true);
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


