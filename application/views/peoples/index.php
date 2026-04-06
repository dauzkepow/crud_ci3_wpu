<!-- .container>.row>.col-md-10 -->
<div class="container">
	 <h3 class="mt-3">List of Peoples</h3>
	<!-- Searching -->
	 <div class="row">
		<div class="col-md-5">
			<!-- post = data tidak muncul di url -->
			 <!-- setiap elemen input butuh form -->
			<form action="<?= base_url('peoples'); ?>" method="post">
				<div class="input-group mb-3">
					<!-- autocomplete = off, tidak ada history pencariannya -->
					 <!-- autofocus = otomatis focus kursor di form search -->
					<input type="text" class="form-control" placeholder="Search keyword.." name="keyword" autocomplete="off" autofocus>
					<div class="input-group-append">
						<input class="btn btn-primary" type="submit" name="submit">
					</div>
				</div>
			</form>
		</div>
	 </div>

	 <div class="row">
		<div class="col-md-10">
			<!-- Total Data -->
			<h5>Results : <?= $total_rows;?></h5>

			<!-- Table -->
			<table class="table">
				<!-- thead -->
				<thead>
					<tr>
						<th>#</th>
						<th>Nama</th>
						<th>Email</th>
						<th>Action</th>
					</tr>
				</thead>
				
				<!-- tbody -->
				<tbody>
					<!-- jika search data tidak ditemukan -->
					<?php if(empty($peoples)) : ?>
						<tr>
							<td colspan="4">
								<div class="alert alert-danger" role="alert">
									Data Not Found!
								</div>
							</td>
						</tr>
					<?php endif; ?>

					<!-- tampilkan data dari database -->
					<?php /* $i = 1; */ foreach($peoples as $people) : ?>
						<tr>
							<th><?= ++$start; ?></th>
							<td><?= $people['name']; ?></td>
							<td><?= $people['email']; ?></td>
							<td>
								<a href="" class="badge badge-warning">Detail</a>
								<a href="" class="badge badge-success">Edit</a>
								<a href="" class="badge badge-danger">Delete</a>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<!-- cetak pagination dari controller -->
			<?= $this->pagination->create_links(); ?>  
		</div>
	</div>
 </div>
