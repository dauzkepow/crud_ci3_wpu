<div class="container">
	<div class="row mt-3">
		<div class="col-md-6">
			<!-- Card -->
			<div class="card">
				<div class="card-header">
					Form Ubah Data Mahasiswa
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
							<!-- ambil id mahasiswa di-hidden -->
							<input type="hidden" name="id" value="<?= $mahasiswa['id']; ?>">
							<div class="form-group">
								<label for="nama">Nama</label>
								<input type="text" name="nama" class="form-control" id="nama" value="<?= $mahasiswa['nama']; ?>">
								<!-- form validasi per input form berdasarkan name -->
								<small class="form-text text-danger"><?= form_error('nama'); ?></small>
							</div>
							<div class="form-group">
								<label for="nrp">NRP</label>
								<input type="text" name="nrp" class="form-control" id="nrp" value="<?= $mahasiswa['nrp']; ?>">
								<small class="form-text text-danger"><?= form_error('nrp'); ?></small>
							</div>
							<div class="form-group">
								<label for="email">Email</label>
								<input type="email" name="email" class="form-control" id="email" value="<?= $mahasiswa['email']; ?>">
								<small class="form-text text-danger"><?= form_error('email'); ?></small>
							</div>
							<div class="form-group">
								<label for="jurusan">Jurusan</label>
								<select class="form-control" id="jurusan" name="jurusan">
									<!-- looping array jurusan dari controller -->
									<?php foreach( $jurusan as $j ) : ?>
										<!-- jika data jurusan yang diambil sama dengan jurusan yang ada di database -->
										<?php if ( $j == $mahasiswa['jurusan'] ) : ?>
											<option value ="<?= $j; ?>" selected><?= $j; ?></option>
										<?php else : ?>
											<option value ="<?= $j; ?>"><?= $j; ?></option>
										<?php endif; ?>
									<?php endforeach; ?>
								</select>
							</div>
							<button type="submit" name="ubah" class="btn btn-primary float-right">Ubah Data</button>
						</form>
					</div>
				</div>
		</div>
	</div>
</div>
