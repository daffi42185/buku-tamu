<?php
require 'function.php';

// Pastikan ada 'id' di URL
if (isset($_GET['id'])) {
    $id_user = $_GET['id'];
    // Jangan gunakan [0] langsung di akhir query
    $hasil_query = query("SELECT * FROM users WHERE id_user = '$id_user'");

    // Cek apakah data berhasil ditemukan (jumlah datanya lebih dari 0)
    if (count($hasil_query) > 0) {
        // Jika ada, baru masukkan data urutan pertama ke variabel $data
        $data = $hasil_query[0];
    } else {
        // Jika tidak ada data dengan ID tersebut, kembalikan ke halaman tabel
        header("Location: users.php");
        exit;
    }
} else {
    // Jika mengakses halaman tanpa ID, kembalikan ke halaman tabel
    header("Location: users.php");
    exit;
}

// Baru panggil header HTML di bawahnya
include_once('templates/header.php');
?>

<!-- Begin Page Content -->
<div class="container-fluid">

     <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data User</h1>

    <?php
        if (isset($_POST['simpan'])){
            if(ubah_user($_POST) > 0) {
        ?>
                <div class="alert alert-success" role="alert">
                    Data Berhasil Diubah!
                </div>
            <?php
            } else {
            ?>
                <div class="alert alert-danger" role="alert">
                    Data Gagal diubah!!
                </div>
    <?php
            }
        }
    ?>
    <!--Konten Edit Data User-->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6>Data User</h6>
        </div>
    <div class="card-body">
        <form method="post" action="">
            <input type="hidden" name="id_user" id="id_user" value="<?= $id_user?>">
            <div class="form-group row">
                <label for="username" class="col-sm-3 col-form-label">Username</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" id="username" name="username" value="<?= $data['username'] ?>">
                </div>
            </div>
            <div class="form-group row">
                <label for="user_role" class="col-sm-3 col-form-label">User Role</label>
                <div class="col-sm-8">
                    <select class="form-control" id="user_role" name="user_role">
                        <option values="admin" <?= $data['user_role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                        <option values="operator" <?= $data['user_role'] == 'operator' ? 'selected' : ''; ?>>Operator</option>
                    </select>
                </div>
            </div>
            <div class="form-group row">
                <label for="" class="col-sm-3 col-form-label"></label>
                <div class="col-sm-8 d-flex justify-content-end"">
                    <div>
                    <a type="button" class="btn btn-danger btn-icon-split" href="users.php">
                        <span class="icon text-white-50">
                            <i class="fas fa=chevron-left"></i>
                        </span>
                        <span class="text">Kembali</span>
                    </a>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </div>
    </div>
    </form>
    </div>
</div>
<!-- /.container-fluid -->

<?php
include_once('templates/footer.php')
?>

