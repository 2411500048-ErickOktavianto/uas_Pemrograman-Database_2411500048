<?php
//proteksi agar file tidak dapat diakses langsung
if(!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $merek = $_POST['merek']; 
    $ukuran = $_POST['ukuran']; 
    $stok = $_POST['stok']; 
    // Cover Section
    $cover_name = null;
    if(!empty($_FILES['cover']['name'])){
        $target_dir = "uploads/baju/";
        $file_name = time() . "_" . basename($_FILES['cover']['name']); // add name biar tidak bentrok
        $target_file = $target_dir . $file_name;

        // proses upload
        if(move_uploaded_file($_FILES['cover']['tmp_name'], $target_file)){
            $cover_name = $file_name;
        }
    }

    // database upload 
    $sql = "INSERT INTO baju (merek, ukuran, stok, cover_baju) VALUES (?, ?, ?, ?)";

    if($stmt = $mysqli->prepare($sql)){
        $stmt->bind_param("ssis", $merek, $ukuran, $stok, $cover_name);

        if($stmt->execute()){
            $id_baju = $stmt->insert_id;
            // proses kategori
            if(!empty($_POST['kategori'])){
                foreach($_POST['kategori'] as $id_kategori){
                    $mysqli->query("INSERT INTO kategori_baju (id_baju, id_kategori) VALUES ($id_baju, $id_kategori)");
                }
            }

            $pesan = "Baju Berhasil Ditambahkan";
        } else {
            $pesan_error = "Baju Gagal Ditambahkan";
        }
        $stmt->close();
    }
}

?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tambah Baju</li>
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
          <input type="text" class="form-control" id="merek" name="merek" placeholder="Merek baju" required>
        </div>

        <!-- Katergori Section -->
        <div class="mb-3">
            <label for="kategori" class="form-label">Pilih Kategori Baju</label><br>
            <?php

                $sql_kategori = "SELECT * FROM kategori2 ORDER BY nama_kategori ASC";
                $result_kategori = $mysqli->query($sql_kategori);

            ?>

            <?php while($kat = $result_kategori->fetch_assoc()) : ?>
            <label for="" class="me-3">

                <input type="checkbox" name="kategori[]" value="<?php echo $kat['id_kategori'] ?>"><?php echo $kat['nama_kategori']?></input> 
                
            </label>
            <?php endwhile; $mysqli->close(); ?>
        </div>
        <!-- End OF Kategori -->
        <div class="mb-3">
          <label for="ukuran" class="form-label">Ukuran Baju</label>
          <select class="form-control" id="ukuran" name="ukuran" required>
            <option value="">Pilih Ukuran</option>
            <option value="S">S</option>
            <option value="M">M</option>
            <option value="L">L</option>
            <option value="XL">XL</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="stok" class="form-label">Stok</label>
          <input type="text" class="form-control" id="stok" name="stok" placeholder="Stok baju" required>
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
