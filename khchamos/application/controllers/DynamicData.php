<?php


/*
 ** DynamicData
 *
 * @category Common Functions
 * @since 18-12-2018
 * @function   : Common functions dynamically changed 
 */




if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class DynamicData extends CI_Controller {
    /*
     ** getComplex()
     *
     * @since 28-12-2018
     * @main_table : complex_t 
     * @function   : List of court complexes in Kerala
     * @return     : Court Complex Names
     */
   
    function getComplex() {
        $district_id   = $this->input->post('district_id');
        $condition     = array('district_id' => $district_id, 'is_active' => 'Y');
        $complex_names = $this->CoreModel->selectForReport('complex_name,id', '','complex_t', $condition, array(),'complex_name','ASC');
        echo json_encode($complex_names);
    }
    
    /*
     ** getComplex()
     *
     * @since 28-12-2018
     * @main_table : complex_t 
     * @function   : List of court complexes in Kerala
     * @return     : Court Complex Names
     */
    
    function getKelsa() {
        $district_id   = ($this->input->post('district_id'))?$this->input->post('district_id'):$this->session->userdata('district_id');
        if($district_id){
            $condition     = array('district_id' => $district_id, 'is_active' => 'Y');
        } else {
            $condition     = array('is_active' => 'Y');
        }
        $kelsa_names = $this->CoreModel->selectRecord('kelsa_name,id', 'kelsa_t', $condition, array());
        echo json_encode($kelsa_names);
    }
    /*
     ** getDistrict()
     *
     * @since 28-12-2018
     * @main_table : district_t 
     * @function   : List of court Districts in Kerala
     * @return     : District Names
     */
    
    function getDistrict() {
        $district_names = $this->CoreModel->selectRecord('district_name,id', 'district_t', array('is_active' => 'Y'), array());
        echo json_encode($district_names);
    }
    /*
     ** getModel()
     *
     * @since 28-12-2018
     * @main_table : model_t 
     * @function   : List ofItem Models in Kerala
     * @return     : Item Model Names
     */
    
    function getModel() {
        $make_id   = $this->input->post('make_id');
        $condition    = array('make_id' => $make_id, 'is_active' => 'Y');
        $model_names  = $this->CoreModel->selectRecord('model_name,id', 'model_t', $condition, array());
        echo json_encode($model_names);
    }
    
    /*
     ** getCourt()
     *
     * @since 28-12-2018
     * @main_table : court_t 
     * @function   : List of Courts in Kerala
     * @return     : Court Names
     */
    
    function getCourt() {
        $complex_id   = $this->input->post('complex_id');
        $condition    = array('complex_id' => $complex_id, 'is_active' => 'Y');
        $court_names  = $this->CoreModel->selectForReport('court_name,id','', 'court_t', $condition, array(),'court_name','ASC');
        echo json_encode($court_names);
    }
//    function getCourtSession() {
//        $complex_id   = $this->input->post('complex_id');
//        $condition    = array('complex_id' => $complex_id);
//        $court_names  = $this->CoreModel->selectRecord('court_name,id', 'court_t', $condition, array());
//        echo json_encode($court_names);
//    }
//    function getDistrictSession() {
//        $district_id   = $this->input->post('district_id');
//        $condition     = array('district_id' => $district_id);
//        $district_names = $this->CoreModel->selectRecord('district_name,id', 'district_t', $condition, array());
//        echo json_encode($district_names);
//    }
//    function getComplexSession() {
//        $district_id   = $this->input->post('district_id');
//        $condition     = array('district_id' => $district_id);
//        $complex_names = $this->CoreModel->selectRecord('complex_name,id', 'complex_t', $condition, array());
//        echo json_encode($complex_names);
//    }
    
    /*
     ** getItemsWithOrder()
     *
     * @since 28-12-2018
     * @main_table : order_details_t 
     * @function   : For Listing Items on a particular order
     * @return     : Items details in an order
     */
    
    function getItemsWithOrder() {
        $order_id = $this->input->post('order_id');
        
            $join                   = array(       
                                        array('table' => 'service_provider_t', 'condition' => 'order_details_t.service_provider_id = service_provider_t.id', 'type' => 'left'), 
                                        array('table' => 'item_t', 'condition' => 'order_details_t.item_id = item_t.id', 'type' => 'left'),
                                        array('table' => 'make_t', 'condition' => 'order_details_t.make_id = make_t.id', 'type' => 'left')
                                       );         
            $select_fields          = 'make_id, model_id, make_name, no_distribution, item_name,item_t.id,service_provider_name,order_details_t.service_provider_id';
            $order_details  = $this->CoreModel->selectRecord($select_fields, 'order_details_t',array('order_id' => $order_id, 'order_details_t.is_active' => 'Y'), $join);
            echo json_encode($order_details);
    }
	
	function getItemsWithOrderStore() {
        $order_id = $this->input->post('order_id');
        
            $join                   = array(       
                                        array('table' => 'service_provider_t', 'condition' => 'store_order_details_t.service_provider_id = service_provider_t.id', 'type' => 'left'), 
                                        array('table' => 'item_t', 'condition' => 'store_order_details_t.item_id = item_t.id', 'type' => 'left'),
                                        array('table' => 'make_t', 'condition' => 'store_order_details_t.make_id = make_t.id', 'type' => 'left')
                                       );         
            $select_fields          = 'make_id, model_id, make_name, no_distribution, item_name,item_t.id,service_provider_name,store_order_details_t.service_provider_id';
            $order_details  = $this->CoreModel->selectRecord($select_fields, 'store_order_details_t',array('order_id' => $order_id, 'store_order_details_t.is_active' => 'Y'), $join);
            echo json_encode($order_details);
    }
    
    
    /*
     ** getOrderDetails()
     *
     * @since 28-12-2018
     * @main_table : order_details_t 
     * @function   : For Listing Items on a particular order
     * @return     : Items details in an order
     */
    
    function getOrderDetails() {
        $order_id   = $this->input->post('order_id');
        $condition     = array('order_id' => $order_id, 'is_active' => 'Y');
        $order_details = $this->CoreModel->selectRecord('*', 'order_details_t', $condition, array()); 
        echo json_encode($order_details);
    }
	
	function getOrderDetailsForStore() {
        $order_id   = $this->input->post('order_id');
        $condition     = array('order_id' => $order_id, 'is_active' => 'Y');
        $order_details = $this->CoreModel->selectRecord('*', 'store_order_details_t', $condition, array()); 
        echo json_encode($order_details);
    }
    
    function getOrderDetails2() { //For hardware Entry
        $join                   = array(
                                    array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),                                   
                                    array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left')
                                   );         
        $order_id = $this->input->post('order_id');
        $select_fields          = 'service_provider_name,item_name,distribution_t.id,serial_no,distribution_t.service_provider_id,distribution_t.item_id';
        $order_details  = $this->CoreModel->selectRecord($select_fields, 'distribution_t',array('order_id' => $order_id, 'distribution_t.is_active' => 'Y'), $join);
        if($order_details) {
            echo json_encode($order_details);
        } else {
        
            $join                   = array(
                                        array('table' => 'service_provider_t', 'condition' => 'order_details_t.service_provider_id = service_provider_t.id', 'type' => 'left'),                                   
                                        array('table' => 'item_t', 'condition' => 'order_details_t.item_id = item_t.id', 'type' => 'left')
                                       );         
            $order_id = $this->input->post('order_id');
            $select_fields          = 'service_provider_name,item_name,order_details_t.id,quantity,order_details_t.service_provider_id,order_details_t.item_id';
            $order_details  = $this->CoreModel->selectRecord($select_fields, 'order_details_t',array('order_id' => $order_id, 'order_details_t.is_active' => 'Y'), $join);
            echo json_encode($order_details);
        }
    }
    
    function getOrderDetails3() { //For AMC Entry
        $join                   = array(
                                    array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),                                   
                                    array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left')
                                   );         
        $order_id               = $this->input->post('order_id');
        $select_fields          = 'service_provider_name,item_name,distribution_t.id,serial_no,distribution_t.service_provider_id,distribution_t.item_id,distribution_t.from_date,distribution_t.to_date';
        $order_details          = $this->CoreModel->selectRecord($select_fields, 'distribution_t',array('current_order_id' => $order_id, 'distribution_t.is_active' => 'Y'), $join);
        if($order_details) {
            echo json_encode($order_details);
        } else {
        
            $join                   = array(
                                        array('table' => 'service_provider_t', 'condition' => 'order_details_t.service_provider_id = service_provider_t.id', 'type' => 'left'),                                   
                                        array('table' => 'item_t', 'condition' => 'order_details_t.item_id = item_t.id', 'type' => 'left')
                                       );         
            $order_id = $this->input->post('order_id');
            $select_fields          = 'service_provider_name,item_name,order_details_t.id,quantity,order_details_t.service_provider_id,order_details_t.item_id';
            $order_details  = $this->CoreModel->selectRecord($select_fields, 'order_details_t',array('order_id' => $order_id, 'order_details_t.is_active' => 'Y'), $join);
            echo json_encode($order_details);
        }
    }
    
    function getOrderDetailsForUpdation($serial_no) { //For update hardware Entry
        $join                   = array(
                                    array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                    
                                    array('table' => 'order_t', 'condition' => 'distribution_t.order_id = order_t.id', 'type' => 'left'),
                                    array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left'),
                                    array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
                                    array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),                   
                                    array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left')
                                   );         
        $select_fields          = 'status_id, 
                                    service_provider_name, 
                                    distribution_t.court_id, 
                                    item_name,
                                    distribution_t.id, 
                                    serial_no, 
                                    distribution_t.service_provider_id, 
                                    item_t.id as item_id, 
                                    installation_date, 
                                    from_date, to_date, 
                                    distribution_t.order_id, 
                                    order_t.order_no as order_no, 
                                    model_name, distribution_t.model_id, 
                                    make_name, distribution_t.make_id, 
                                    distribution_t.id,
                                    location, 
                                    court_name';
        $order_details  = $this->CoreModel->selectRecord($select_fields, 'distribution_t',array('distribution_t.is_active' => 'Y', 'serial_no' => $serial_no), $join);
            echo json_encode($order_details);
    }
    
    
    function getOrderDetailsForUpdationKelsa($serial_no) { //For update hardware Entry
        $join                   = array(
                                    array('table' => 'service_provider_t', 'condition' => 'kelsa_distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                    
                                    array('table' => 'order_t', 'condition' => 'kelsa_distribution_t.order_id = order_t.id', 'type' => 'left'),
                                    array('table' => 'model_t', 'condition' => 'kelsa_distribution_t.model_id = model_t.id', 'type' => 'left'),
                                    array('table' => 'make_t', 'condition' => 'kelsa_distribution_t.make_id = make_t.id', 'type' => 'left'),
                                    array('table' => 'item_t', 'condition' => 'kelsa_distribution_t.item_id = item_t.id', 'type' => 'left'),                   
                                    array('table' => 'kelsa_t', 'condition' => 'kelsa_distribution_t.currently_at = kelsa_t.id', 'type' => 'left')
                                   );         
        $select_fields          = 'status_id, service_provider_name, kelsa_distribution_t.kelsa_id, item_name, kelsa_distribution_t.id, serial_no, kelsa_distribution_t.service_provider_id, kelsa_distribution_t.item_id, installation_date, from_date, to_date, kelsa_distribution_t.order_id, order_t.order_no as order_no, model_name, kelsa_distribution_t.model_id, make_name, kelsa_distribution_t.make_id, kelsa_distribution_t.id,location, kelsa_name';
        $order_details  = $this->CoreModel->selectRecord($select_fields, 'kelsa_distribution_t',array('kelsa_distribution_t.is_active' => 'Y', 'serial_no' => $serial_no), $join);
            echo json_encode($order_details);
    }
    
    
    
    function getOrderDetailsForUpdation2($serial_no) { //For update hardware Entry
        $join                   = array(
                                    array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),                                   
                                    array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left')
                                   );         
        $order_id = $this->input->post('order_id');
        $select_fields          = 'status_id, service_provider_name, item_name, distribution_t.id, serial_no, distribution_t.service_provider_id, distribution_t.item_id, installation_date, from_date, to_date';
        $order_details  = $this->CoreModel->selectRecord($select_fields, 'distribution_t',array('order_id' => $order_id, 'distribution_t.is_active' => 'Y', 'serial_no' => $serial_no), $join);
            echo json_encode($order_details);
    }
    
    public function getAllOrderNosCourtwise() {
        $items = $this->CoreModel->getAllOrders();
        $data = array();
        foreach ($items as $item) {
            $data[$item->order_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getAllOrderNosEcourt() {
        $items = $this->CoreModel->getAllOrders();
        $data = array();
        foreach ($items as $item) {
            $data[$item->order_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getWarrentyOrderNosCourtwise() {
        $items = $this->CoreModel->selectRecord('order_no, id', 'order_t', array('is_active' => 'Y', 'issued_from' => $this->session->userdata('court_id'), 'maintenance_type_id' => 1), array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->order_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getWarrentyOrderNosEcourt() {
        $items = $this->CoreModel->selectRecord('order_no, id', 'order_t', array('is_active' => 'Y', 'issued_from' => 0, 'maintenance_type_id' => 1), array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->order_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getFromDistribution() {
        $items = $this->CoreModel->selectRecord('order_no, id', 'order_t', array('is_active' => 'Y'), array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->order_no] = $item->id;
        } 
        $this->autocomplete_search($data);
    }
    
    public function getAmcOrderNosCourtwise() {
        $items = $this->CoreModel->selectRecord('order_no, id', 'order_t', array('is_active' => 'Y', 'issued_from' => $this->session->userdata('court_id'), 'maintenance_type_id' => 2), array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->order_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getAmcOrderNosEcourt() {
        $items = $this->CoreModel->selectRecord('order_no, id', 'order_t', array('is_active' => 'Y', 'issued_from' => 0, 'maintenance_type_id' => 2), array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->order_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getItemSerialNo() {
        $items = $this->CoreModel->selectRecord('serial_no, id', 'distribution_t', array('is_active' => 'Y'), array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->serial_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    public function getItemSerialNoWithItemInfo() {
        $condition = array('is_active' => 'Y',
                            'court_id' => $this->session->userdata('session_court_id'),
                            'item_id'  => $this->session->userdata('session_item_id'));
        $items = $this->CoreModel->selectRecord('serial_no, id', 'distribution_t', $condition, array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->serial_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    public function getItemSerialNoWithItemInfoKelsa() {
        $condition = array('is_active' => 'Y',
                            'kelsa_id' => $this->session->userdata('session_kelsa_id'),
                            'item_id'  => $this->session->userdata('session_item_id'));
        $items = $this->CoreModel->selectRecord('serial_no, id', 'kelsa_distribution_t', $condition, array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->serial_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getItemSerialNoWithInfo() {
        $condition = array('is_active' => 'Y',
                            'court_id' => $this->session->userdata('session_court_id'));
        $items = $this->CoreModel->selectRecord('serial_no, id', 'distribution_t', $condition, array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->serial_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getItemSerialNoWithInfo2() {
        $condition = array('is_active' => 'Y',
                            'court_id' => $this->session->userdata('session_court_id'),
                            'item_id' => $this->session->userdata('session_item_id'),
                            'make_id' => $this->session->userdata('session_make_id'),
                            'model_id' => $this->session->userdata('session_model_id'));
        $items = $this->CoreModel->selectRecord('serial_no, id', 'distribution_t', $condition, array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->serial_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getKelsaItemSerialNoWithInfo() {
        $condition = array('is_active' => 'Y',
                            'kelsa_id' => $this->session->userdata('session_kelsa_id'),
                            'item_id' => $this->session->userdata('session_item_id'),
                            'make_id' => $this->session->userdata('session_make_id'),
                            'model_id' => $this->session->userdata('session_model_id'));
        $items = $this->CoreModel->selectRecord('serial_no, id', 'kelsa_distribution_t', $condition, array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->serial_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    
    public function getKelsaItemSerialNoWithNameInfo() {
        $condition = array('is_active' => 'Y',
                            'kelsa_id' => $this->session->userdata('session_kelsa_id'),
                            'item_id' => $this->session->userdata('session_item_id'));
        $items = $this->CoreModel->selectRecord('serial_no, id', 'kelsa_distribution_t', $condition, array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->serial_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getItemSerialNoWithInfoKelsa() {
        
        $condition = array('is_active' => 'Y',
                            'item_id' => $this->session->userdata('session_item_id'),
                            'make_id' => $this->session->userdata('session_make_id'),
                            'model_id' => $this->session->userdata('session_model_id'));
        
        if($this->session->userdata('session_kelsa_id')){
            $condition = array_merge($condition, array('kelsa_id' => $this->session->userdata('session_kelsa_id')));
        }else{
            $condition = array_merge($condition, array('district_id' => $this->session->userdata('district_id')));
        }
        $items = $this->CoreModel->selectRecord('serial_no, id', 'kelsa_distribution_t', $condition, array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->serial_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getItemSerialNoWithInfoKelsaEdit() {
        
        $condition = array('is_active' => 'Y');
        
        if($this->session->userdata('session_kelsa_id')){
            $condition = array_merge($condition, array('kelsa_id' => $this->session->userdata('session_kelsa_id')));
        }else{
            $condition = array_merge($condition, array('district_id' => $this->session->userdata('district_id')));
        }
        $items = $this->CoreModel->selectRecord('serial_no, id', 'kelsa_distribution_t', $condition, array());
        $data = array();
        foreach ($items as $item) {
            $data[$item->serial_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getSearchLink() {
        $links = $this->CoreModel->selectRecord('link_name, id, link_url', 'link_t', array('is_active' => 'Y','link_url !=' => '#'), array());
        $data = array();
        foreach ($links as $link) {
            $data[$link->link_name] = $link->link_url;
//            $data[$link->link_url]  = $link->id;
        }
        $this->autocomplete_search($data);
    }
    
    function getItemsCourt($court_id) {
        
            $join                   = array(
                                        array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                        array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
                                        array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left')
                                       );         
            $select_fields          = 'distribution_t.id, item_name,distribution_t.item_id, serial_no, make_name, distribution_t.make_id, model_name, distribution_t.model_id';
            $order_details  = $this->CoreModel->selectRecord($select_fields, 'distribution_t',array('currently_at' => $court_id, 'distribution_t.is_active' => 'Y'), $join);
            echo json_encode($order_details);
    }
    function getCourtWithItems($send_data) {
        
            $join                   = array(
                                        array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                        array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
                                        array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left')
                                       );
            $data                   = explode('-',$send_data);
            $select_fields          = 'distribution_t.id, item_name,distribution_t.item_id, serial_no, make_name, distribution_t.make_id, model_name, distribution_t.model_id';
            $order_details  = $this->CoreModel->selectRecord($select_fields, 'distribution_t',array('currently_at' => $data[0], 'distribution_t.is_active' => 'Y','distribution_t.item_id'=>$data[1]), $join);
            echo json_encode($order_details);
    }
    
    public function getCourtAutocomplete() {
        $items = $this->CoreModel->selectRecord('court_name, id', 'court_t', array('is_active' => 'Y'), array());
        $data = array();
        $data['Ecourt'] = 0;
        foreach ($items as $item) {
            $data[$item->court_name] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    function getItemDetails($court_id) {
            $join                   = array(
                                        array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                        array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
                                        array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left'),
                                        array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left')
                                       );         
            $select_fields          = 'status_id, distribution_t.id, item_name,item_t.id, serial_no, make_name, distribution_t.make_id, model_name, distribution_t.model_id, service_provider_name, distribution_t.service_provider_id';
            $order_details  = $this->CoreModel->selectRecord($select_fields, 'distribution_t',array('currently_at' => $court_id, 'distribution_t.is_active' => 'Y'), $join);
            echo json_encode($order_details);
    }
    function getKelsaItemDetails($serial_no) {
            $join                   = array(
                                        array('table' => 'item_t', 'condition' => 'kelsa_distribution_t.item_id = item_t.id', 'type' => 'left'),
                                        array('table' => 'make_t', 'condition' => 'kelsa_distribution_t.make_id = make_t.id', 'type' => 'left'),
                                        array('table' => 'model_t', 'condition' => 'kelsa_distribution_t.model_id = model_t.id', 'type' => 'left'),
                                        array('table' => 'service_provider_t', 'condition' => 'kelsa_distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left')
                                       );         
            $select_fields          = 'status_id, distribution_t.id, item_name,item_t.id, serial_no, make_name, kelsa_distribution_t.make_id, model_name, kelsa_distribution_t.model_id, service_provider_name, kelsa_distribution_t.service_provider_id';
            $order_details  = $this->CoreModel->selectRecord($select_fields, 'kelsa_distribution_t',array('serial_no' => $serial_no, 'kelsa_distribution_t.is_active' => 'Y'), $join);
            echo json_encode($order_details);
    }
    
    function getMakesWithOrderAndItem() {
        $order_id = $this->input->post('order_id');
        $item_id  = $this->input->post('item_id');
        
            $join                   = array(
                                        array('table' => 'make_t', 'condition' => 'order_details_t.make_id = make_t.id', 'type' => 'left'),
                array('table' => 'model_t', 'condition' => 'order_details_t.model_id = model_t.id', 'type' => 'left'),
                array('table' => 'service_provider_t', 'condition' => 'order_details_t.service_provider_id = service_provider_t.id', 'type' => 'left')
                                       );         
            $select_fields          = 'order_details_t.make_id, model_id, model_name, make_name, service_provider_name,order_details_t.service_provider_id, war_amc_period';
            $order_details  = $this->CoreModel->selectRecord($select_fields, 'order_details_t',array('order_id' => $order_id, 'order_details_t.is_active' => 'Y', 'order_details_t.item_id' => $item_id), $join);
            echo json_encode($order_details);
    }
	
	function getMakesWithOrderAndItemStore() {
        $order_id = $this->input->post('order_id');
        $item_id  = $this->input->post('item_id');
        
            $join                   = array(
                                        array('table' => 'make_t', 'condition' => 'store_order_details_t.make_id = make_t.id', 'type' => 'left'),
                array('table' => 'model_t', 'condition' => 'store_order_details_t.model_id = model_t.id', 'type' => 'left'),
                array('table' => 'service_provider_t', 'condition' => 'store_order_details_t.service_provider_id = service_provider_t.id', 'type' => 'left')
                                       );         
            $select_fields          = 'store_order_details_t.make_id, model_id, model_name, make_name, service_provider_name,store_order_details_t.service_provider_id, war_amc_period';
            $order_details  = $this->CoreModel->selectRecord($select_fields, 'store_order_details_t',array('order_id' => $order_id, 'store_order_details_t.is_active' => 'Y', 'store_order_details_t.item_id' => $item_id), $join);
            echo json_encode($order_details);
    }
    
    public function getWarrentyOrderNos() {
        $items = $this->CoreModel->getWarrentyOrders();
        $data = array();
        foreach ($items as $item) {
            $data[$item->order_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
	
	public function getWarrentyOrderNosForStore() {
        $items = $this->CoreModel->getWarrentyOrdersStore();
        $data = array();
        foreach ($items as $item) {
            $data[$item->order_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    public function getAmcOrderNos() {
        $items = $this->CoreModel->getAmcOrders();
        $data = array();
        foreach ($items as $item) {
            $data[$item->order_no] = $item->id;
        }
        $this->autocomplete_search($data);
    }
    
    function autocomplete_search($data) {
        $results = array();
        if (isset($_GET['q'])) {
            $q = strtolower($_GET['q']);
            if ($q) {
                foreach ($data as $key => $value) {
                    if (strpos(strtolower($key), $q) !== false) {
                        $results[] = array($key, $value);
                    }
                }
            }
        }
        $output = 'autocomplete';
        if (isset($_GET['output'])) {
            $output = strtolower($_GET['output']);
        }
        if ($output === 'json') {
            echo json_encode($results);
        }
    }
    /*
     ** getMatrixDetails()
     *
     * @since 29-04-2019
     * @main_table : escalation_matrix_t 
     * @function   : For Listing Escalation Matrix
     * @return     : Matrix
     */
    
    function getMatrixDetails() {
        $service_provider_id    = $this->input->post('service_provider_id');
        $condition              = array('service_provider_id' => $service_provider_id, 'is_active' => 'Y');
        $order_details          = $this->CoreModel->selectRecord('*', 'escalation_matrix_t', $condition, array()); 
        echo json_encode($order_details);
    }
    
    public function getServiceProviderId($id) {
        $condition = array('id' => $id);
        $items = $this->CoreModel->selectRecord('service_provider_id', 'distribution_t', $condition, array());
        echo json_encode($items[0]->service_provider_id);
    }
    
    
    public function getKelsaServiceProviderId($id) {
        $condition = array('id' => $id);
        $items = $this->CoreModel->selectRecord('service_provider_id', 'kelsa_distribution_t', $condition, array());
        echo json_encode($items[0]->service_provider_id);
    }
    
    
     /*
     ** sendSMS()
     *
     * @since 07-06-2019
     * @function   : For sending SMS
     * @return     : Output
     */
    function sendSMS( $msg, $data ) {
        echo "ok".$msg.$data;exit;
        $sender = urlencode("COURTS");
        $uname = urlencode("hccis.sms");
        $pass = urlencode("nbxt9g2v");
        $numbers = implode( ',', $data );
        $msg = substr( $msg, 0, 480 );
        $URL ='https://smsgw.sms.gov.in/failsafe/HttpLink';
        // Create and initialize a new cURL resource
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_VERBOSE, true);  
        curl_setopt($ch, CURLOPT_URL,$URL);
        curl_setopt($ch,CURLOPT_POSTFIELDS,"username=$uname&pin=$pass&message=$msg&mnumber=$numbers&signature=$sender");
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 300);
        curl_setopt($ch, CURLOPT_TIMEOUT, 300);
        curl_setopt($ch, CURLOPT_HEADER, 1);
        $curl_output = curl_exec($ch);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_close( $ch );
        return $curl_output;
    }
    function getOrdersByScheme(){
        $condition  = array('scheme_id' => $this->input->post('scheme_id'),'is_active' => 'Y');
        $items      = $this->CoreModel->selectRecord('id,order_no', 'order_t', $condition, array());
        echo json_encode($items);
    }
}