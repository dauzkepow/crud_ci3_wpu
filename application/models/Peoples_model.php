<?php

class Peoples_model extends CI_Model {
	public function getAllPeoples() {
		// query builder ambil ke database dari tabel peoples
		// select * from peoples tampilkan dalam array
		return $this->db->get('peoples')->result_array();
	}

	// Filter tampil data
	public function getPeoples($limit, $start, $keyword = null) { //keyword kosong tampil semua data
	// jika ada keyword, isi keyword masuk ke pencarian berdasarkan apa
	if ($keyword) {
		$this->db->like('name', $keyword); // keyword berdasarkan nama
		$this->db->or_like('email', $keyword); // keyword berdasarkan email
		
	}

	// select * from people limit berapa, mulai dari mana 
	return $this->db->get('peoples', $limit, $start)->result_array();
	}

	// hitung total data di database untuk Pagination
	public function countAllPeoples() {
		// helper method num_rows()
		return $this->db->get('peoples')->num_rows();
	}
}
