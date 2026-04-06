<?php

class Mahasiswa_model extends CI_Model {
	
//ambil data dari database
	public function getAllMahasiswa() {
			// cara-1
			// $query = $this->db->get('mahasiswa'); //select * from mahasiswa	
			// return $query->result_array();
			
			// cara-2
			return $this->db->get('mahasiswa')->result_array();
		}

		//tambah data
	public function tambahDataMahasiswa() {
		$data = [
			"nama" => $this->input->post('nama', true),
			"nrp" => $this->input->post('nrp', true),
			"email" => $this->input->post('email', true),
			"jurusan" => $this->input->post('jurusan', true),
		];
		$this->db->insert('mahasiswa', $data); //insert into mahasiswa xxxxxx
	}

	// hapus data
	public function hapusDataMahasiswa($id) {
		// cara-1
		// $this->db->where('id', $id);
		// $this->db->delete('mahasiswa');

		// cara-2
		$this->db->delete('mahasiswa', ['id' => $id]);
	}

	// untuk detail dan ubah data
	public function getMahasiswaById($id) {
		//ambil data mahasiswa dimana field id tabel sama dengan $id parameter lalu tampilkan satu baris
		// select * from mahasiswa where id = xx
		return $this->db->get_where('mahasiswa', ['id' => $id])->row_array();
	}

	// ubah data
	public function ubahDataMahasiswa() {
		$data = [
			"nama" => $this->input->post('nama', true),
			"nrp" => $this->input->post('nrp', true),
			"email" => $this->input->post('email', true),
			"jurusan" => $this->input->post('jurusan', true),
		];
		$this->db->where('id', $this->input->post('id')); //update data berdasarkan id
		$this->db->update('mahasiswa', $data);
	}

	// cari data
	public function cariDataMahasiswa() {
		// input data ke searching
		$keyword = $this->input->post('keyword', true);
		// cari tabel mahasiswa berdasarkan field apa mengandung tulisan apa
		$this->db->like('nama', $keyword); //field nama
		$this->db->or_like('jurusan', $keyword); //field jurusan
		$this->db->or_like('nrp', $keyword); //field nrp
		$this->db->or_like('email', $keyword); //field email
		// query pencarian
		return $this->db->get('mahasiswa')->result_array();
	}
}
