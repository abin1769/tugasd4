<?php
include 'koneksi.php';

//mengambil Nilai Post
$id = $_POST['id'];
$nama_mahasiswa = $_POST['nama_mahasiswa'];
$nim = $_POST['nim'];
$jk = $_POST['jk'];
$fakultas = $_POST['fakultas'];
$prodi = $_POST['prodi'];

//query 
$query_update = "UPDATE mahasiswa SET
				nama_mahasiswa='$nama_mahasiswa',
				nim='$nim',
				jk='$jk',
				fakultas='$fakultas',
				prodi='$prodi'
				WHERE id='$id'";
$update = mysqli_query($db, $query_update);

if ($update) {
	header("location:../index.php");
} else {
	echo "gagal";
}

