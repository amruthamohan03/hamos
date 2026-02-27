<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class SearchData extends CI_Controller {

	function index() {
		$data   =   array(  'title'             => 'Home | Search',
                            'main_heading'      => 'Global Search',
                            'table_heading'     => 'Global Search',
                            'breadcrumbs1'      => 'Item',
                            'breadcrumbs2'      => 'Search'
                    );
            $data['title']			= 'Item Search';
			$data['main_content']	= 'search/search_item';
			$this->load->view('templates/standard', $data);
	}

	function searchDatas() {
            $join               = array(
                                       array('table' => 'item_t', 'condition' => 'distribution_t.item_id = item_t.id', 'type' => 'left'),
                                       array('table' => 'court_t', 'condition' => 'distribution_t.currently_at = court_t.id', 'type' => 'left'),
                                       array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
//                                       array('table' => 'complex_t', 'condition' => 'court_t.complex_id = complex_t.id', 'type' => 'left'),
                                       array('table' => 'service_provider_t', 'condition' => 'distribution_t.service_provider_id = service_provider_t.id', 'type' => 'left'),
                                       array('table' => 'make_t', 'condition' => 'distribution_t.make_id = make_t.id', 'type' => 'left'),
                                       array('table' => 'model_t', 'condition' => 'distribution_t.model_id = model_t.id', 'type' => 'left'),                   
                                       array('table' => 'order_t', 'condition' => 'distribution_t.order_id = order_t.id', 'type' => 'left'),
                                       array('table' => 'status_t', 'condition' => 'distribution_t.status_id = status_t.id', 'type' => 'left')
                                       );
        $groupby                = '';
		if($this->session->userdata('user_type_id') == 1 || $this->session->userdata('user_type_id') == 2) {
		$condition				= array('distribution_t.is_active' => 'Y');
		} else if($this->session->userdata('user_type_id') == 3) {
			$condition				= array('distribution_t.is_active' => 'Y', 'district_t.id' => $this->session->userdata('district_id'));
		} else {
			$condition				= array('distribution_t.is_active' => 'Y', 'court_t.id' => $this->session->userdata('court_id'));
		}
        $select                 = 'status_t.status_name,order_no, distribution_t.id,item_name,installation_date,serial_no,make_name,district_name,court_name,service_provider_name, status_id';
        $search_datas    = $this->CoreModel->selectForReport($select,'','distribution_t',$condition,$join,$sortfield='installation_date',$sorttype='desc',$limit=NULL,$start=NULL,$groupby); //echo $this->db->last_query(); exit;
            foreach ($search_datas as $search_data) {
                   $datas[] = array('order_no'				=> $search_data->order_no,
									'service_provider_name'	=> $search_data->service_provider_name,
                                    'item_name'				=> $search_data->item_name,
									'make_name'				=> $search_data->make_name,
									'device_id'				=> $search_data->id,
									'serial_no'				=> $search_data->serial_no,
									'installation_date'		=> $search_data->installation_date,
									'district_name'			=> $search_data->district_name,
									//'complex_name'			=> $search_data->complex_name,
									'court_name'			=> $search_data->court_name,
									'status_id'				=> $search_data->status_name,
                                    'Id'					=> $search_data->id
                                    );
            }
            echo json_encode($datas);
	}

}