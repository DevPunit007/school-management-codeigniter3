<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model {

   public function checkLogin($email, $password){
        return $this->db->where('email', $email)->where('password', $password)->get('users')->row();
   }
	
}
