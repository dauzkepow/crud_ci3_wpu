<?php

		// configuration
		$config['base_url'] = 'http://localhost/wpuci3/peoples/index';
		// $config['total_rows'] ambil data dari model harus tetap di controller
		// $config['per_page'] variabelnya dipakai di controller jadi harus di controller
		$config['num_links'] = 5; //jumlah link dihalaman kiri 5 kanan 5

		// styling pagination
		$config['full_tag_open'] = '<nav><ul class="pagination justify-content-center">';
		$config['full_tag_close'] = '</ul></nav>';

		// First
		$config['first_link'] = 'First';
		$config['first_tag_open'] = '<li class="page-item">';
		$config['first_tag_close'] = '</li>';

		// Last
		$config['last_link'] = 'Last';
		$config['last_tag_open'] = '<li class="page-item">';
		$config['last_tag_close'] = '</li>';

		// Next, Berikut
		$config['next_link'] = '&raquo';
		$config['next_tag_open'] = '<li class="page-item">';
		$config['next_tag_close'] = '</li>';
		
		// Previous, Sebelum
		$config['prev_link'] = '&laquo';
		$config['prev_tag_open'] = '<li class="page-item">';
		$config['prev_tag_close'] = '</li>';
		
		// Current Page = halaman yang sedang aktif
		$config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
		$config['cur_tag_close'] = '</a></li>';
		
		// Digit = angka pagination
		$config['num_tag_close'] = '</li>';
		$config['num_tag_open'] = '<li class="page-item">';
		
		// tambahkan class ke a href
		$config['attributes'] = array('class' => 'page-link');
