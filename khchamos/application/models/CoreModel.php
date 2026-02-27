<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class CoreModel extends CI_Model {

    function checkLogin($username = NULL, $password = NULL) {
        $array = array('username' => $username, 'password' => $password, 'user_t.is_active' => 'Y');
        $join  = array(
                                    array('table' => 'user_type_t', 'condition' => 'user_t.user_type_id = user_type_t.id', 'type' => 'left'),
                                    array('table' => 'district_t', 'condition' => 'user_t.district_id = district_t.id', 'type' => 'left'),
                                   );
        foreach ($join as $key => $value) {
              $this->db->join($value['table'], $value['condition'],$value['type']);   
            }
        $query = $this->db->select('user_t.id,user_t.name,user_t.district_id,user_t.court_id,user_t.complex_id,user_type_t.user_type_name,user_t.user_type_id,district_t.id as kelsa_dist_id')->where($array)->get('user_t');
        if ($query->num_rows() == 1) {
            return $query->result();
        } else {
            return false;
        }
    }
    
    function insertData($table, $data) {
        $log_data = $data;
        $current_time = date("Y-m-d H:i:s");
        $data = array_merge($data, array('is_active' => 'Y', 
                                        'created_by'=> $this->session->userdata('user_id'),
                                        'created_at'=> "$current_time"
                                        ));
        $query = $this->db->insert($table, $data);
        $query_dis     = $this->db->last_query();
        $insert_id = $this->db->insert_id();
        $ip_address    = $this->getRealIpAddr();
        $data_user_log = array('user_id'        =>  $this->session->userdata('user_id'), 
                                'description'   =>  "Insertion to ".$table.": ".$query_dis,
                                'activity_time' =>  "$current_time",
                                'ip'            =>  "$ip_address",
                                'activity_id'   =>  $insert_id);
        $this->db->insert('user_log_t', $data_user_log);
        
        return $insert_id;
    }
    
    function updateWhere($table, $update_data, $field, $match) {
        $log_data       = $update_data;
        $current_time   = date("Y-m-d H:i:s");
        $update_data    = array_merge($update_data, array(
                                        'updated_by'=> $this->session->userdata('user_id'),
                                        'updated_at'=> "$current_time"
                                        ));
        $this->db->where($table.'.'.$field, $match);
        $update_id     = $this->db->update("$table", $update_data);
        $affected_rows = $this->db->affected_rows();
        $query_dis     = $this->db->last_query();
        $ip_address    = $this->getRealIpAddr();
        $data_user_log = array( 'user_id'       => $this->session->userdata('user_id'), 
                                'description'   => "Update to ".$table.": ". $query_dis,
                                'activity_time' => "$current_time",
                                'ip'            => $ip_address, 
                                'activity_id'   => $match."(".$field.")");
        $this->db->insert('user_log_t', $data_user_log);        
        return $affected_rows;
    }
    
    function selectData($table, $select_fields) {
        $this->db->where('is_active', 'Y');
        $this->db->select($select_fields);
        return $this->db->get("$table")->result();
    }
    
    function joinSelectData($table, $select_fields) {
        $this->db->where("$table.is_active", "Y");
        $this->db->join('user_type_t','user_t.user_type_id = user_type_t.id');
        $this->db->select($select_fields);
        return $this->db->get("$table")->result();
    }
    
    function deleteWhere($table, $field, $match) {
        $this->db->where($field, $match);
        $this->db->delete("$table");
    }
   
    function selectRecord($select,$table,$condition,$join=array())
    {
        $this->db->select($select,FALSE);
        $this->db->from($table);
        if(count($join)>0)
        {
            foreach ($join as $key => $value) {
              $this->db->join($value['table'], $value['condition'],$value['type']);   
            }

        }
        if(count($condition)>0)
        {
           $this->db->where($condition);
        }           
        $query = $this->db->get();
        return $query->result();

    }
    
    function selectForReport($select,$distinct,$from,$condition,$join=array(),$sortfield=NULL,$sorttype=NULL,$limit=NULL,$start=NULL,$groupby=NULL)
        {
            $this->db->select($select,FALSE);
            $this->db->from($from);
            if(count($join)>0)
            {
                foreach ($join as $key => $value) {
                  $this->db->join($value['table'], $value['condition'],$value['type']);   
                }

            }
            if(count($condition)>0)
            {
               $this->db->where($condition);
            }
            if($groupby!=NULL)
            {
                $this->db->group_by($groupby);
            }
            if($sortfield!=NULL)
            {
               $this->db->order_by($sortfield,$sorttype);
            }
            if($limit!=NULL)
            {
              $this->db->limit($limit, $start);
            }
            if($distinct!=NULL)
            {
              $this->db->distinct($distinct);
            }

            $query = $this->db->get();
            
            return $query->result();
   		
        }  
        
        function amruData() {
            $current_time = date("Y-m-d H:i:s");
             $ip_address    = $this->getRealIpAddr();
            $data_user_log = array('user_id' => $this->session->userdata('user_id'), 
                                'session_start_to' => "$current_time",
                                'description' => "Login",
                                'activity_time' => "$current_time",
                                'ip'     =>"$ip_address"
                              );
            $query = $this->db->insert('user_log_t', $data_user_log);
            $insert_id = $this->db->insert_id();
            return $insert_id;
        }
        
        function naynaData() {
            $current_time = date("Y-m-d H:i:s");
            $update_data  = array('session_end_to'=> "$current_time",
                                'activity_time'=> "$current_time"
                                );
            $this->db->where('id', $this->session->userdata('user_log_id'));
            $this->db->update("user_log_t", $update_data);
        }
        
        function updateNoDistribution($table, $condition) {
            $this->db->where($condition);
            $this->db->set('no_distribution', 'no_distribution+1', FALSE);
            $this->db->update('order_details_t');
        }
        function updateNoDistributionDel($table, $condition) {
            $this->db->where($condition);
            $this->db->set('no_distribution', 'no_distribution-1', FALSE);
            $this->db->update('order_details_t');
        }
        function getRealIpAddr()
        {
            if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
            {
              $ip=$_SERVER['HTTP_CLIENT_IP'];
            }
            elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
            {
              $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
            }
            else
            {
              $ip=$_SERVER['REMOTE_ADDR'];
            }
            return $ip;
        }
        
        function getWarrentyOrders() {
            $court_id    = $this->session->userdata('court_id');
			$district_id = $this->session->userdata('district_id');
			$complex_id  = $this->session->userdata('complex_id');
            $this->db->where('is_active', 'Y');
            //$this->db->where('maintenance_type_id', 1);
			if($this->session->userdata('user_type_id') == 3) {
				$this->db->where("maintenance_type_id = 1 and (issued_from_dist = '0' or (issued_from_dist like '%,$district_id,%' or issued_from_dist like '$district_id,%' or issued_from_dist like '%,$district_id' or issued_from_dist = '$district_id'))");
			} else if($this->session->userdata('user_type_id') == 4) {
				$this->db->where("maintenance_type_id = 1 and (issued_from_dist = '0' or (issued_from_court like '%,$court_id,%' or issued_from_court like '$court_id,%' or issued_from_court like '%,$court_id' or issued_from_court = '$court_id'))");
			}
            $this->db->select('order_no, id');
            return $this->db->get("order_t")->result();
        }
		
		function getWarrentyOrdersStore() {
            $this->db->where(array('is_active'				=> 'Y', 
									'maintenance_type_id'	=> 1));
            $this->db->select('order_no, id');
            return $this->db->get("store_order_t")->result();
        }
        
        function getAmcOrders() {
            $court_id    = $this->session->userdata('court_id');
			$district_id = $this->session->userdata('district_id');
			$complex_id  = $this->session->userdata('complex_id');
            $this->db->where('is_active', 'Y');
			if($this->session->userdata('user_type_id') == 3) {
				$this->db->where("maintenance_type_id = 2 and (issued_from_dist = '0' or (issued_from_dist like '%,$district_id,%' or issued_from_dist like '$district_id,%' or issued_from_dist like '%,$district_id' or issued_from_dist = '$district_id'))");
			} else if($this->session->userdata('user_type_id') == 4) {
				$this->db->where("maintenance_type_id = 2 and (issued_from_dist = '0' or (issued_from_court like '%,$court_id,%' or issued_from_court like '$court_id,%' or issued_from_court like '%,$court_id' or issued_from_court = '$court_id'))");
			}
            $this->db->select('order_no, id');
            return $this->db->get("order_t")->result();
        }
		
		function getAllOrders() {
            $court_id    = $this->session->userdata('court_id');
			$district_id = $this->session->userdata('district_id');
			$complex_id  = $this->session->userdata('complex_id');
			if($this->session->userdata('user_type_id') == 3) {
				$this->db->where('issued_from_dist', "$district_id");
				$this->db->or_like('issued_from_dist', ",$district_id,", 'both');
				$this->db->or_like('issued_from_dist', "$district_id,", 'after');
				$this->db->or_like('issued_from_dist', ",$district_id", 'before');
				$this->db->or_where('issued_from_dist', "0");
			} else if($this->session->userdata('user_type_id') == 4) {
				$this->db->where('issued_from_court', "$court_id");
				$this->db->or_like('issued_from_court', ",$court_id,", 'both');
				$this->db->or_like('issued_from_court', "$court_id,", 'after');
				$this->db->or_like('issued_from_court', ",$court_id", 'before');
			}
			$this->db->where('is_active', 'Y');
            $this->db->select('order_no, id');
            return $this->db->get("order_t")->result();
        }
    
    function custom_fn($sql) {
        $query = $this->db->query($sql);
        $result = $query->result();
        return $result;
    }
	
	function custom_fn_update($sql) {
        $query = $this->db->query($sql);
//        $result = $query->result();
//        return $result;
    }

}

?>
