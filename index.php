<?php
include "helper/koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <h1 class="text-center mt-5">Data Mahasiswa</h1>
    <div class="container mt-5">
        <div class="mb-3">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambah">Tambah Data</button>
        </div>
        <table class="table table-hover" style="white-space: nowrap;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Mahasiswa</th>
                    <th>NIM</th>
                    <th>Jenis Kelamin</th>
                    <th>Fakultas</th>
                    <th>Prodi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query_tampil = "SELECT * FROM mahasiswa";
                $tampil = mysqli_query($db, $query_tampil);
                while ($data = mysqli_fetch_array($tampil)) {
                ?>
                    <tr>
                        <th><?php echo $no++ ?></th>
                        <td><?php echo $data['nama_mahasiswa'] ?></td>
                        <td><?php echo $data['nim'] ?></td>
                        <td><?php echo $data['jk'] ?></td>
                        <td><?php echo $data['fakultas'] ?></td>
                        <td><?php echo $data['prodi'] ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm editBtn"
                                data-id="<?php echo $data['id']; ?>"
                                data-nama_mahasiswa="<?php echo $data['nama_mahasiswa']; ?>"
                                data-nim="<?php echo $data['nim']; ?>"
                                data-jk="<?php echo $data['jk']; ?>"
                                data-fakultas="<?php echo $data['fakultas']; ?>"
                                data-prodi="<?php echo $data['prodi']; ?>"
                                data-bs-toggle="modal"
                                data-bs-target="#edit">Edit</button>
                            <button class="btn btn-danger btn-sm hapusBtn"
                                data-id="<?php echo $data['id']; ?>"
                                data-bs-toggle="modal"
                                data-bs-target="#hapus">Hapus</button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <div>
            <!--ini modal buat nambah dataa-->
            <div class="modal fade" id="tambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Baru</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="helper/add_mahasiswa.php" method="POST">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label">Nama</label>
                                    <input type="text" name="nama_mahasiswa" class="form-control" id="exampleFormControlInput1"
                                        placeholder="Masukkan nama" required>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlTextarea1" class="form-label">NIM</label>
                                    <input type="text" name="nim" class="form-control" id="exampleFormControlInput1"
                                        placeholder="Masukkan NIM" required>
                                </div>
                                <div class="mb-3">
                                    <label for="jk" class="form-label">Jenis Kelamin</label>
                                    <div class="form-check">
                                        <input class="form-check-input" name="jk" type="radio" id="jk-l" value="Laki-laki">
                                        <label class="form-check-label" for="jk-l">
                                            Laki-laki
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" name="jk" type="radio" id="jk-p" value="Perempuan">
                                        <label class="form-check-label" for="jk-p">
                                            Perempuan
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlTextarea1" class="form-label">Fakultas</label>
                                    <select class="form-select" id="fakultas" name="fakultas" required>
                                        <option value="">Pilih Fakultas</option>
                                        <option value="Fakultas Ilmu dan Teknologi Kebumian (FITB)">Fakultas Ilmu dan Teknologi Kebumian (FITB)</option>
                                        <option value="Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA)">Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA)</option>
                                        <option value="Fakultas Seni Rupa dan Desain (FSRD)">Fakultas Seni Rupa dan Desain (FSRD)</option>
                                        <option value="Fakultas Teknik Mesin dan Dirgantara (FTMD)">Fakultas Teknik Mesin dan Dirgantara (FTMD)</option>
                                        <option value="Fakultas Teknik Pertambangan dan Perminyakan (FTTM)">Fakultas Teknik Pertambangan dan Perminyakan (FTTM)</option>
                                        <option value="Fakultas Teknik Sipil dan Lingkungan (FTSL)">Fakultas Teknik Sipil dan Lingkungan (FTSL)</option>
                                        <option value="Fakultas Teknologi Industri (FTI)">Fakultas Teknologi Industri (FTI)</option>
                                        <option value="Sekolah Arsitektur, Perencanaan dan Pengembangan Kebijakan (SAPPK)">Sekolah Arsitektur, Perencanaan dan Pengembangan Kebijakan (SAPPK)</option>
                                        <option value="Sekolah Bisnis dan Manajemen (SBM)">Sekolah Bisnis dan Manajemen (SBM)</option>
                                        <option value="Sekolah Farmasi (SF)">Sekolah Farmasi (SF)</option>
                                        <option value="Sekolah Ilmu dan Teknologi Hayati (SITH)">Sekolah Ilmu dan Teknologi Hayati (SITH)</option>
                                        <option value="Sekolah Teknik Elektro dan Informatika (STEI)">Sekolah Teknik Elektro dan Informatika (STEI)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlTextarea1" class="form-label">Prodi</label>
                                    <select class="form-select" id="prodi" name="prodi" required>
                                        <option value="">Pilih Prodi</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-check d-flex justify-content-center ">
                                <input class="form-check-input" type="checkbox" value="" id="checkDefault" required>
                                <label class="form-check-label" for="checkDefault">
                                    Saya menyatakan data yang dimasukan sudah benar
                                </label>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <script>
                const prodiOptions = {
                    "Fakultas Ilmu dan Teknologi Kebumian (FITB)": ["Meteorologi", "Oseanografi", "Teknik Geodesi dan Geomatika", "Teknik Geologi"],
                    "Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA)": ["Aktuaria", "Astronomi", "Fisika", "Kimia", "Matematika"],
                    "Fakultas Seni Rupa dan Desain (FSRD)": ["Desain Interior", "Desain Komunikasi Visual", "Desain Produk", "Kriya", "Seni Rupa"],
                    "Fakultas Teknik Mesin dan Dirgantara (FTMD)": ["Teknik Dirgantara", "Teknik Material", "Teknik Mesin"],
                    "Fakultas Teknik Pertambangan dan Perminyakan (FTTM)": ["Teknik Geofisika", "Teknik Metalurgi", "Teknik Perminyakan", "Teknik Pertambangan"],
                    "Fakultas Teknik Sipil dan Lingkungan (FTSL)": ["Rekayasa Infrastruktur Lingkungan", "Teknik & Pengelolaan Sumber Daya Air", "Teknik Kelautan", "Teknik Lingkungan", "Teknik Sipil"],
                    "Fakultas Teknologi Industri (FTI)": ["Manajemen Rekayasa Industri", "Teknik Bioenergi dan Kemurgi", "Teknik Fisika", "Teknik Industri", "Teknik Kimia", "Teknik Pangan"],
                    "Sekolah Arsitektur, Perencanaan dan Pengembangan Kebijakan (SAPPK)": ["Arsitektur", "Perencanaan Wilayah dan Kota"],
                    "Sekolah Bisnis dan Manajemen (SBM)": ["Kewirausahaan", "Manajemen", "Bisnis Internasional"],
                    "Sekolah Farmasi (SF)": ["Farmasi Klinik dan Komunitas", "Sains dan Teknologi Farmasi"],
                    "Sekolah Ilmu dan Teknologi Hayati (SITH)": ["Biologi", "Mikrobiologi", "Rekayasa Hayati", "Rekayasa Pertanian", "Rekayasa Kehutanan", "Teknologi Pascapanen"],
                    "Sekolah Teknik Elektro dan Informatika (STEI)": ["Sistem dan Teknologi Informasi", "Teknik Biomedis", "Teknik Elektro", "Informatika", "Teknik Telekomunikasi", "Teknik Tenaga Listrik"]
                };


                document.getElementById('fakultas').addEventListener('change', function() {
                    const fakultas = this.value;
                    const prodiSelect = document.getElementById('prodi');
                    prodiSelect.innerHTML = '<option value="">Pilih Prodi</option>';
                    if (prodiOptions[fakultas]) {
                        prodiOptions[fakultas].forEach(function(prodi) {
                            const option = document.createElement('option');
                            option.value = prodi;
                            option.text = prodi;
                            prodiSelect.appendChild(option);
                        });
                    }
                });

                document.getElementById('edit-fakultas').addEventListener('change', function() {
                    const fakultas = this.value;
                    const prodiSelect = document.getElementById('edit-prodi');
                    prodiSelect.innerHTML = '<option value="">Pilih Prodi</option>';
                    if (prodiOptions[fakultas]) {
                        prodiOptions[fakultas].forEach(function(prodi) {
                            const option = document.createElement('option');
                            option.value = prodi;
                            option.text = prodi;
                            prodiSelect.appendChild(option);
                        });
                    }
                });
            </script>
            <!--yg ini buat edit-->
            <div class="modal fade" id="edit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Edit data mahasiswa</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="helper/update.php" method="POST">
                            <div class="modal-body">
                                <div>
                                    <input type="hidden" id="edit-id" name="id" value="">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="edit-nama"
                                        placeholder="Masukkan nama" name="nama_mahasiswa">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlTextarea1" class="form-label">NIM</label>
                                    <input type="text" class="form-control" id="edit-nim"
                                        placeholder="Masukkan NIM" name="nim">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlTextarea1" class="form-label">Jenis Kelamin</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" id="edit-jk-l" name="jk" value="Laki-laki">
                                        <label for="edit-jk-l">Laki-laki</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" id="edit-jk-p" name="jk" value="Perempuan">
                                        <label for="edit-jk-p">Perempuan</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlTextarea1" class="form-label">Fakultas</label>
                                    <select class="form-select" id="edit-fakultas" name="fakultas" required>
                                        <option value="">Pilih Fakultas</option>
                                        <option value="Fakultas Ilmu dan Teknologi Kebumian (FITB)">Fakultas Ilmu dan Teknologi Kebumian (FITB)</option>
                                        <option value="Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA)">Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA)</option>
                                        <option value="Fakultas Seni Rupa dan Desain (FSRD)">Fakultas Seni Rupa dan Desain (FSRD)</option>
                                        <option value="Fakultas Teknik Mesin dan Dirgantara (FTMD)">Fakultas Teknik Mesin dan Dirgantara (FTMD)</option>
                                        <option value="Fakultas Teknik Pertambangan dan Perminyakan (FTTM)">Fakultas Teknik Pertambangan dan Perminyakan (FTTM)</option>
                                        <option value="Fakultas Teknik Sipil dan Lingkungan (FTSL)">Fakultas Teknik Sipil dan Lingkungan (FTSL)</option>
                                        <option value="Fakultas Teknologi Industri (FTI)">Fakultas Teknologi Industri (FTI)</option>
                                        <option value="Sekolah Arsitektur, Perencanaan dan Pengembangan Kebijakan (SAPPK)">Sekolah Arsitektur, Perencanaan dan Pengembangan Kebijakan (SAPPK)</option>
                                        <option value="Sekolah Bisnis dan Manajemen (SBM)">Sekolah Bisnis dan Manajemen (SBM)</option>
                                        <option value="Sekolah Farmasi (SF)">Sekolah Farmasi (SF)</option>
                                        <option value="Sekolah Ilmu dan Teknologi Hayati (SITH)">Sekolah Ilmu dan Teknologi Hayati (SITH)</option>
                                        <option value="Sekolah Teknik Elektro dan Informatika (STEI)">Sekolah Teknik Elektro dan Informatika (STEI)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlTextarea1" class="form-label">Prodi</label>
                                    <select class="form-select" id="edit-prodi" name="prodi" required>
                                        <option value="">Pilih Prodi</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-check d-flex justify-content-center ">
                                <input class="form-check-input" type="checkbox" value="" id="checkDefault" required>
                                <label class="form-check-label" for="checkDefault">
                                    Saya menyatakan data yang dimasukan sudah benar
                                </label>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div>
        <!-- kalo ini buat ngapous-->
        <div class="modal fade" id="hapus" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Data</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="helper/delete_mahasiswa.php" method="POST">
                        <input type="hidden" name="id" id="hapus-id">
                        <div class="modal-body">
                            <p>Apakah anda yakin menghapus data ini?</p>
                            <p>Data yang dihapus tidak dapat dikembalikan!</p>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" value="" id="checkDefault" required>
                                <label class="form-check-label" for="checkDefault">
                                    Saya yakin menghapus data ini
                                </label>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Hapus Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous">
    </script>
    <!--skrip edit-->
    <script>
        document.querySelectorAll('.editBtn').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('edit-id').value = this.dataset.id;
                document.getElementById('edit-nama').value = this.dataset.nama_mahasiswa;
                document.getElementById('edit-nim').value = this.dataset.nim;
                const fakultas = this.dataset.fakultas;
                document.getElementById('edit-fakultas').value = fakultas;
                const prodiSelect = document.getElementById('edit-prodi');
                prodiSelect.innerHTML = '<option value="">Pilih Prodi</option>';
                if (prodiOptions[fakultas]) {
                    prodiOptions[fakultas].forEach(function(prodi) {
                        const option = document.createElement('option');
                        option.value = prodi;
                        option.text = prodi;
                        prodiSelect.appendChild(option);
                    });
                }
                prodiSelect.value = this.dataset.prodi;
                if (this.dataset.jk === "Laki-laki") {
                    document.getElementById('edit-jk-l').checked = true;
                } else {
                    document.getElementById('edit-jk-p').checked = true;
                }
            });
        });
    </script>
    <!--skrip apus-->
    <script>
        document.querySelectorAll('.hapusBtn').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('hapus-id').value = this.dataset.id;
            });
        });
    </script>

</body>

</html>