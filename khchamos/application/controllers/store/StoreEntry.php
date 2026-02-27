
<?php

/*
 * CourtEntry
 *
 * @category Lower Court Entry
 * @since 29-11-2018
 * @main_table : store_distribution_t
 * @function   : Item Distribution Entry made by courts based on respective orders
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class StoreEntry extends CI_Controller {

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
        $data['court_names']    = $this->CoreModel->selectRecord('id,court_name', 'court_t',array('id' => $court_id), array());
        $data['judge_names']    = $this->CoreModel->selectRecord('id,staff_name', 'staff_t',array('designation_id' => 1), array());

        if($this->session->userdata('user_type_id') == 3) {
            $data['court_names']    = $this->CoreModel->selectRecord('id,court_name', 'court_t',array('district_id' => $district_id), array());
            $data['main_content']   = 'store/store_hardware_entry';
        } else {
            $data['main_content']   = 'store/store_hardware_entry';
        }
        $data['make_names']                 = $this->CoreModel->selectData('make_t', '*');
        $data['service_provider_names']     = $this->CoreModel->selectData('service_provider_t', '*');
        
        $join                       = array(
                                       array('table' => 'item_t', 'condition' => 'store_distribution_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'court_t', 'condition' => 'store_distribution_t.currently_at = court_t.id', 'type' => 'left'),
                                       array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
                                       array('table' => 'complex_t', 'condition' => 'court_t.complex_id = complex_t.id', 'type' => 'left'),
                                       array('table' => 'service_provider_t', 'condition' => 'store_distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'store_distribution_t.make_id = make_t.id', 'type' => 'left'),
                                       array('table' => 'model_t', 'condition' => 'store_distribution_t.model_id = model_t.id', 'type' => 'left'),                  
                                       array('table' => 'order_t', 'condition' => 'store_distribution_t.order_id = order_t.id', 'type' => 'left'),
                                       array('table' => 'staff_t', 'condition' => 'store_distribution_t.officer_id = staff_t.id', 'type' => 'left')
                                       );
        $groupby                    = '';
        $condition                  = array('store_distribution_t.is_active' =>'Y');
        $select                     = 'order_no, 
                                        store_distribution_t.id,
                                        item_name,
                                        installation_date,
                                        serial_no,
                                        model_name,
                                        make_name,
                                        district_name,
                                        complex_name,
                                        court_name,
                                        service_provider_name,
                                        staff_name';
        $data['records']        = $this->CoreModel->selectForReport($select,'','store_distribution_t',$condition,$join,$sortfield='installation_date',$sorttype='desc');
        
        $this->load->view('templates/standard', $data);
    }

    function crudData($action) {
        $dbdata  = array();
        $table   = 'store_distribution_t';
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
                    'court_id'            => 105,
                    'currently_at'        => 105,
                    'location'            => $db_data['location'][$i],
                    'down_time'           => ($db_data['down_time'][$i]*$db_data['down_time_type'][$i]),
                    'installation_date'   => "$installation_date",
                    'from_date'           => "$from_date",
                    'to_date'             => "$to_date",
                    'obsolete_status'     => "N",
                    'officer_id'          => $db_data['officer_id'],
                    //'updated_by'          => 0,
                    //'updated_at'          => '0000-00-00',
                    'maintenance_type_id' => 1
                    );
                $result     = $this->CoreModel->insertData($table, $data);
                
                $condition  = array('order_id'            => $db_data['order_id'][$i],
                                    'item_id'             => $db_data['item_id'][$i],
                                    'service_provider_id' => $db_data['service_provider_id'][$i],
                                    'make_id'             => $db_data['make_id'][$i],
                                    'model_id'            => $db_data['model_id'][$i]
                                    );
                $result2    = $this->CoreModel->updateNoDistribution('store_order_details_t', $condition);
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
                $result =$this->CoreModel->updateWhere($table, $data, 'id', $db_data['store_distribution_t_id'][$i]);
            }
            echo json_encode($result);
        } else if($action == 'Deletion') {
            $dlete_id       = array_keys($db_data);
            $result         = $this->CoreModel->updateWhere($table, array('is_active' => 'N'), 'id', $dlete_id[0]);
            $result_details = $this->CoreModel->updateWhere('store_order_details_t', array('is_active' => 'N'), 'order_id', $dlete_id[0]);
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
        $data['district_names'] = $this->CoreModel->selectRecord('id,district_name', 'district_t',array('id' => $district_id), array());
        $data['complex_names']  = $this->CoreModel->selectRecord('id,complex_name', 'complex_t',array('id' => $complex_id), array());
        $data['court_names']    = $this->CoreModel->selectRecord('id,court_name', 'court_t',array('id' => $court_id), array());

        if($this->session->userdata('user_type_id') == 3) {
            $data['court_names']    = $this->CoreModel->selectRecord('id,court_name', 'court_t',array('district_id' => $district_id), array());
            $data['main_content']   = 'store/district_amc_entry';
        } else {
            $data['main_content']   = 'store/hardware_amc_entry';
        }
        $data['make_names']                 = $this->CoreModel->selectData('make_t', '*');
        $data['service_provider_names']     = $this->CoreModel->selectData('service_provider_t', '*');
        $this->load->view('templates/standard', $data);
    }

    function crudDataAmc($action) {
        $dbdata  = array();
        $table   = 'store_distribution_t';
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
        $table   = 'store_distribution_t';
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


