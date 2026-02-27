<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Index extends CI_Controller {

    function login() {
        $data['current']        = 'home';
        $data['title']          = 'Home';
        $data['main_content']   = 'login';
        $this->load->view('templates/login', $data);
    }

    function check_login() {
        $data['current']        = 'home';
        $data['title']          = 'Home';
        $username               = $this->input->post('username');
        $password               = $this->input->post('password');
        $sucess = $this->CoreModel->checkLogin($username, $password);
        if ($sucess != 0) { $kelsa_dist_id = (isset($sucess[0]->kelsa_dist_id))?$sucess[0]->kelsa_dist_id : '';
            $sessiondata = array(
                'username'      => $sucess[0]->name,
                'user_id'       => $sucess[0]->id,
                'district_id'   => $sucess[0]->district_id,
                'court_id'      => $sucess[0]->court_id,
                'kelsa_dist_id' => $kelsa_dist_id,
                'complex_id'    => $sucess[0]->complex_id,
                'user_type'     => $sucess[0]->user_type_name,
                'user_type_id'  => $sucess[0]->user_type_id,
                'logged_in'     => TRUE
            );
            $this->session->set_userdata($sessiondata);

            $user_log_id        = $this->CoreModel->amruData();
            $this->session->set_userdata('user_log_id', $user_log_id);
            if($sucess[0]->user_type_id == 5 || $sucess[0]->user_type_id == 6){
                redirect('index.php/kelsa-home');
            } else {
                redirect('index.php/home');
            }
            
        } else {
            $this->session->set_flashdata('message', 'Username/Password doesnt Match...!!');
            redirect('/', 'refresh');
        }
    }
    
    function help() {
        redirect('assets/User-Manual.pdf');
    }

    function logout() {
        $this->CoreModel->naynaData();
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('district_id');
        $this->session->unset_userdata('court_id');
        $this->session->unset_userdata('kelsa_id');
        $this->session->unset_userdata('complex_id');
        $this->session->unset_userdata('user_type');
        $this->session->unset_userdata('user_type_id');
        $this->session->unset_userdata('logged_in');
        redirect('/', 'refresh');
    }

}
