
<?php

/*
 *  * Order
 *
 * @category e-Court services
 * @since 13-12-2018
 * @main_table : order_t,order_details_t
 * @function   : Insertion, Updation, Deletion of different Orders along with item details
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Order extends CI_Controller {

    function index() {
        $data                           = array('title'   => 'Home | Order',
                                                'is_active'         => 'order',
                                                'main_heading'      => 'Manage Order',
                                                'form_heading'      => 'Order',
                                                'form_sub_heading'  => 'New Entry',
                                                'table_heading'     => 'Order List',
                                                'breadcrumbs1'      => 'Order',
                                                'breadcrumbs2'      => 'New Entry'
                                            );
        $table                          = 'order_t';
        $condition                      = array('order_t.is_active' => 'Y');
        $join                           = array(
                                            array('table' => 'scheme_t', 'condition' => 'order_t.scheme_id = scheme_t.id', 'type' => 'left'),
                                            array('table' => 'maintenance_type_t', 'condition' => 'order_t.maintenance_type_id = maintenance_type_t.id', 'type' => 'left'),
                                        );
        $select                         =    "order_t.maintenance_type_id,
                                            maintenance_type_name, 
                                            scheme_id, 
                                            scheme_name, 
                                            order_t.id, 
                                            order_no, 
                                            scheme_id, 
                                            order_date, 
                                            total_amount, 
                                            payment_status, 
                                            issued_from_dist, 
                                            issued_from_complex, 
                                            issued_from_court";
        $data['records']		= $this->CoreModel->selectRecord($select, $table, $condition, $join);
        $data['provider_names']		= $this->CoreModel->selectForReport('*','','service_provider_t',array('is_active' =>'Y'),array(),'service_provider_name','ASC');
        $data['head_account_names']     = $this->CoreModel->selectForReport('*','','head_account_t',array('is_active' =>'Y'),array(),'head_account_name','ASC');
        $data['item_names']		= $this->CoreModel->selectForReport('*','','item_t',array('is_active' =>'Y'),array(),'item_name','ASC');
        $data['model_names']		= $this->CoreModel->selectForReport('*','','model_t',array('is_active' =>'Y'),array(),'model_name','ASC');
        $data['make_names']             = $this->CoreModel->selectForReport('*','','make_t',array('is_active' =>'Y'),array(),'make_name','ASC');
        $data['scheme_names']		= $this->CoreModel->selectForReport('*','','scheme_t',array('is_active' =>'Y'),array(),'scheme_name','ASC');
        $data['maintenances']		= $this->CoreModel->selectForReport('*','','maintenance_type_t',array('is_active' =>'Y'),array(),'id','ASC');
        $data['district_names']		= $this->CoreModel->selectForReport('*','','district_t',array('is_active' =>'Y'),array(),'id','ASC',$limit=NULL,$start=NULL,array());
        $data['main_content']           = 'home/form_order';
        $this->load->view('templates/standard', $data);
    }

    function crudData($action) {
        $dbdata = array();
        $table  = 'order_t';
        parse_str($this->input->post('db_data'), $db_data);
		
		if ($action == 'Deletion') {
            $dlete_id       = array_keys($db_data);
            $result         = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $dlete_id[0]);
            $result_details = $this->CoreModel->updateWhere('order_details_t', array('is_active' => 'N'), 'order_id', $dlete_id[0]);
            $result_distribution = $this->CoreModel->updateWhere('distribution_t', array('is_active' => 'N'), 'order_id', $dlete_id[0]);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result_details); exit;
        }
		
        $count  = count($db_data['quantity']);
        $dbdata = array(
            'order_no'              => $db_data['order_no'],
            'issued_from_dist'      => implode(',', $db_data['district_id']),
            'issued_from_complex'   => implode(',', $db_data['complex_id']),
            'issued_from_court'     => implode(',', $db_data['court_id']),
            'scheme_id'             => $db_data['scheme_id'],
            'order_date'            => $db_data['order_date'],
            'maintenance_type_id'   => $db_data['maintenance_type_id'],
            'total_amount'          => $db_data['total_amount'],
            'payment_status'        => $db_data['payment_status'],
            'order_type'		    => 1
        );
        if ($action == 'Insertion') {
            $result_id = $this->CoreModel->insertData($table, $dbdata);
            for ($i = 0; $i < $count; $i++) {
                $data = array(
                    'order_id'              => $result_id,
                    'service_provider_id'   => $db_data['service_provider_id'][$i],
                    'item_id'               => $db_data['item_id'][$i],
                    'quantity'              => $db_data['quantity'][$i],
                    'unit_price'            => $db_data['unit_price'][$i],
                    'make_id'               => $db_data['make_id'][$i],
                    'model_id'              => $db_data['model_id'][$i],
                    'unit'                  => 'Nos',
                    'amount'                => 0,
                    'war_amc_period'        => $db_data['war_amc_period'][$i],
                    'head_account_id'		=> $db_data['head_account_id'][$i],
                    //'from_date'           => $db_data['from_date'][$i],
                    //'to_date'             => $db_data['to_date'][$i]
                );
                $result = $this->CoreModel->insertData('order_details_t', $data);
            }
            $this->session->set_flashdata('message', 'Order Saved Successfully...!!');
            echo json_encode($result);
        } else if ($action == 'Updation') {
            $this->CoreModel->updateWhere('order_details_t', array('is_active' => 'N'), 'order_id', $db_data['id']);
            $result = $this->CoreModel->updateWhere($table, $dbdata, 'id', $db_data['id']);
            for ($i = 0; $i < $count; $i++) {
                $data = array(
                    'order_id'              => $db_data['id'],
                    'service_provider_id'   => $db_data['service_provider_id'][$i],
                    'item_id'               => $db_data['item_id'][$i],
                    'quantity'              => $db_data['quantity'][$i],
                    'unit_price'            => $db_data['unit_price'][$i],
                    'make_id'               => $db_data['make_id'][$i],
                    'model_id'              => $db_data['model_id'][$i],
                    'unit'                  => 'Nos',
                    'amount'                => 0,
                    'war_amc_period'        => $db_data['war_amc_period'][$i],
                    'head_account_id'		=> $db_data['head_account_id'][$i],
                    //'from_date'           => $db_data['from_date'][$i],
                    //'to_date'             => $db_data['to_date'][$i]
                );
                $result = $this->CoreModel->insertData('order_details_t', $data);
            }
            $this->session->set_flashdata('message', 'Order Updated Successfully...!!');
            echo json_encode($result);
        }
    }

}
