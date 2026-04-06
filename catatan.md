CI3 WPU Sandhika Galih

=== bagian 1 ===

1. hilangkan index.php
   buat file = .htaccess
   RewriteEngine On
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule ^(.\*)$ index.php/$1 [L]

2. Ubah config [application/config/config.php]
   $config['base_url'] = [url bawaan]
   $config['index_page'] = [hilangkan saja]

3. integrasi bootstrap 4.6
   https://getbootstrap.com/docs/4.6/getting-started/introduction/
   starter template

4. ganti default controller
   file = application/config/routes.php
   $route['default_controller'] = 'nama_controllernya';

5. pisah header dan footer menjadi template
   buat folder template di views
   buat file header.php dan footer.php
   paste header dan footer ke masing masing file
   panggil di controller

6. Akses database
   panggil modul database
   application/config/autoload.php
   $autoload['libraries'] = array('database');
   jika sudah di panggil di autoload, pada controller tidak perlu pakai contructor load database

   atur konfigurasi database = application/config/database.php
   contructor = method yang dijalankan ketika class di instansiasi

7. Model
   jika hanya method tertentu saja yang load model, load di setiap methodnya
   jika satu controller yang load model, pakai contructor

8. Operasional database model
   untuk ambil data = query builder class
   untuk menampilkan data = Generating Query Results, result_array
   https://www.codeigniter.com/userguide3/database/query_builder.html?highlight=query%20builder

9. Cek tampil data dengan vardump pada view index.php
<?php var_dump($mahasiswa); ?>

10. Modul URL
    url bagian dari helper
    aktifkan modul url di application/config/autoload.php
    $autoload['helper'] = array('url');

=== bagian 2 ===

1. Form
   https://getbootstrap.com/docs/4.6/components/forms/
   generate form helper = https://www.codeigniter.com/userguide3/helpers/form_helper.html?highlight=form
2. Copy kode ke bawah
   alt + shift + panah bawah
3. Card = https://getbootstrap.com/docs/4.6/components/card/
4. Form Validation = validasi data sebelum dikirim ke database
   karena yang pakai form validation hanya controller mahasiswa, jadi pakai constructor saja
   -termasuk library.
   jika dipakai semua controller, baru ke autoload
   https://www.codeigniter.com/userguide3/libraries/form_validation.html?highlight=form%20validation#the-controller
   jika validasi gagal, dikembalikan di form dan beritahu errornya apa
   jika berhasil, insert ke database lalu kembalikan halaman ke daftar mahasiswa
   beri rules per inputnya = https://www.codeigniter.com/userguide3/libraries/form_validation.html?highlight=form%20validation#rule-reference
5. Pesan Error ganti bahasa indonesia
   copy file system/language/english/form_validation_lang.php ke application/language/english/form_validation_lang.php
6. Inserting data = https://www.codeigniter.com/userguide3/database/query_builder.html?highlight=insert#inserting-data
7. Flashdata atau flash message = simpan data di session, refresh halaman hilang datanya
   https://www.codeigniter.com/userguide3/libraries/sessions.html?highlight=flashdata#CI_Session::flashdata

   flashdata([$key = NULL]) = untuk menampilkannya
   set_userdata($data[, $value = NULL]) = buat flashdata

   flashdata merupakan bagian dari modul session
   aktifkan session dulu di autoload
   $autoload['libraries'] = array('database', 'session');
   config di controller, tampilkan di index
   sebelum redirect set session dulu
   alert flashdata = https://getbootstrap.com/docs/4.6/components/alerts/

8. Hapus data = https://www.codeigniter.com/userguide3/database/query_builder.html?highlight=delete%20data#deleting-data

=== bagian 3 ===

