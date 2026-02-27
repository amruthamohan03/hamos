<?php

/*
 ** Obsolete
 *
 * @category Lower Courts
 * @since 28-12-2018
 * @main_table : distribution_t(is_obsolete )
 * @function   : Obsolete Items List
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class  Obsolete extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Distributed Items ',
                            'main_heading'      => 'Manage Distributed Items',
                            'form_heading'      => 'Distributed Items',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Distributed Items List',
                            'breadcrumbs1'      => 'Distributed Items',
                            'breadcrumbs2'      => 'New Entry'
                    );
        
        $date_today = date('Y-m-d');
        if($this->session->userdata('user_type_id')=='4'){
            $condition  = array('distribution_t.is_active' => 'Y',
                                'court_id'                 => $this->session->userdata('court_id'));
        }elseif($this->session->userdata('user_type_id')=='3'){
            $condition  = array('distribution_t.is_active' => 'Y',
                                'court_t.district_id'      => $this->session->userdata('district_id'));
        }elseif($this->session->userdata('user_type_id')=='2' || $this->session->userdata('user_type_id')=='1'){
            $condition  = array('distribution_t.is_active' => 'Y');
        }
        
        $join                   = array(
                                        array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                        array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
                                        array('table' => 'court_t', 'condition' => 'distribution_t.court_id = court_t.id', 'type' => 'left'),
                                        array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left'),
                                        array('table' => 'status_t', 'condition' => 'distribution_t.status_id = status_t.id', 'type' => 'left'),
                                        array('table' => 'order_t', 'condition' => 'distribution_t.order_id = order_t.id', 'type' => 'left')
                                       );         
        $select_fields          = 'distribution_t.order_id,distribution_t.item_id,distribution_t.service_provider_id,distribution_t.make_id,distribution_t.model_id, order_no, court_name, status_name, distribution_t.id as d_id, item_name,item_t.id, serial_no, make_name, distribution_t.make_id, model_name, distribution_t.model_id, is_obsolete,age(to_date,CURRENT_DATE) as days, to_date';
        $data['records']        = $this->CoreModel->selectRecord($select_fields, 'distribution_t',$condition, $join);
        $data['main_content']   = 'lowercourt/form_obsolete';
        $this->load->view('templates/standard', $data);
    }

    function update($id, $obsolete) {
        $is_obsolete = ($obsolete=='Y')?'N':'Y';
        $update_data= array(
            "is_obsolete"        => "$is_obsolete"
            );
        $result = $this->CoreModel->updateWhere('distribution_t', $update_data, 'id', $id);
        echo json_encode($is_obsolete);
    }
    function crudData($action) {
        $db_data = array();
        $table   = 'distribution_t';
        parse_str($this->input->post('db_data'), $db_data);
        if($action == 'Deletion') {
            $dlete_id = array_keys($db_data);
            $result = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $this->input->post('db_data'));
            $condition  = array(    'order_id'            => $this->input->post('order_id'),
                                    'item_id'             => $this->input->post('item_id'),
                                    'service_provider_id' => $this->input->post('service_provider_id'),
                                    'make_id'             => $this->input->post('make_id'),
                                    'model_id'            => $this->input->post('model_id')
                                    );
            echo $sql        = "UPDATE order_details_t 
                                SET no_distribution=subquery.item_count
                                FROM (
                                    SELECT count(*) as item_count 
                                    FROM distribution_t 
                                    WHERE item_id=".$condition['item_id']." and make_id=".$condition['make_id']." and model_id =".$condition['model_id']." and order_id=".$condition['order_id']." and service_provider_id =".$condition['service_provider_id']." and is_active='Y'
                                    ) AS subquery
                                WHERE item_id=".$condition['item_id']." and make_id=".$condition['make_id']." and model_id =".$condition['model_id']." and order_id=".$condition['order_id']." and service_provider_id =".$condition['service_provider_id']." and is_active='Y'";
                $result3    = $this->CoreModel->custom_fn_update($sql);
//            $result2    = $this->CoreModel->updateNoDistributionDel('order_details_t', $condition);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result);
        }
    }

}