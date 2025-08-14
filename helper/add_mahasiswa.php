<?php
include 'koneksi.php';
//mengambil nilai post

$nama_mahasiswa = $_POST['nama_mahasiswa'];
$nim = $_POST['nim'];
$jk = $_POST['jk'];
$fakultas = $_POST['fakultas'];
$prodi = $_POST['prodi'];

//query
$query_simpan = "INSERT INTO mahasiswa (nama_mahasiswa, nim, jk, fakultas, prodi) 
				values ('$nama_mahasiswa', '$nim', '$jk', '$fakultas', '$prodi') ";
$simpan = mysqli_query($db, $query_simpan);

//cek
if ($simpan) {
	header("location: ../index.php");
} else {
	echo "gagal";
}
