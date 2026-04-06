<?php

class Home extends CI_Controller {
	public function index($nama = '') {
		// echo "home index";
		$data['nama'] = $nama;
		$data['judul'] = 'Halaman Home';
		$this->load->view('templates/header', $data); //header
		$this->load->view('home/index', $data);
		$this->load->view('templates/footer'); //footer
	}
}
