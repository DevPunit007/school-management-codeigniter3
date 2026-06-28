<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
    public function __construct(){
        parent::__construct();
        $this->load->model('Login_model');
    }

	public function index()
	{
		$this->load->view('login');
	}
    public function checkLogin(){
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $user = $this->Login_model->checkLogin($email, $password);
        if($user){
            $sessionData = array(
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'logged_in' => TRUE
            );
            $this->session->set_userdata($sessionData);
            redirect('dashboard');
        }else{
            echo "Invalid User";
        }
    }
    public function logout(){
        $this->session->sess_destroy();
        redirect('login');
    }
}
