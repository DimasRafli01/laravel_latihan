@include('header', ['title' => 'Mahasiswa'])

<div class="container mt-2">
    <div class="row">
        <div class="col">
            <h1>TABEL DOSEN</h1>
        </div>
    </div>
</div>
<div class="container mt-4">
    <div class="row">
        <div class="col">
            <table class="table table-striped">
                <tr class="table-primary">
                    <td>No</td>
                    <td>NIP</td>
                    <td>Nama</td>
                    <td>No Hp</td>
                    <td>Aksi</td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>24607612</td>
                    <td>Dr. Muhammad Dimas Rafli</td>
                    <td>081234567890</td>
                    <td>
                        <a href="#"><span class="badge rounded-pill text-bg-warning">Edit</span></a>
                        <a href="#"><span class="badge rounded-pill text-bg-danger">Hapus</span></a>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>24607613</td>
                    <td>Siti Aminah, M.Kom.</td>
                    <td>081234567891</td>
                    <td>
                        <a href="#"><span class="badge rounded-pill text-bg-warning">Edit</span></a>
                        <a href="#"><span class="badge rounded-pill text-bg-danger">Hapus</span></a>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>24607614</td>
                    <td>Bambang Pamungkas, S.T.</td>
                    <td>081234567892</td>
                    <td>
                        <a href="#"><span class="badge rounded-pill text-bg-warning">Edit</span></a>
                        <a href="#"><span class="badge rounded-pill text-bg-danger">Hapus</span></a>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>24607615</td>
                    <td>Dewi Lestari, M.Si.</td>
                    <td>081234567893</td>
                    <td>
                        <a href="#"><span class="badge rounded-pill text-bg-warning">Edit</span></a>
                        <a href="#"><span class="badge rounded-pill text-bg-danger">Hapus</span></a>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>24607616</td>
                    <td>Eko Prasetyo, M.T.</td>
                    <td>081234567894</td>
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
