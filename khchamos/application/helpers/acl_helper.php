<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

if (!function_exists('check_user_control')) {

    function get_main_menu($user_type_id) {
        $ci = & get_instance();
        $ci->load->database();
        $ci->db->order_by('menu_order' . ' asc');
        $query = $ci->db->where(array('level' => 0, 'is_active' => 'Y'));
        $query = $ci->db->like('user_type_ids', $user_type_id);
        $query = $ci->db->get('link_t');
        if ($query->num_rows() > 0) {
            $result = $query->result();
            return $result;
        } else {
            return false;
        }
    }

    function get_sub_menu1($menu_id, $user_type_id) {
        $ci = & get_instance();
        $ci->load->database();
        $ci->db->order_by('menu_order' . ' asc');
        $query = $ci->db->where(array('level' => 1, 'is_active' => 'Y', 'menu_id' => $menu_id));
        $query = $ci->db->like('user_type_ids', $user_type_id);
        $query = $ci->db->get('link_t');
        if ($query->num_rows() > 0) {
            $result = $query->result();
            return $result;
        } else {
            return false;
        }
    }
    
    function get_active_mainmenu($menu_id) {
        $url = uri_string();
        $ci = & get_instance();
        $ci->load->database();
        $main_query = $ci->db->get_where('link_t', array('id' => $menu_id, 'link_url' => $url, 'is_active' => 'Y'));
        $sub_query = $ci->db->get_where('link_t', array('menu_id' => $menu_id, 'link_url' => $url, 'is_active' => 'Y'));
        if (($sub_query->num_rows() > 0) || (($main_query->num_rows() > 0))) {
            $active_menu = array('main' => 'nav-active nav-expanded', 'sub' => '');
            return $active_menu;
        } else {
            $active_menu = array('main' => '', 'sub' => '');
            return $active_menu;
        }
    }
    
    function get_active_submenu($menu_id) {
        $url = uri_string();
        $ci = & get_instance();
        $ci->load->database();
        $sub_query = $ci->db->get_where('link_t', array('id' => $menu_id, 'link_url' => $url, 'is_active' => 'Y'));
        if ($sub_query->num_rows() > 0) {
            $active_menu = array('main' => 'nav-active', 'sub' => 'nav-active');
            return $active_menu;
        } else {
            $active_menu = array('main' => '', 'sub' => '');
            return $active_menu;
        }
    }
    
    function getNotifications($court_id, $complex_id, $district_id, $user_type_id, $user_id) {
        $ci = & get_instance();
        $ci->load->database();
        if($user_type_id == 4) {
            $sql = "select s.*,fc.court_name as from_court, fx.complex_name as from_complex, fd.district_name as from_district from "
                    . "("
                        . "SELECT  message_t.id,"
                        . "subject, content, "
                        . "message_from, "
                        . "created_by,"
                        . "message_t.created_at as send_date, "
                        . "split_part(message_to,'-',1)::int as t_district_id,"
                        . "split_part(message_to,'-',2)::int as t_complex_id,  "
                        . "split_part(message_to,'-',3)::int as t_court_id, "
                        . "split_part(message_from,'-',1)::int as f_district_id,"
                        . "split_part(message_from,'-',2)::int as f_complex_id,  "
                        . "split_part(message_from,'-',3)::int as f_court_id "
                        . "FROM message_t  "
                        . "WHERE is_read NOT LIKE '%,$user_id,%' AND message_t.is_active = 'Y'"
                    . ") s "
                    . "LEFT JOIN court_t fc on fc.id = s.f_court_id "
                    . "LEFT JOIN complex_t fx on fx.id = s.f_complex_id "
                    . "LEFT JOIN district_t fd on fd.id = s.f_district_id "
                    . "WHERE (s.t_district_id=$district_id AND (s.t_complex_id=0 OR (s.t_complex_id=$complex_id AND (s.t_court_id=$court_id OR s.t_court_id = 0))) AND s.created_by != $user_id)";
        } else if($user_type_id == 3) {
            $sql = "select s.*,fc.court_name as from_court, fx.complex_name as from_complex, fd.district_name as from_district from "
                    . "("
                        . "SELECT  message_t.id,"
                        . "subject, content, "
                        . "message_from, "
                        . "created_by,"
                        . "message_t.created_at as send_date, "
                        . "split_part(message_to,'-',1)::int as t_district_id,"
                        . "split_part(message_to,'-',2)::int as t_complex_id,  "
                        . "split_part(message_to,'-',3)::int as t_court_id, "
                        . "split_part(message_from,'-',1)::int as f_district_id,"
                        . "split_part(message_from,'-',2)::int as f_complex_id,  "
                        . "split_part(message_from,'-',3)::int as f_court_id "
                        . "FROM message_t  "
                        . "WHERE is_read NOT LIKE '%,$user_id,%' AND message_t.is_active = 'Y'"
                    . ") s "
                    . "LEFT JOIN court_t fc on fc.id = s.f_court_id "
                    . "LEFT JOIN complex_t fx on fx.id = s.f_complex_id "
                    . "LEFT JOIN district_t fd on fd.id = s.f_district_id "
                    . "WHERE (s.t_district_id=$district_id OR s.t_district_id=0) AND s.created_by != $user_id";
        } else if($user_type_id == 1 || $user_type_id == 2) {
            $sql = "select s.*,fc.court_name as from_court, fx.complex_name as from_complex, fd.district_name as from_district from "
                    . "("
                        . "SELECT  message_t.id,"
                        . "subject, content, "
                        . "message_from, "
                        . "created_by,"
                        . "message_t.created_at as send_date, "
                        . "split_part(message_to,'-',1)::int as t_district_id,"
                        . "split_part(message_to,'-',2)::int as t_complex_id,  "
                        . "split_part(message_to,'-',3)::int as t_court_id, "
                        . "split_part(message_from,'-',1)::int as f_district_id,"
                        . "split_part(message_from,'-',2)::int as f_complex_id,  "
                        . "split_part(message_from,'-',3)::int as f_court_id "
                        . "FROM message_t  "
                        . "WHERE is_read NOT LIKE '%,$user_id,%' AND message_t.is_active = 'Y'"
                    . ") s "
                    . "LEFT JOIN court_t fc on fc.id = s.f_court_id "
                    . "LEFT JOIN complex_t fx on fx.id = s.f_complex_id "
                    . "LEFT JOIN district_t fd on fd.id = s.f_district_id "
                    . "WHERE s.t_district_id = 0 AND s.created_by != $user_id" ;
        } else {
            $sql = "select s.*,fc.court_name as from_court, fx.complex_name as from_complex, fd.district_name as from_district from "
                    . "("
                        . "SELECT  message_t.id,"
                        . "subject, content, "
                        . "message_from, "
                        . "created_by,"
                        . "message_t.created_at as send_date, "
                        . "split_part(message_to,'-',1)::int as t_district_id,"
                        . "split_part(message_to,'-',2)::int as t_complex_id,  "
                        . "split_part(message_to,'-',3)::int as t_court_id, "
                        . "split_part(message_from,'-',1)::int as f_district_id,"
                        . "split_part(message_from,'-',2)::int as f_complex_id,  "
                        . "split_part(message_from,'-',3)::int as f_court_id "
                        . "FROM message_t  "
                        . "WHERE is_read NOT LIKE '%,$user_id,%' AND message_t.is_active = 'Y'"
                    . ") s "
                    . "LEFT JOIN court_t fc on fc.id = s.f_court_id "
                    . "LEFT JOIN complex_t fx on fx.id = s.f_complex_id "
                    . "LEFT JOIN district_t fd on fd.id = s.f_district_id "
                    . "WHERE s.t_district_id=$district_id AND s.created_by != $user_id";
        }
        $query = $ci->db->query($sql); 
        if ($query->num_rows() > 0) {
            $result = $query->result();
            return $result;
        } else {
            return false;
        }
    }
    
    function getExpiredSoon($court_id, $district_id, $user_type_id) {
        $ci = & get_instance();
        $ci->load->database();  
        
        if($user_type_id == 5) {
           $sql = 'SELECT to_date,district_name,serial_no,day,kelsa_name,make_name,model_name,item_name,installation_date ,taluka_name FROM 
                   (
                    SELECT to_date,serial_no,make_id,model_id,item_id,installation_date ,currently_at,is_active,cast( ((extract(epoch from to_date ::date) - extract(epoch from from_date ::date))/(60*60*24)::integer) as int) as day FROM kelsa_distribution_t  WHERE kelsa_distribution_t.is_active = '."'Y'".'
                   )s  
                    LEFT JOIN kelsa_t ON s.currently_at = kelsa_t.id 
                    LEFT JOIN district_t ON kelsa_t.district_id = district_t.id 
                    LEFT JOIN item_t ON s.item_id = item_t.id
                    LEFT JOIN make_t ON s.make_id = make_t.id
                    LEFT JOIN model_t ON s.model_id = model_t.id 
                    LEFT JOIN taluka_t ON kelsa_t.taluka_id= taluka_t.id   
                    WHERE kelsa_t.district_id = '.$district_id.' AND kelsa_t.is_active = '."'Y'".' AND s.is_active = '."'Y'".' and s.day < 30 and s.day>0';
            
        }else if($user_type_id == 4) {
           $sql = 'SELECT to_date,district_name,serial_no,day,court_name,make_name,model_name,item_name,installation_date ,complex_name FROM 
                   (
                    SELECT to_date,serial_no,make_id,model_id,item_id,installation_date ,currently_at,is_active,cast( ((extract(epoch from to_date ::date) - extract(epoch from from_date ::date))/(60*60*24)::integer) as int) as day FROM distribution_t  WHERE distribution_t.is_active = '."'Y'".'
                   )s  
                    LEFT JOIN court_t ON s.currently_at = court_t.id 
                    LEFT JOIN district_t ON court_t.district_id = district_t.id 
                    LEFT JOIN item_t ON s.item_id = item_t.id
                    LEFT JOIN make_t ON s.make_id = make_t.id
                    LEFT JOIN model_t ON s.model_id = model_t.id 
                    LEFT JOIN complex_t ON court_t.complex_id = complex_t.id   
                    WHERE currently_at = '.$court_id.' AND court_t.is_active = '."'Y'".' AND s.is_active = '."'Y'".' and s.day < 30 and s.day>0';
            
        }
        else if($user_type_id == 3) {
            
            $sql = 'SELECT to_date,district_name,serial_no,day,court_name,make_name,model_name,item_name,installation_date ,complex_name FROM 
                   (
                    SELECT to_date,serial_no,make_id,model_id,item_id,installation_date ,currently_at,is_active,cast( ((extract(epoch from to_date ::date) - extract(epoch from from_date ::date))/(60*60*24)::integer) as int) as day FROM distribution_t WHERE distribution_t.is_active = '."'Y'".'
                   )s  
                    LEFT JOIN court_t ON s.currently_at = court_t.id 
                    LEFT JOIN district_t ON court_t.district_id = district_t.id 
                    LEFT JOIN item_t ON s.item_id = item_t.id
                    LEFT JOIN make_t ON s.make_id = make_t.id
                    LEFT JOIN model_t ON s.model_id = model_t.id 
                    LEFT JOIN complex_t ON court_t.complex_id = complex_t.id   
                     WHERE court_t.is_active = '."'Y'".' AND court_t.district_id = '.$district_id.' AND s.day < 30 and s.day>0';
           
        } else {
            $sql = 'SELECT to_date,district_name,serial_no,day,court_name,make_name,model_name,item_name,installation_date ,complex_name FROM 
                   (
                    SELECT to_date,serial_no,make_id,model_id,item_id,installation_date ,currently_at,is_active,cast( ((extract(epoch from to_date ::date) - extract(epoch from from_date ::date))/(60*60*24)::integer) as int) as day FROM distribution_t WHERE distribution_t.is_active = '."'Y'".'
                   )s  
                    LEFT JOIN court_t ON s.currently_at = court_t.id 
                    LEFT JOIN district_t ON court_t.district_id = district_t.id 
                    LEFT JOIN item_t ON s.item_id = item_t.id
                    LEFT JOIN make_t ON s.make_id = make_t.id
                    LEFT JOIN model_t ON s.model_id = model_t.id 
                    LEFT JOIN complex_t ON court_t.complex_id = complex_t.id   
                    WHERE court_t.is_active = '."'Y'".' AND s.is_active = '."'Y'".' and s.day < 30 and s.day>0';
            
        }
        $query = $ci->db->query($sql);
        if ($query->num_rows() > 0) {
            $result = $query->result();
            return $result;
        } else {
            return false;
        }
    }
    
    function getDowntimeOver($court_id, $district_id, $user_type_id) {
        $ci = & get_instance();
        $ci->load->database();  
        
        if($user_type_id == 5) {
            
            $sql    = 'SELECT  kelsa_distribution_t.id, item_name,  kelsa_name,  kelsa_complaint_t.id,  complaint, kelsa_complaint_t.serial_no, kelsa_complaint_t.item_id FROM "kelsa_complaint_t" 
                           LEFT JOIN "kelsa_distribution_t" ON "kelsa_complaint_t"."serial_no" = "kelsa_distribution_t"."serial_no" 
                           LEFT JOIN "item_t" ON "kelsa_distribution_t"."item_id" = "item_t"."id" 
                           LEFT JOIN "kelsa_t" ON "kelsa_distribution_t"."currently_at" = "kelsa_t"."id" 
                           WHERE "kelsa_complaint_t"."is_active"= '."'Y'".' AND "kelsa_t"."district_id" = '.$district_id. 
                           '  AND kelsa_complaint_t.status = 1 ORDER BY "installation_date" DESC';
            
        }else if($user_type_id == 4) {
            
            $sql    = 'SELECT  distribution_t.id, item_name,  court_name,  complaint_t.id,  complaint, complaint_t.serial_no, complaint_t.item_id FROM "complaint_t" 
                           LEFT JOIN "distribution_t" ON "complaint_t"."serial_no" = "distribution_t"."serial_no" 
                           LEFT JOIN "item_t" ON "distribution_t"."item_id" = "item_t"."id" 
                           LEFT JOIN "court_t" ON "distribution_t"."currently_at" = "court_t"."id" 
                           WHERE "complaint_t"."is_active"= '."'Y'".' AND "court_t"."district_id" = '.$district_id. 
                           ' AND distribution_t.court_id = '.$court_id.' AND complaint_t.status = 1 ORDER BY "installation_date" DESC';
            
        }
        else if($user_type_id == 3) {
            
           $sql    = 'SELECT  distribution_t.id, item_name,  court_name,  complaint_t.id,  complaint, complaint_t.serial_no, complaint_t.item_id FROM "complaint_t" 
                            LEFT JOIN "distribution_t" ON "complaint_t"."serial_no" = "distribution_t"."serial_no" 
                            LEFT JOIN "item_t" ON "distribution_t"."item_id" = "item_t"."id" 
                            LEFT JOIN "court_t" ON "distribution_t"."currently_at" = "court_t"."id" 
                            WHERE "complaint_t"."is_active"= '."'Y'".' AND "court_t"."district_id" = '.$district_id. 
                            ' AND complaint_t.status = 1 ORDER BY "installation_date" DESC';
        } else  {
           $sql    = 'SELECT  distribution_t.id, item_name,  court_name,  complaint_t.id,  complaint, complaint_t.serial_no, complaint_t.item_id FROM "complaint_t" 
                            LEFT JOIN "distribution_t" ON "complaint_t"."serial_no" = "distribution_t"."serial_no" 
                            LEFT JOIN "item_t" ON "distribution_t"."item_id" = "item_t"."id" 
                            LEFT JOIN "court_t" ON "distribution_t"."currently_at" = "court_t"."id" 
                            WHERE "complaint_t"."is_active"= '."'Y'".' AND complaint_t.status = 1 ORDER BY "installation_date" DESC';
        } 
        $query = $ci->db->query($sql);
        if ($query->num_rows() > 0) {
            $result = $query->result();
            return $result;
        } else {
            return false;
        }
    }
    
    function getCourtName($court_id, $district_id) {
        $ci = & get_instance();
        $ci->load->database();
        $query1 = $ci->db->get_where('court_t', array('id' => $court_id, 'is_active' => 'Y'));
        $result1 = $query1->result();
        $query2 = $ci->db->get_where('district_t', array('id' => $district_id, 'is_active' => 'Y'));
        $result2 = $query2->result();
        if($result1) {
            return $result1[0]->court_name;
        } else if($result2) {
            return $result2[0]->district_name;
        } else {
            return 'eCourt';
        }
    }
    /**
     * function get_permission_main_menu
     * To fetch the permissions of main menu based on user id 
     * @param $menumainid   int : main menu id
     * @param $user_code    int : user Id
     */
//    function get_permission_main_menu($menumainid,$user_code){
//        $ci = & get_instance();
//        $ci->load->database();
//        $ci->db->order_by('id' . ' asc');
//        $query = $ci->db->get_where('user_permissions', array('user_code'=>$user_code,'menu_id' => $menumainid));
//        if ($query->num_rows() > 0) {
//            $result = $query->row();
//            return $result;
//        } else {
//            return false;
//        }
//    }
    /**
     * function get_permission_sub_menu
     * To fetch the permissions of sub menu based on user id 
     * @param $submenuid   int : submenuid
     * @param $user_code    int : user Id
     */
//    function get_permission_sub_menu($submenuid,$user_code){
//        $ci = & get_instance();
//        $ci->load->database();
//        $ci->db->order_by('id' . ' asc');
//        $query = $ci->db->get_where('user_permissions', array('user_code'=>$user_code,'menu_id' => $submenuid));
//        if ($query->num_rows() > 0) {
//            $result = $query->row();
//            return $result;
//        } else {
//            return false;
//        }
//    }
    /**
     * function get_permission_sub2_menu
     * To fetch the permissions of sub menu 2 based on user id 
     * @param $sub2menuid   int : submenuid
     * @param $user_code    int : user Id
     */
//    function get_permission_sub2_menu($sub2menuid,$user_code){
//        $ci = & get_instance();
//        $ci->load->database();
//        $ci->db->order_by('id' . ' asc');
//        $query = $ci->db->get_where('user_permissions', array('user_code'=>$user_code,'menu_id' => $sub2menuid));
//        if ($query->num_rows() > 0) {
//            $result = $query->row();
//            return $result;
//        } else {
//            return false;
//        }
//    }
    
//    function get_permission_menu($menuid, $user_code){
//        $ci = & get_instance();
//        $ci->load->database();
//        $ci->db->order_by('id' . ' asc');
//        $query = $ci->db->get_where('user_permissions', array('user_code'=>$user_code,'menu_id' => $menuid));
//        if ($query->num_rows() > 0) {
//            $result = $query->row();
//            return $result->view_data;
//        } else {
//            return false;
//        }
//    }

}
