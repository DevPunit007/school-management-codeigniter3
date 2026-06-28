<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class School_model extends CI_Model {

	public function getSchool(){
        return $this->db->get('school')->result();
    }
    public function storeSchool($data){
        return $this->db->insert('school', $data);
    }
    public function getSchoolById($id){
        return $this->db->where('id', $id)->get('school')->row();
    }
    public function updateSchool($id, $data){
        $this->db->where('id', $id);
        return $this->db->update('school', $data);
    }
    public function deleteSchool($id){
        $this->db->where('id', $id);
        return $this->db->delete('school');
    }
}
