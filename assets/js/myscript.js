// Flashdata
// jquery carikan saya elemen dengan nama class flash-data,
// lalu ambil data dengan nama flashdata
const flashData = $(".flash-data").data("flashdata");
// console.log(flashData);

// jalankan sweet alert
if (flashData) {
	Swal.fire({
		title: "Data Mahasiswa ",
		text: "Berhasil " + flashData,
		icon: "success",
	});
}

// tombol hapus
// jquery carikan saya elemen tombol-hapus
// ketika diklik, jalankan fungsi berikut ini
$(".tombol-hapus").on("click", function (e) {
	// agar href tidak dijalankan
	e.preventDefault();

	// jquery carikan tombol-hapus yang diklik
	// ambil atributnya href
	const href = $(this).attr("href");

	// sweet alert confirm dialog
	Swal.fire({
		title: "Apakah anda yakin?",
		text: "data mahasiswa akan dihapus?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "Hapus Data!",
	}).then((result) => {
		// jika tombol konfirmasi diklik arahkan ke href hapusnya
		if (result.isConfirmed) {
			document.location.href = href;
		}
	});
});
