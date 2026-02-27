<?php

/*
 * LegacyDistribution
 * @category lowercourt
 * @since 28-01-2019
 * @main_table : distribution_t
 * @function   : View/Update/Delete Old hamos Distribution entries
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class LegacyDistribution extends CI_Controller {
    
    public function index() {
        $pdf_data   =   array(
                        'title'             => 'Home | Distribution',
                        'main_heading'      => 'Hardware Update',
                        'breadcrumbs1'      => 'Hardware',
                        'breadcrumbs2'      => 'Updation'
                    );
        
        $district_id            = $this->session->userdata('district_id');
        $court_id               = $this->session->userdata('court_id');
        
        $pdf_data['district_names'] = $this->CoreModel->selectRecord('*','district_t',array(),$join=array());
        $pdf_data['maintenances']   = $this->CoreModel->selectData('maintenance_type_t', '*');
        $pdf_data['make_names']     = $this->CoreModel->selectData('make_t', '*');
        $pdf_data['providers']      = $this->CoreModel->selectData('service_provider_t', '*');
        $pdf_data['items']          = $this->CoreModel->selectData('item_t', '*');
        if($this->session->userdata('user_type_id') == 3) {
            $pdf_data['court_names']    = $this->CoreModel->selectRecord('id, court_name', 'court_t',array('district_id' => $district_id), array());
        } else {
            $pdf_data['court_names']    = $this->CoreModel->selectRecord('id, court_name', 'court_t',array('id' => $court_id), array());
            
        }
        $pdf_data['status_names']   = $this->CoreModel->selectRecord('id, status_name', 'status_t',array(), array());
        $pdf_data['main_content']   = 'lowercourt/form_legacy_distribution';
        $this->load->view('templates/standard', $pdf_data);
  }
  
  function orderDetails(){
      $order_id = $this->input->post('order_id');
      $join                     = array(
                                    array('table' => 'item_t', 'condition' => 'order_details_t.item_id = item_t.id', 'type' => 'left'),
                                    array('table' => 'service_provider_t', 'condition' => 'order_details_t.service_provider_id = service_provider_t.id', 'type' => 'left')
                                   );         
        $select_fields  = 'item_name, order_details_t.item_id, service_provider_name, service_provider_t.id';
        $order_details  = $this->CoreModel->selectRecord($select_fields, 'order_details_t',array('order_details_t.is_active' => 'Y', 'order_details_t.order_id' => $order_id), $join);
            echo json_encode($order_details);
  }
  
  function crudData() {
        $db_data = array();
        $table   = 'distribution_t';
        parse_str($this->input->post('db_data'), $db_data); 
        
        $result = $this->CoreModel->updateWhere($table, array_merge($db_data,array('currently_at'=> $db_data['court_id'])), 'id', $db_data['id']); 
        $sql        = "UPDATE order_details_t 
                                SET no_distribution=subquery.item_count
                                FROM (
                                    SELECT count(*) as item_count 
                                    FROM distribution_t 
                                    WHERE item_id=".$db_data['item_id']." and make_id=".$db_data['make_id']." and model_id =".$db_data['model_id']." and order_id=".$db_data['order_id']." and service_provider_id =".$db_data['service_provider_id']." and is_active='Y'
                                    ) AS subquery
                                WHERE item_id=".$db_data['item_id']." and make_id=".$db_data['make_id']." and model_id =".$db_data['model_id']." and order_id=".$db_data['order_id']." and service_provider_id =".$db_data['service_provider_id']." and is_active='Y'";
                $result2    = $this->CoreModel->custom_fn_update($sql);
        echo json_encode($result);
    }
    
    function sessionCourtId() {
        $court_id  = $this->input->post('court_id');
        $item_id   = $this->input->post('item_id');
        $make_id   = $this->input->post('make_id');
        $model_id  = $this->input->post('model_id');
        $this->session->set_userdata('session_court_id', $court_id);
        $this->session->set_userdata('session_item_id', $item_id);
        $this->session->set_userdata('session_make_id', $make_id);
        $this->session->set_userdata('session_model_id', $model_id);
    }

}