1.  Detail data
    duplikat = blok kode, alt + shift + atas
    buat file css includekan ke CI3 folder assets
    navigasi cepat = ctrl + p
    beda base_url dan site_url
    base_url = tidak muncul index.php - rekomended pemakaian
    site_url = muncul index.php

    https://www.codeigniter.com/userguide3/database/query_builder.html?highlight=selecting%20data#selecting-data
    $this->db->get() = select * from
	$this->db->get_where() = select bedasarkan apa

    https://www.codeigniter.com/userguide3/database/results.html#
    result_array() = menampilkan semua data
    row_array() = menampilkan satu baris data

    Emmet
    buat div class container yang dialamnya ada div class row dan class mt-3 didalamnya col-md-6
    .container>.row.mt-3>.col-md-6

    Card = https://getbootstrap.com/docs/4.6/components/card/#header-and-footer

2.  Ubah Data
    tampilkan error per input kolom form
    https://www.codeigniter.com/userguide3/libraries/form_validation.html?highlight=form%20validation#showing-errors-individually

    https://getbootstrap.com/docs/4.6/components/forms/#overview

   <h5>Username</h5>
   <?php echo form_error('username'); ?>
   <input type="text" name="username" value="<?php echo set_value('username'); ?>" size="50" />

    samakan seperti controller tambah dan view tambah namun ada beberapa perubahan khusus

    pindah option input menjadi array di controller ubah() dan view ubah.php

    Update Data :
     https://www.codeigniter.com/userguide3/database/query_builder.html?highlight=query%20builder#updating-data

3. Search Data
   button cari data
   https://getbootstrap.com/docs/4.6/components/input-group/#button-addons

   cari data
   https://www.codeigniter.com/userguide3/database/query_builder.html?highlight=query%20builder#looking-for-similar-data

   Alert jika data tidak ada:
   https://getbootstrap.com/docs/4.6/components/alerts/#examples

=== bagian 4 ===
Pakai Data Baru = Peoples

1. Pagination
   -> membatasi query yang diminta ke database, mau berapa dan dimulai data yang mana
   bermain dengan limit dan start-nya

   Sumber Pagination :
   https://www.codeigniter.com/userguide3/libraries/pagination.html?highlight=pagination#example

   Hitung total data di database :
   https://www.codeigniter.com/userguide3/database/results.html?highlight=count%20row#result-helper-methods

   styling pagination dengan bootstrap :
   https://getbootstrap.com/docs/4.6/components/pagination/#overview

   https://www.codeigniter.com/userguide3/libraries/pagination.html?highlight=pagination#adding-enclosing-markup

   generate data dummy banyak
   https://filldb.info/

   hapus kode satu baris = ctrl + shift + K

=== bagian 5 ===

1. Searching pada pagination

   Bootstrap input + button
   https://getbootstrap.com/docs/4.6/components/input-group/#button-addons

   Pisahkan configuration pagination ke file tersendiri agar controller tidak berantakan:
   application/config/pagination.php

   bekerja dengan form jika method post memiliki akses ke controller $this->input->post

   Alert search data tidak ditemukan :
   https://getbootstrap.com/docs/4.6/components/alerts/#examples

   Tips menampilkan table = menggunakan data tables!!

=== bagian 6 ===

1. Sweet Alert2
   referensi = https://sweetalert2.github.io/
   download modul sweetalert2 = sweetalert2-11.26.24.tgz
   yang dipakai file didalam folder dist
   ubah folder dist ke js

   https://sweetalert2.github.io/#configuration

   Tips = menggunakan Ajax

=== Fitur Tambahan ===

- CRUD #
- Modal box untuk tambah data, dan edit
- validasi input data, pesan error per field tidak boleh kosong (form_validation) #
- Flashdata session #
- select option ambil dari tabel database
- file upload, update gambar + hapus file lama
- detail data #
- pagination #
- searching, jika tidak ada tampilkan pesan "data tidak ditemukan" #
- sorting kolong asc/desc
- notification sweetalert CRUD #
- Menampilkan table menggunakan data tables
- LOGIN
