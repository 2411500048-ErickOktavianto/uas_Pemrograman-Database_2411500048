<?php
//proteksi agar file tidak dapat diakses langsung
if(!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}

if(isset($_GET['id']) && !empty($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM baju WHERE id_baju = ?";
    if($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("i", $id);
        if($stmt->execute()) {
            $result = $stmt->get_result();
            if($result->num_rows == 1){
                $baju =  $result->fetch_assoc();
            }else{
                echo "Data Gagal Terambil";
                exit();
            }
        }else{
            echo "Error.";
            exit();
        }
        $stmt->close();
    }
} else {
    echo "ID buku tidak boleh null";
    exit();
}


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $merek = $_POST['merek']; 
    $ukuran = $_POST['ukuran']; 
    $stok = $_POST['stok']; 
    // Cover Section
    $cover_name = $baju['cover_baju'];
    if(!empty($_FILES['cover']['name'])){
        $target_dir = "uploads/baju/";
        $file_name = time() . "_" . basename($_FILES['cover']['name']); // add name biar tidak bentrok
        $target_file = $target_dir . $file_name;

        // proses upload
        if(move_uploaded_file($_FILES['cover']['tmp_name'], $target_file)){
            $cover_name = $file_name;

            if(!empty($baju['cover_baju']) && file_exists($target_dir . $baju['cover_baju'])){
                 unlink($target_dir . $baju['cover_baju']);

            }
        }
    }

    // database upload 
    $sql = "UPDATE baju 
            SET merek = ?, ukuran = ?, stok = ?, cover_baju = ?
            WHERE id_baju = ?";

    if($stmt = $mysqli->prepare($sql)){
        $stmt->bind_param("ssisi", $merek, $ukuran, $stok, $cover_name, $id);  
        if($stmt->execute()){
            $sql = "DELETE FROM kategori_baju WHERE id_baju = $id";
            $mysqli->query($sql);

            if(!empty($_POST['kategori'])) {
                $stmt_kat = $mysqli->prepare("INSERT INTO kategori_baju (id_baju, id_kategori) VALUES (?,?)");
                foreach ($_POST['kategori'] as $id_kategori){
                    $stmt_kat->bind_param('ii', $id, $id_kategori);
                    $stmt_kat->execute();
                }
                $stmt_kat->close();
            }
            $pesan = "Data Berhasil Diubah";

            // refresh data untuk preview

            $result_buku = $mysqli->query("SELECT * FROM baju WHERE id_baju = $id");
            $baju = $result_buku->fetch_assoc();
        }else{
            $pesan_error = "Data Gagal Diubah";
        }
    $stmt->close();
    }else{
        $pesan_error = "Kesalahan dalam query update";
    }

}

?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Ubah Baju</li>
    </ol>
    <?php if(!empty($pesan)) : ?>
    <div class="alert alert-success" role="alert">
        <?php echo $pesan ?>
    </div>
    <?php endif ?>

    <?php if(!empty($pesan_error)) : ?>
    <div class="alert alert-danger" role="alert">
        <?php echo $pesan_error  ?>
    </div>
    <?php endif ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label for="merek" class="form-label">Merek Baju</label>
          <input type="text" class="form-control" id="merek" name="merek" value="<?php echo $baju['merek']?>" placeholder="Merek baju" required>
        </div>

        <!-- Katergori Section -->
        <div class="mb-3">
            <label for="kategori" class="form-label">Pilih Kategori Baju</label><br>
            <?php 
                $sql = "SELECT * FROM kategori2 ORDER BY nama_kategori ASC";
                $result_kategori = $mysqli->query($sql);
                
                $kategori_baju = [];

                $sql_kategori = "SELECT id_kategori FROM kategori_baju WHERE id_baju = ?";
                if($stmt_kategori = $mysqli->prepare($sql_kategori)){
                    $stmt_kategori->bind_param("i", $id);
                    $stmt_kategori->execute();
                    $result_buku_kategori = $stmt_kategori->get_result();
                    while($row_kategori = $result_buku_kategori->fetch_assoc()) {
                        $kategori_buku[] = $row_kategori['id_kategori'];
                    }
                    $stmt_kategori->close();
                }
            ?>

            <?php while($kat = $result_kategori->fetch_assoc()) : ?>
                <label for="" class="me-3">
                    <input type="checkbox" name="kategori[]" value="<?php echo $kat['id_kategori']?>" <?php echo in_array($kat['id_kategori'], $kategori_buku) ? 'checked' : ""; ?>>
                    <?php echo $kat['nama_kategori'] ?>
                </label>
            <?php endwhile ?>
        </div>
        <!-- End OF Kategori -->
        <div class="mb-3">
          <label for="ukuran" class="form-label">Ukuran Baju</label>
          <select class="form-control" id="ukuran" name="ukuran" required>
            <option value="<?php echo $baju['ukuran'];?>"selected disabled>Ukuran Sekarang = <?php echo $baju['ukuran'];?> Klik Untuk Ubah</option>
            <option value="S">S</option>
            <option value="M">M</option>
            <option value="L">L</option>
            <option value="XL">XL</option>
          </select>
        </div>
        <div class="col mb-3">
            <label for="stok" class="form-label">Stok baju</label>
            <input type="number" class="form-control" id="stok" name="stok" value="<?php echo $baju['stok']?>" placeholder="Stok baju" required>
        </div>
        <div class="col mb-3">
            <img src="uploads/baju/<?php echo $baju['cover_baju']?>" width="100" height="140" alt="Cover Baju">
        </div>
        <div class="col mb-4">
            <label for="cover" class="form-label">Upload Cover</label>
            <input type="file" class="form-control" id="cover" name="cover">
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php?hal=daftar_baju" class="btn btn-danger">Kembali</a>
        </div>
            </form>
        </div>
    </div>
</div>
