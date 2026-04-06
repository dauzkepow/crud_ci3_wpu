<div class="container">
	<div class="row mt-3">
		<div class="col-md-6">
			<!-- Card -->
			<div class="card">
				<div class="card-header">
					Form Tambah Data Mahasiswa
				</div>
					<div class="card-body">
						<!-- form validasi, style ALERT danger -->
						 <!-- <?php if(validation_errors() ) : ?>
							<div class="alert alert-danger" role="alert">
								<?= validation_errors(); ?>
							</div>
						 <?php endif; ?> -->
						<!-- Form, kosongkan action karena form validation controller -->
						<form action="" method="post">
							<div class="form-group">
								<label for="nama">Nama</label>
								<input type="text" name="nama" class="form-control" id="nama">
								<!-- form validasi per input form berdasarkan name -->
								<small class="form-text text-danger"><?= form_error('nama'); ?></small>
							</div>
							<div class="form-group">
								<label for="nrp">NRP</label>
								<input type="text" name="nrp" class="form-control" id="nrp">
								<small class="form-text text-danger"><?= form_error('nrp'); ?></small>
							</div>
							<div class="form-group">
								<label for="email">Email</label>
								<input type="email" name="email" class="form-control" id="email">
								<small class="form-text text-danger"><?= form_error('email'); ?></small>
							</div>
							<div class="form-group">
								<label for="jurusan">Jurusan</label>
								<select class="form-control" id="jurusan" name="jurusan">
								<option value="Teknik Informatika">Teknik Informatika</option>
								<option value="Teknik Industri">Teknik Industri</option>
								<option value="Teknik Pangan">Teknik Pangan</option>
								<option value="Teknik Mesin">Teknik Mesin</option>
								<option value="Teknik Pranologi">Teknik Pranologi</option>
								<option value="Teknik Lingkungan">Teknik Lingkungan</option>
								</select>
							</div>
							<button type="submit" name="tambah" class="btn btn-primary float-right">Tambah Data</button>
						</form>
					</div>
				</div>
		</div>
	</div>
</div>
