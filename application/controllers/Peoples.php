<?php

class Peoples extends CI_Controller {

	public function index() {
		// var_dump(site_url());
		$data['judul'] = "List of Peoples";

		// panggil model dengan alias
		$this->load->model('Peoples_model', 'peoples');

		// ambil semua data people dari model
		$data['peoples'] = $this->peoples->getAllPeoples();
		
		// Pagination
		// load library
		$this->load->library('pagination'); //bisa dijalankan di autoload

		// ambil data keyword searching
		// jika tombol submit ditekan, tampilkan apa yang ditulis di keywordnya
		if ($this->input->post('submit')) {
			// echo $this->input->post('keyword'); //tes echo
			// input masukan ke keyword ketika tombol submit ditekan
			$data['keyword'] = $this->input->post('keyword');

			// agar search data prof ada terus maka disimpan di session
			$this->session->set_userdata('keyword', $data['keyword']);

		} else {
			// jika pindah halaman berikutnya maka search data ambil dari session
			$data['keyword'] = $this->session->userdata('keyword');
		}

		// == configuration pindah ke config/pagination.php
		//hitung total data di database
		// $config['total_rows'] = $this->peoples->countAllPeoples(); 

		// searching berdasarkan hitung berapa baris yang dikembalikan pada query yang terkahir dilakukan
		// jika search = prof maka hanya cari data prof
		$this->db->like('name', $data['keyword']); //berdasarkan nama
		$this->db->or_like('email', $data['keyword']); //berdasarkan email
		$this->db->from('peoples');
		$config['total_rows'] = $this->db->count_all_results();

		//agar total rows bisa diakses di view
		$data['total_rows'] = $config['total_rows']; 

		// cek vardump() untuk mengetahui jumlah data
		// var_dump($config['total_rows']);die;
		$config['per_page'] = 8; //jumlah data per halaman

		//== styling pagination pindah ke config/pagination.php

		// inisialisasi
		$this->pagination->initialize($config); 

		// mulai dari berapa, ambil data di-uri segment 3
		$data['start'] = $this->uri->segment(3);

		// Filter ambil data (limitnya berapa, mulai dari mana)
		// $data['peoples'] = $this->peoples->getPeoples(12, 30); //manual parameter
		// pencarian bisa per page batas halaman, bisa juga $data['keyword']
		$data['peoples'] = $this->peoples->getPeoples($config['per_page'], $data['start'], $data[
			'keyword']);
		
		$this->load->view('templates/header', $data);
		$this->load->view('peoples/index', $data);
		$this->load->view('templates/footer');
	}

	
}
