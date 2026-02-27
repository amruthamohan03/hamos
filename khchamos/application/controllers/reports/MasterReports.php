
<?php

/*
 ** MasterReports
 *
 * @category Reports
 * @since 28-12-2018
 * @function   : PDF for Statewise Master Report 
 */



if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MasterReports extends CI_Controller {
    
    
    
    public function __construct() {
        parent::__construct();
        // Your own constructor code
        ini_set("memory_limit", "100000M");
        ini_set('max_execution_time', '1000000');
    }
    
    
     /*
     ** courtInfo($view)
     *
     * @category Reports
     * @since 28-12-2018
     * @main_table : court_t
     * $view       : html/json/pdf 
     * @function   : PDF for  List of Courts in Kerala
     */
    function courtInfo($view) {
        $district_id   = $this->input->post('district_id');
        $complex_id    = $this->input->post('complex_id');
        $build_type_id = $this->input->post('build_type_id');
        $pdf_data      = array(  'title'         => 'Home | Court',
                            'is_active'         => 'court',
                            'main_heading'      => 'COURT LIST',
                            'form_heading'      => 'Court',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Court List',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'Court'
                    );
        $table                  = 'court_t';
        if($district_id == NULL && $complex_id == NULL) {
            $condition              = array('court_t.is_active'=>'Y');
        } else if($district_id != NULL && $complex_id != NULL)  {
            $condition              = array('court_t.is_active'=>'Y', 'court_t.district_id' => $district_id, 'court_t.complex_id' => $complex_id);
        } else if($district_id != NULL && $complex_id == NULL) {
            $condition              = array('court_t.is_active'=>'Y', 'court_t.district_id' => $district_id);
        } 
        if($build_type_id != 0) {
            $condition  = array_merge($condition,array('complex_t.build_type_id' => $build_type_id));
        } else {
            $condition  = array_merge($condition,array());
        }
        $join                   = array(
                                    array('table' => 'district_t', 'condition' => 'court_t.district_id = district_t.id', 'type' => 'left'),
                                    array('table' => 'complex_t', 'condition' => 'court_t.complex_id = complex_t.id', 'type' => 'left'),
                                   );
        $select                 = "court_code, court_t.district_id,district_name,complex_id,complex_name, court_t.id, court_name, court_code";
        $pdf_data['records']    = $this->CoreModel->selectRecord($select, $table, $condition, $join);
        if($view == 'html') {
            $condition =array('is_active'=>'Y');
            if($this->session->userdata('district_id')!= 0){
                $condition = array_merge($condition,array('id'=> $this->session->userdata('district_id')));
            }
            $pdf_data['district_names']      = $this->CoreModel->selectForReport('*','','district_t',$condition,array(),'id','ASC',$limit=NULL,$start=NULL,array());
            $pdf_data['main_content']   = 'reports/report_court';
            $this->load->view('templates/standard', $pdf_data);
        } else if($view == 'json') {
            $records = $pdf_data['records'];
            echo json_encode($records);
        } else if($view == 'pdf') {
            $html = $this->load->view('reports/pdf_court', $pdf_data, true);
            $this->printPdf($html, 'court');
        }
    }
    /*
     ** complexInfo($view)
     *
     * @category Reports
     * @since 20-05-2019
     * @main_table : complex_t
     * $view       : html/json/pdf 
     * @function   : PDF for  List of Court Complex in Kerala
     */
    function complexInfo($view) {
        $district_id   = $this->input->post('district_id');
        $build_type_id = $this->input->post('build_type_id');
        $pdf_data      = array(  'title'         => 'Home | Court Complex',
                            'is_active'         => 'courtcomplex ',
                            'main_heading'      => 'COURT COMPLEX REPORT',
                            'form_heading'      => 'Court Complex',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'Court Complex Report',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'Court'
                    );
        $table                  = 'complex_t';
        if($district_id == NULL) {
            $condition              = array('complex_t.is_active'=>'Y');
        } else  {
            $condition              = array( 'complex_t.district_id' => $district_id,'complex_t.is_active'=>'Y');
        }
        if($build_type_id != 0) {
            $condition  = array_merge($condition,array('complex_t.build_type_id' => $build_type_id));
        } else {
            $condition  = array_merge($condition,array());
        }
        $join                       = array(
                                        array('table' => 'district_t', 'condition' => 'complex_t.district_id = district_t.id', 'type' => 'left')
                                        );
        $select                     = "build_type_id, district_name, complex_t.id,complex_name ";
        $pdf_data['district_id']    = $district_id;
        $pdf_data['build_type_id']  = $build_type_id ;
        $pdf_data['records']        = $this->CoreModel->selectForReport($select,'',$table,$condition,$join,'complex_t.id','ASC',$limit=NULL,$start=NULL,'district_name, complex_t.id,complex_name,build_type_id,');
        if($view == 'html') {
            $condition =array('is_active'=>'Y');
            if($this->session->userdata('district_id')!= 0){
                $condition = array_merge($condition,array('id'=> $this->session->userdata('district_id')));
            }
            $pdf_data['district_names']      = $this->CoreModel->selectForReport('*','','district_t',$condition,array(),'id','ASC',$limit=NULL,$start=NULL,array());            
            $pdf_data['main_content']   = 'reports/report_complex';
            
            $this->load->view('templates/standard', $pdf_data);
        } else if($view == 'json') {
            $records = $pdf_data['records'];
            echo json_encode($records);
        } else if($view == 'pdf') {
            $pdf_data['district_names']      = $this->CoreModel->selectForReport('*','','district_t',array(),array(),'id','ASC',$limit=NULL,$start=NULL,array());
            $html = $this->load->view('reports/pdf_complex', $pdf_data, true);
            $this->printPdf($html, 'complex');
        }
    }
    
    /*
     ** userInfo($view)
     *
     * @category Reports
     * @since 28-12-2018
     * @main_table : user_t
     * $view       : html/json/pdf 
     * @function   : PDF for  List of Users in Kerala
     */
    
    function userInfo($view) {
        $user_type_id   = $this->input->post('user_type_id');
        $pdf_data   =   array(  'title'         => 'Home | User',
                            'is_active'         => 'court',
                            'main_heading'      => 'USER LIST',
                            'form_heading'      => 'User',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'User List',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'User'
                    );
        $table                  = 'user_t';
        if($user_type_id == NULL){
            $condition          = array('user_t.is_active'=>'Y');
        } else if($user_type_id != NULL )  {
            $condition              = array('user_t.is_active'=>'Y', 'user_t.user_type_id' => $user_type_id);
        }
        $join                           = array(
                                            array('table' => 'user_type_t', 'condition' => 'user_t.user_type_id = user_type_t.id', 'type' => 'left'),
                                            array('table' => 'district_t', 'condition' => 'user_t.district_id = district_t.id', 'type' => 'left'),
                                           );
        $select                         = "user_t.user_type_id,user_type_name, name, user_t.id, username, district_name";
        $pdf_data['records']            = $this->CoreModel->selectRecord($select, $table, $condition, $join);
        if($view == 'html') {
            $pdf_data['user_types']     = $this->CoreModel->selectData('user_type_t', '*');
            $pdf_data['main_content']   = 'reports/report_user';
            $this->load->view('templates/standard', $pdf_data);
        } else if($view == 'json') {
            $records = $pdf_data['records'];
            echo json_encode($records);
        } else if($view == 'pdf') {
            $html = $this->load->view('reports/pdf_user', $pdf_data, true);
            $this->printPdf($html, 'user');
        }
    }
    
    
    
    /*
     ** kelsaInfo($view)
     *
     * @category Reports
     * @since 28-12-2018
     * @main_table : kelsa_t
     * $view       : html/json/pdf 
     * @function   : PDF for  List of KELSA's in Kerala
     */
    function kelsaInfo($view) {
        $district_id   = $this->input->post('district_id');
        $pdf_data      = array(  'title'         => 'Home | KELSA',
                            'is_active'         => 'kelsa',
                            'main_heading'      => 'KELSA LIST',
                            'form_heading'      => 'Court',
                            'form_sub_heading'  => 'New Entry',
                            'table_heading'     => 'KELSA List',
                            'breadcrumbs1'      => 'Reports',
                            'breadcrumbs2'      => 'KELSA'
                    );
        $table                  = 'kelsa_t';
        if($district_id == NULL ) {
            $condition              = array('kelsa_t.is_active'=>'Y');        
        } else if($district_id != NULL) {
            $condition              = array('kelsa_t.is_active'=>'Y', 'kelsa_t.district_id' => $district_id);
        } 
        $join                   = array(
                                    array('table' => 'district_t', 'condition' => 'kelsa_t.district_id = district_t.id', 'type' => 'left')                                   );
        $select                 = "kelsa_t.district_id,district_name, kelsa_t.id, kelsa_name, kelsa_code";
        $pdf_data['records']    = $this->CoreModel->selectRecord($select, $table, $condition, $join);
        if($view == 'html') {
            $condition =array('is_active'=>'Y');
            if($this->session->userdata('district_id')!= 0){
                $condition = array_merge($condition,array('id'=> $this->session->userdata('district_id')));
            }
            $pdf_data['district_names']      = $this->CoreModel->selectForReport('*','','district_t',$condition,array(),'id','ASC',$limit=NULL,$start=NULL,array());
            $pdf_data['main_content']   = 'reports/report_kelsa';
            $this->load->view('templates/standard', $pdf_data);
        } else if($view == 'json') {
            $records = $pdf_data['records'];
            echo json_encode($records);
        } else if($view == 'pdf') {
            $html = $this->load->view('reports/pdf_kelsa', $pdf_data, true);
            $this->printPdf($html, 'kelsa');
        }
    }
    
    /*
     ** printPdf($html, $title)
     *
     * @category common pdf function
     * @since 28-12-2018
     * $html       : content of pdf
     * $title      : Title of downloaded pdf file 
     * @function   : To setup PDF 
     */
        
    function printPdf($html, $title) {
        $this->load->helper(array('dompdf'));
        $print['Attachment'] = false;
        pdf_create($html, $title, $print);
    }

}


