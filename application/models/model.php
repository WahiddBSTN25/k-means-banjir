<?php

class Model extends CI_Model {

	function login($where = ''){
		return $this->db->query("select * from user $where;");
	}

	function ambillevel(){
		return $this->db->query("select level from user");
	}

	

}

?>