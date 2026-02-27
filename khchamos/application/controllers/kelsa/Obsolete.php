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
        $data   =   array(  'title'             => 'Home | Item ',
                            'main_heading'      => 'Manage  Item',
                            'form_heading'      => 'Item',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Item List',
                            'breadcrumbs1'      => 'Item',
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
        $select_fields          = 'order_no, court_name, status_name, distribution_t.id, item_name,item_t.id, serial_no, make_name, distribution_t.make_id, model_name, distribution_t.model_id, is_obsolete,DATEDIFF(to_date,"'.$date_today.'") as days, to_date';
        $data['records']        = $this->CoreModel->selectRecord($select_fields, 'distribution_t',$condition, $join);
        $data['main_content']   = 'lowercourt/form_obsolete';
        $this->load->view('templates/kelsa_template', $data);
    }

    function update($id, $obsolete) {
        $is_obsolete = ($obsolete=='Y')?'N':'Y';
        $update_data= array(
            "is_obsolete"        => "$is_obsolete"
            );
        $result = $this->CoreModel->updateWhere('distribution_t', $update_data, 'id', $id);
        echo json_encode($is_obsolete);
    }

}