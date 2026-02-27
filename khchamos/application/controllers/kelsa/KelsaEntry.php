
<?php

/*
 * KelsaEntry
 *
 * @category Kelsa Entry
 * @since 29-11-2018
 * @main_table : kelsa_distribution_t
 * @function   : Item Distribution Entry made by kelsas based on respective orders
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class KelsaEntry extends CI_Controller {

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
        $taluka_id              = $this->session->userdata('taluka_id');
        $kelsa_id               = $this->session->userdata('kelsa_id');
        $data['district_names'] = $this->CoreModel->selectRecord('id,district_name', 'district_t',array('id' => $district_id), array());
        $data['taluka_names']   = $this->CoreModel->selectRecord('id,taluka_name', 'taluka_t',array('id' => $taluka_id), array());
        $data['kelsa_names']    = $this->CoreModel->selectRecord('id,kelsa_name', 'kelsa_t',array(), array());

        if($this->session->userdata('user_type_id') == 5) {
            $data['kelsa_names']    = $this->CoreModel->selectRecord('id,kelsa_name', 'kelsa_t',array('district_id' => $district_id), array());
            $data['main_content']   = 'kelsa/district_hardware_entry';
        } 
//        else {
//            $data['main_content']   = 'kelsa/hardware_entry';
//        }
//        print_r($this->session->userdata());exit;
        $data['make_names']                 = $this->CoreModel->selectData('make_t', '*');
        $data['service_provider_names']     = $this->CoreModel->selectData('service_provider_t', '*');
        $this->load->view('templates/kelsa_template', $data);
    }

    function crudData($action) {
        $dbdata  = array();
        $table   = 'kelsa_distribution_t';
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
                    'kelsa_id'            => $db_data['kelsa_id'][$i],
                    'currently_at'        => $db_data['kelsa_id'][$i],
                    'location'            => $db_data['location'][$i],
                    'down_time'           => ($db_data['down_time'][$i]*$db_data['down_time_type'][$i]),
                    'installation_date'   => "$installation_date",
                    'from_date'           => "$from_date",
                    'to_date'             => "$to_date",
                    'obsolete_status'     => "N",
                    'maintenance_type_id' => 1
                    );
                $result     = $this->CoreModel->insertData($table, $data);
                
                $condition  = array('order_id'            => $db_data['order_id'][$i],
                                    'item_id'             => $db_data['item_id'][$i],
                                    'service_provider_id' => $db_data['service_provider_id'][$i],
                                    'make_id'             => $db_data['make_id'][$i],
                                    'model_id'            => $db_data['model_id'][$i]
                                    );
                $result2    = $this->CoreModel->updateNoDistribution('order_details_t', $condition);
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
                $result =$this->CoreModel->updateWhere($table, $data, 'id', $db_data['kelsa_distribution_t_id'][$i]);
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
        $taluka_id             = $this->session->userdata('taluka_id');
        $kelsa_id               = $this->session->userdata('kelsa_id');
        $data['district_names'] = $this->CoreModel->selectRecord('id,district_name', 'district_t',array('id' => $district_id), array());
        $data['taluka_names']  = $this->CoreModel->selectRecord('id,taluka_name', 'taluka_t',array('id' => $taluka_id), array());
        $data['kelsa_names']    = $this->CoreModel->selectRecord('id,kelsa_name', 'kelsa_t',array('id' => $kelsa_id), array());

        if($this->session->userdata('user_type_id') == 5) {
            $data['kelsa_names']    = $this->CoreModel->selectRecord('id,kelsa_name', 'kelsa_t',array('district_id' => $district_id), array());
            $data['main_content']   = 'kelsa/district_amc_entry';
        } 
//        else {
//            $data['main_content']   = 'kelsa/hardware_amc_entry';
//        }
        $data['make_names']                 = $this->CoreModel->selectData('make_t', '*');
        $data['service_provider_names']     = $this->CoreModel->selectData('service_provider_t', '*');
        $this->load->view('templates/kelsa_template', $data);
    }

    function crudDataAmc($action) {
        $dbdata  = array();
        $table   = 'kelsa_distribution_t';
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
            $this->session->set_flashdata('message', 'Data Updated Successfully...!!');
        }
        echo json_encode($result);
    }

    function crudDataDistrict($action) {
        $dbdata  = array();
        $table   = 'kelsa_distribution_t';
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
                    'kelsa_id'            => $db_data['kelsa_id'][$i],
                    'currently_at'        => $db_data['kelsa_id'][$i],
                    'location'            => $db_data['location'][$i],
                    'down_time'           => ($db_data['down_time'][$i]*$db_data['down_time_type'][$i]),
                    'installation_date'   => "$installation_date",
                    'from_date'           => "$from_date",
                    'to_date'             => "$to_date",
                    'obsolete_status'     => "N",
                    'maintenance_type_id' => 1
                    );
                $result = $this->CoreModel->insertData($table, $data);
                $this->session->set_flashdata('message', 'Data Saved Successfully...!!');
            }
            echo json_encode($result);
        }
    }
}


