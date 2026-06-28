<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class School extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('School_model');
    }

	public function index()
	{
        $data['schools'] = $this->School_model->getSchool();
		$this->load->view('school/index', $data);
	}
    public function add()
    {
        $this->load->view('school/add');
    }
    public function store(){
       $data = array(
        'name' => $this->input->post('name'),
        'email' => $this->input->post('email'),
        'phone' => $this->input->post('phone')
       );
       $this->School_model->storeSchool($data);
       redirect('school');
    }
    public function edit($id){
        $data['school'] = $this->School_model->getSchoolById($id);
        $this->load->view('school/edit', $data);
    }
    public function update($id){
        $data = array(
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone')
        );
        $this->School_model->updateSchool($id, $data);
        redirect('school');
    }
    public function delete($id){
        $this->School_model->deleteSchool($id);
        redirect("school");
    }
}
