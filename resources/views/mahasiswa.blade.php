@include('header', ['title' => 'Mahasiswa'])

<div class="container mt-2">
    <div class="row">
        <div class="col">
            <h1>TABEL MAHASIGMA</h1>
        </div>
    </div>
</div>
<div class="container mt-4">
    <div class="row">
        <div class="col">
            <table class="table table-striped">
                <tr class="table-primary">
                    <td>No</td>
                    <td>NIM</td>
                    <td>Nama</td>
                    <td>Prodi</td>
                    <td>Kelas</td>
                    <td>Aksi</td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>2405181080</td>
                    <td>Muhammad Dimas Rafli</td>
                    <td>Teknologi Rekayasa Perangkat Lunak</td>
                    <td>E</td>
                    <td>
                        <a href="#"><span class="badge rounded-pill text-bg-warning">Edit</span></a>
                        <a href="#"><span class="badge rounded-pill text-bg-danger">Hapus</span></a>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>230101002</td>
                    <td>Siti Aminah</td>
                    <td>Sistem Informasi</td>
                    <td>B</td>
                    <td>
                        <a href="#"><span class="badge rounded-pill text-bg-warning">Edit</span></a>
                        <a href="#"><span class="badge rounded-pill text-bg-danger">Hapus</span></a>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>230101003</td>
                    <td>Bambang Pamungkas</td>
                    <td>Manajemen Informatika</td>
                    <td>C</td>
                    <td>
                        <a href="#"><span class="badge rounded-pill text-bg-warning">Edit</span></a>
                        <a href="#"><span class="badge rounded-pill text-bg-danger">Hapus</span></a>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>230101004</td>
                    <td>Dewi Lestari</td>
                    <td>Ilmu Komputer</td>
                    <td>D</td>
                    <td>
                        <a href="#"><span class="badge rounded-pill text-bg-warning">Edit</span></a>
                        <a href="#"><span class="badge rounded-pill text-bg-danger">Hapus</span></a>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>230101005</td>
                    <td>Eko Prasetyo</td>
                    <td>Teknik Komputer</td>
                    <td>E</td>
                    <td>
                        <a href="#"><span class="badge rounded-pill text-bg-warning">Edit</span></a>
                        <a href="#"><span class="badge rounded-pill text-bg-danger">Hapus</span></a>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>

@include('footer', ['title' => 'Mahasiswa'])
