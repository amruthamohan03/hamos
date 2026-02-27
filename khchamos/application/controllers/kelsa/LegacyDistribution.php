<?php

/*
 * LegacyDistribution
 * @category lowerkelsa
 * @since 28-01-2019
 * @main_table : kelsa_distribution_t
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
        $kelsa_id               = $this->session->userdata('kelsa_id');
        
        $pdf_data['district_names'] = $this->CoreModel->selectRecord('*','district_t',array(),$join=array());
        $pdf_data['maintenances']   = $this->CoreModel->selectData('maintenance_type_t', '*');
        $pdf_data['make_names']     = $this->CoreModel->selectData('make_t', '*');
        $pdf_data['providers']      = $this->CoreModel->selectData('service_provider_t', '*');
        $pdf_data['items']          = $this->CoreModel->selectData('item_t', '*');
        if($this->session->userdata('user_type_id') == 5) {
            $pdf_data['kelsa_names']    = $this->CoreModel->selectRecord('id, kelsa_name', 'kelsa_t',array('district_id' => $district_id), array());
        } else {
            $pdf_data['kelsa_names']    = $this->CoreModel->selectRecord('id, kelsa_name', 'kelsa_t',array(), array());
            
        }
        $pdf_data['status_names']   = $this->CoreModel->selectRecord('id, status_name', 'status_t',array(), array());
        $pdf_data['main_content']   = 'kelsa/form_legacy_distribution';
        $this->load->view('templates/kelsa_template', $pdf_data);
  }
  
  function orderDetails(){
      $order_id = $this->input->post('order_id');
      $join                     = array(
                                    array('table' => 'item_t', 'condition' => 'order_details_t.item_id = item_t.id', 'type' => 'left'),
                                    array('table' => 'service_provider_t', 'condition' => 'order_details_t.service_provider_id = service_provider_t.id', 'type' => 'left')
                                   );         
        $select_fields  = 'item_name, item_t.id, service_provider_name, service_provider_t.id';
        $order_details  = $this->CoreModel->selectRecord($select_fields, 'order_details_t',array('order_details_t.is_active' => 'Y', 'order_details_t.order_id' => $order_id), $join);
            echo json_encode($order_details);
  }
  
  function crudData() {
        $db_data = array();
        $table   = 'kelsa_distribution_t';
        parse_str($this->input->post('db_data'), $db_data);
        $result = $this->CoreModel->updateWhere($table, $db_data, 'id', $db_data['id']);
        echo json_encode($result);
    }
    
    function sessionKelsaId() {
        $kelsa_id  = $this->input->post('kelsa_id');
        $item_id   = $this->input->post('item_id');
        $make_id   = $this->input->post('make_id');
        $model_id  = $this->input->post('model_id');
        $this->session->set_userdata('session_kelsa_id', $kelsa_id);
        $this->session->set_userdata('session_item_id', $item_id);
        $this->session->set_userdata('session_make_id', $make_id);
        $this->session->set_userdata('session_model_id', $model_id);
    }

}


