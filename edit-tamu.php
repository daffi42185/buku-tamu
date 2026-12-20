<?php
require 'function.php';

// Pastikan ada 'id' di URL
if (isset($_GET['id'])) {
    $id_tamu = $_GET['id'];
    // Jangan gunakan [0] langsung di akhir query
    $hasil_query = query("SELECT * FROM buku_tamu WHERE id_tamu = '$id_tamu'");

    // Cek apakah data berhasil ditemukan (jumlah datanya lebih dari 0)
    if (count($hasil_query) > 0) {
        // Jika ada, baru masukkan data urutan pertama ke variabel $data
        $data = $hasil_query[0];
    } else {
        // Jika tidak ada data dengan ID tersebut, kembalikan ke halaman tabel
        header("Location: buku-tamu.php");
        exit;
    }
} else {
    // Jika mengakses halaman tanpa ID, kembalikan ke halaman tabel
    header("Location: buku-tamu.php");
    exit;
}

// Baru panggil header HTML di bawahnya
include_once('templates/header.php');
?>

<!-- Begin Page Content -->
<div class="container-fluid">

     <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data Tamu</h1>

    <?php
        if (isset($_POST['simpan'])){
            if(ubah_tamu($_POST) > 0) {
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
    <!--Konten Edit Data Tamu-->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6>Data Tamu</h6>
        </div>
    <div class="card-body">
        <form method="post" action="" enctype="multipart/form-data">
            <input type="hidden" name="id_tamu" id="id_tamu" value="<?= $id_tamu?>">
            <input type="hidden" name="gambarLama" id="gaambarLama" value="<?= $data['gambar']?>">
            <div class="form-group row">
                <label for="nama_tamu" class="col-sm-3 col-form-label">Nama Tamu</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" id="nama_tamu" name="nama_tamu" value="<?= $data['nama_tamu'] ?>">
                </div>
            </div>
            <div class="form-group row">
                <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
                <div class="col-sm-8">
                    <textarea class="form-control" id="alamat" name="alamat"><?= $data['alamat'] ?></textarea>
                </div>
            </div>
            <div class="form-group row">
                <label for="no_hp" class="col-sm-3 col-form-label">No. Telepon</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" id="no_hp" name="no_hp"  value="<?= $data['no_hp'] ?>">
                </div>
            </div>
            <div class="form-group row">
                <label for="bertemu" class="col-sm-3 col-form-label">Bertemu dg.</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" id="bertemu" name="bertemu"  value="<?= $data['bertemu'] ?>">
                </div>
            </div>
            <div class="form-group row">
                <label for="kepentingan" class="col-sm-3 col-form-label">Kepentingan</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" id="kepentingan" name="kepentingan"  value="<?= $data['kepentingan'] ?>">
                </div>
            </div>
            <div class="form-group row">
               <label for="gambar" class=" col-sm-3 col-form-label">Gambar Foto</label>     
               <div class="custom-file col-sm-8">
                    <img src="assets/upload_gambar/<?= $data['gambar'] ?>" alt="" width="30%">
                    <input type="file" class="custom-file-input" id="gambar" name="gambar">
                    <label class="custom-file-label" for="gambar">Pilih file</label>
                </div>   
            </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        </div>
        </form>
    </div>


</div>
<!-- /.container-fluid -->

<?php
include_once('templates/footer.php')
?>

