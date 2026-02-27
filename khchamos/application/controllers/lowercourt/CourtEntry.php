
<?php

/*
 * CourtEntry
 *
 * @category Lower Court Entry
 * @since 29-11-2018
 * @main_table : distribution_t
 * @function   : Item Distribution Entry made by courts based on respective orders
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class CourtEntry extends CI_Controller {

    function index() {
        $data   =   array(  'title'             => 'Home | Hardware Distribution',
                            'main_heading'      => 'Manage Hardware',
                            'form_heading'      => 'Hardware (In Warranty)',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Hardware List',
                            'breadcrumbs1'      => 'Hardware',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $district_id            = $this->session->userdata('district_id');
        $complex_id             = $this->session->userdata('complex_id');
        $court_id               = $this->session->userdata('court_id');
        $data['district_names'] = $this->CoreModel->selectRecord('id,district_name', 'district_t',array('id' => $district_id), array());
        $data['complex_names']  = $this->CoreModel->selectRecord('id,complex_name', 'complex_t',array('id' => $complex_id), array());
        $data['court_names']    = $this->CoreModel->selectForReport('id,court_name','', 'court_t',array('id' => $court_id), array(),'court_name','ASC');
        $data['device_id']      = $this->CoreModel->selectRecord('max(id)', 'distribution_t',array());
        if($this->session->userdata('user_type_id') == 3) {
            $data['court_names']    = $this->CoreModel->selectForReport('id,court_name', '','court_t',array('district_id' => $district_id), array(),'court_name','ASC');
            $data['main_content']   = 'lowercourt/district_hardware_entry';
        } else {
            $data['main_content']   = 'lowercourt/hardware_entry';
        }
        $data['make_names']                 = $this->CoreModel->selectForReport('*','','make_t',array('is_active' =>'Y'),array(),'make_name','ASC');
        $data['service_provider_names']     = $this->CoreModel->selectForReport('*','','service_provider_t',array('is_active' =>'Y'),array(),'service_provider_name','ASC');
        $this->load->view('templates/standard', $data);
    }

    function crudData($action) {
        $dbdata  = array();
        $table   = 'distribution_t';
        parse_str($this->input->post('db_data'), $db_data); 
        $count   = count($db_data['serial_no']);
        if($action == 'Insertion') {
            for($i=0;$i<$count;$i++) {
                $installation_date        = $db_data['installation_date'][$i];
                $from_date                = $db_data['from_date'][$i];
                $to_date                  = $db_data['to_date'][$i];
                $data= array(
                    'order_id'            => $db_data['order_id'][$i],
                    'current_order_id'    => $db_data['order_id'][$i],
                    'service_provider_id' => $db_data['service_provider_id'][$i],
                    'item_id'             => $db_data['item_id'][$i],
                    'make_id'             => $db_data['make_id'][$i],
                    'model_id'            => $db_data['model_id'][$i],
                    'serial_no'           => $db_data['serial_no'][$i],
                    'court_id'            => $db_data['court_id'][$i],
                    'currently_at'        => $db_data['court_id'][$i],
                    'location'			  => $db_data['location'][$i],
                    'down_time'           => ($db_data['down_time'][$i]*$db_data['down_time_type'][$i]),
                    'installation_date'   => "$installation_date",
                    'from_date'           => "$from_date",
                    'to_date'             => "$to_date",
                    'obsolete_status'     => "N",
                    //'updated_by'          => 0,
                    //'updated_at'          => '0000-00-00',
                    'maintenance_type_id' => 1
                    );
                $result     = $this->CoreModel->insertData($table, $data);
                
//                $condition  = array('order_id'            => $db_data['order_id'][$i],
//                                    'item_id'             => $db_data['item_id'][$i],
//                                    'service_provider_id' => $db_data['service_provider_id'][$i],
//                                    'make_id'             => $db_data['make_id'][$i],
//                                    'model_id'            => $db_data['model_id'][$i]
//                                    );
//                $result2    = $this->CoreModel->updateNoDistribution('order_details_t', $condition);
                $sql        = "UPDATE order_details_t 
                                SET no_distribution=subquery.item_count
                                FROM (
                                    SELECT count(*) as item_count 
                                    FROM distribution_t 
                                    WHERE item_id=".$db_data['item_id'][$i]." and make_id=".$db_data['make_id'][$i]." and model_id =".$db_data['model_id'][$i]." and order_id=".$db_data['order_id'][$i]." and service_provider_id =".$db_data['service_provider_id'][$i]." and is_active='Y'
                                    ) AS subquery
                                WHERE item_id=".$db_data['item_id'][$i]." and make_id=".$db_data['make_id'][$i]." and model_id =".$db_data['model_id'][$i]." and order_id=".$db_data['order_id'][$i]." and service_provider_id =".$db_data['service_provider_id'][$i]." and is_active='Y'";
                $result2    = $this->CoreModel->custom_fn_update($sql);
                
            }
            echo json_encode($result);

        } else if($action == 'Updation') {
            for($i=0;$i<$count;$i++) {
                $installation_date        = $db_data['installation_date'][$i];
                $from_date                = $db_data['from_date'][$i];
                $to_date                  = $db_data['to_date'][$i];
                $data= array(
                    'order_id'            => $db_data['order_id'][$i],
                    'service_provider_id' => $db_data['service_provider_id'][$i],
                    'item_id'             => $db_data['item_id'][$i],
                    'make_id'             => $db_data['make_id'][$i],
                    'model_id'            => $db_data['model_id'][$i],
                    'serial_no'           => $db_data['serial_no'][$i],
                    'installation_date'   => "$installation_date",
                    'from_date'           => "$from_date",
                    'to_date'             => "$to_date",
                    );
                $result =$this->CoreModel->updateWhere($table, $data, 'id', $db_data['distribution_t_id'][$i]);
                $sql        = "UPDATE order_details_t 
                                SET no_distribution=subquery.item_count
                                FROM (
                                    SELECT count(*) as item_count 
                                    FROM distribution_t 
                                    WHERE item_id=".$db_data['item_id'][$i]." and make_id=".$db_data['make_id'][$i]." and model_id =".$db_data['model_id'][$i]." and order_id=".$db_data['order_id'][$i]." and service_provider_id =".$db_data['service_provider_id'][$i]." and is_active='Y'
                                    ) AS subquery
                                WHERE item_id=".$db_data['item_id'][$i]." and make_id=".$db_data['make_id'][$i]." and model_id =".$db_data['model_id'][$i]." and order_id=".$db_data['order_id'][$i]." and service_provider_id =".$db_data['service_provider_id'][$i]." and is_active='Y'";
                $result2    = $this->CoreModel->custom_fn_update($sql);
            }
            echo json_encode($result);
        } else if($action == 'Deletion') {
            $dlete_id       = array_keys($db_data);
            $result         = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $dlete_id[0]);
            $result_details = $this->CoreModel->updateWhere('order_details_t', array('is_active' => 'N'), 'order_id', $dlete_id[0]);
            $this->session->set_flashdata('message', 'Data Deleted Successfully...!!');
            echo json_encode($result_details);
        }
    }

    function amcEntry() {
        $data   =   array(  'title'             => 'Home | AMC Entry',
                            'main_heading'      => 'Manage AMC',
                            'form_heading'      => 'Update AMC For Hardware',
                            'form_sub_heading'  => 'AMC Entry',
                            'table_heading'     => 'Hardware List',
                            'breadcrumbs1'      => 'AMC',
                            'breadcrumbs2'      => 'New Entry'
                    );
        $district_id            = $this->session->userdata('district_id');
        $complex_id             = $this->session->userdata('complex_id');
        $court_id               = $this->session->userdata('court_id');
        $data['district_names'] = $this->CoreModel->selectForReport('id,district_name','', 'district_t',array('id' => $district_id), array());
        $data['complex_names']  = $this->CoreModel->selectRecord('id,complex_name', 'complex_t',array('id' => $complex_id), array());
        $data['court_names']    = $this->CoreModel->selectRecord('id,court_name', 'court_t',array('id' => $court_id), array());

        if($this->session->userdata('user_type_id') == 3) {
            $data['court_names']    = $this->CoreModel->selectRecord('id,court_name', 'court_t',array('district_id' => $district_id), array());
            $data['main_content']   = 'lowercourt/district_amc_entry';
        } else {
            $data['main_content']   = 'lowercourt/hardware_amc_entry';
        }
         $data['makes']             = $this->CoreModel->selectForReport('*','','make_t',array('is_active' =>'Y'),array(),'make_name','ASC');
            $data['providers']      = $this->CoreModel->selectForReport('*','','service_provider_t',array('is_active' =>'Y'),array(),'service_provider_name','ASC');
        $this->load->view('templates/standard', $data);
    }

    function crudDataAmc($action) {
        $dbdata  = array();
        $table   = 'distribution_t';
        parse_str($this->input->post('db_data'), $db_data);
        $count   = count($db_data['serial_no']);

        for($i=0;$i<$count;$i++) {
            $from_date      = $db_data['from_date'][$i];
            $to_date        = $db_data['to_date'][$i];
            $data= array(
                'current_order_id'    => $db_data['order_id'][$i],
                'service_provider_id' => $db_data['service_provider_id'][$i],
                'item_id'             => $db_data['item_id'][$i],
                'from_date'           => $from_date,
                'to_date'             => $to_date,
                'maintenance_type_id' => 2
                );
            $result = $this->CoreModel->updateWhere($table, $data, 'serial_no', $db_data['serial_no'][$i]);
        }
        echo json_encode($result);
    }

    function crudDataDistrict($action) {
        $dbdata  = array();
        $table   = 'distribution_t';
        parse_str($this->input->post('db_data'), $db_data);
        $count   = count($db_data['serial_no']);
        if($action == 'Insertion') {
            for($i=0;$i<$count;$i++) {
                $installation_date        = $db_data['installation_date'][0];
                $from_date                = $db_data['from_date'][0];
                $to_date                  = $db_data['to_date'][0];
                $data= array(
                    'order_id'            => $db_data['order_id'][0],
                    'current_order_id'    => $db_data['order_id'][0],
                    'service_provider_id' => $db_data['service_provider_id'][0],
                    'item_id'             => $db_data['item_id'][0],
                    'make_id'             => $db_data['make_id'][0],
                    'model_id'            => $db_data['model_id'][0],
                    'serial_no'           => $db_data['serial_no'][$i],
                    'court_id'            => $db_data['court_id'][$i],
                    'currently_at'        => $db_data['court_id'][$i],
                    'location'			  => $db_data['location'][$i],
                    'down_time'           => ($db_data['down_time'][$i]*$db_data['down_time_type'][$i]),
                    'installation_date'   => "$installation_date",
                    'from_date'           => "$from_date",
                    'to_date'             => "$to_date",
                    'obsolete_status'     => "N",
                    //'updated_by'          => 0,
                    //'updated_at'          => '0000-00-00',
                    'maintenance_type_id' => 1
                    );
                $result = $this->CoreModel->insertData($table, $data);
            }
            echo json_encode($result);
        }
    }
}


