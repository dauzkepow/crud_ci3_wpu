<?php

class Mahasiswa extends CI_Controller {
	// jika database sudah di panggil di autoload tidak perlu pakai contructor
	// jika model dipanggil di satu controller, perlu contructor
	public function __construct() {
		parent::__construct(); //menjalankan fungsi contruct di class parentnya
		// $this->load->database();
		$this->load->model('Mahasiswa_model');
		$this->load->library('form_validation'); //load form_validation di constructor
	}
	public function index() {
		// var_dump(site_url());
		$data['judul'] = "Daftar Mahasiswa";

		// $this->load->model('Mahasiswa_model'); //load model per method

		//ambil data mahasiswa dari model
		// tampilkan data mahasiswa jika tidak ada data mahasiswa yang dicari
		$data['mahasiswa'] = $this->Mahasiswa_model->getAllMahasiswa();

		// jika input search ada, tampilkan hasil pencarian berdasarkan keywordnya
		if ($this->input->post('keyword') ) {
			$data['mahasiswa'] = $this->Mahasiswa_model->cariDataMahasiswa();
		}

		$this->load->view('templates/header', $data);
		$this->load->view('mahasiswa/index', $data);
		$this->load->view('templates/footer');
	}

	//tambah data
	public function tambah() {
		$data['judul'] = 'Form Tambah Data Mahasiswa'; //title

		//validasi form
		$this->form_validation->set_rules('nama', 'Nama', 'required'); 
		$this->form_validation->set_rules('nrp', 'NRP', 'required|numeric');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');

		//jika validasi salah tampilkan halaman tambah data, jika berhasil input ke database
		if($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('mahasiswa/tambah');
			$this->load->view('templates/footer');
		} else {
			// echo "berhasil";
			$this->Mahasiswa_model->tambahDataMahasiswa();
			$this->session->set_flashdata('flash', 'Ditambahkan'); //set_flashdata(namasession, isidata)
			redirect('mahasiswa'); //kembali ke controller mahasiswa method index
		}
	}

	// hapus data berdasarkan id, ambil data berdasarkan id
	public function hapus($id) {
		$this->Mahasiswa_model->hapusDataMahasiswa($id);
		$this->session->set_flashdata('flash', 'Dihapus');
		redirect('mahasiswa');
	}

	// detail data
	public function detail($id) {
		$data['judul'] = "Detail Data Mahasiswa";
		// ambil data mahasiswa berdasarkan id
		$data['mahasiswa'] = $this->Mahasiswa_model->getMahasiswaById($id);
		$this->load->view('templates/header', $data);
		$this->load->view('mahasiswa/detail', $data);
		$this->load->view('templates/footer');
	}

	// ubah data
	public function ubah($id) {
		$data['judul'] = 'Form Ubah Data Mahasiswa'; //title
		// ambil data mahasiswa berdasarkan id
		$data['mahasiswa'] = $this->Mahasiswa_model->getMahasiswaById($id);
		
		// data jurusan ambil dari tabel jurusan best practice
		// $data['jurusan'] = $this->Jurusan_model->getAllJurusan();

		// data jurusan pakai array manual
		$data['jurusan'] = ['Teknik Informatika', 'Teknik Industri', 'Teknik Pangan', 'Teknik Mesin', 'Teknik Pranologi', 'Teknik Lingkungan'];
		//validasi form
		$this->form_validation->set_rules('nama', 'Nama', 'required'); 
		$this->form_validation->set_rules('nrp', 'NRP', 'required|numeric');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');

		//jika validasi salah tampilkan halaman tambah data, jika berhasil input ke database
		if($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('mahasiswa/ubah', $data); //lempar variabel mahasiswa dan jurusan
			$this->load->view('templates/footer');
		} else {
			// echo "berhasil";
			$this->Mahasiswa_model->ubahDataMahasiswa();
			$this->session->set_flashdata('flash', 'Diubah'); //set_flashdata(namasession, isidata)
			redirect('mahasiswa'); //kembali ke controller mahasiswa method index
		}
	}
}
