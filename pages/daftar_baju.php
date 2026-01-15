<?php
//proteksi agar file tidak dapat diakses langsung
if(!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}

$sql = "SELECT * FROM baju ORDER BY id_baju DESC";
$result = $mysqli->query($sql);
if(!$result){
    die("Querry Error: ". $mysqli->error);
}

$kategori_per_baju = []; // array banyak 
$sql_kategori = "SELECT bj.id_baju, kb.nama_kategori FROM kategori_baju bj JOIN kategori2 kb ON bj.id_kategori = kb.id_kategori";

$result_kategori = $mysqli->query($sql_kategori);

if($result_kategori){
    while ($row = $result_kategori->fetch_assoc()){
        $kategori_per_baju[$row['id_baju']][] = $row['nama_kategori'];
    }
}

?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Baju</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Daftar Baju</li>
    </ol>
    <div class="card mb-4">
        <div class="card-body">
            <a href="index.php?hal=tambah_baju" class="btn btn-primary mb-3">Tambah Baju</a>
            <table class="table table-striped table-bordered">
                <thead class= "table-dark">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Merek</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Ukuran</th>
                    <th scope="col">Stok</th>
                    <th scope="col">Aksi</th>
                </tr>
                </thead>
                <tbody>
                    <!-- perulangan -->
                    <?php $no = 1 ?>
                    <?php while ($row = $result->fetch_assoc()) : ?>
                        <tr>
                            <td><?php echo $no ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if(!empty($row['cover_baju'])) : ?>

                                    <img src="uploads/baju/<?php echo $row['cover_baju'] ?>" alt="Cover Baju" width="50" height="70" style="object-fit: cover; border-radius: 5px; margin-right: 10px">
                                   <?php else :  ?>
                                        <div style="width: 50px; height: 70px; background: #ddd; border-radius: 5px; margin-right: 10px; display:flex; align-items-center; justify-content: center; color: #999;">No <br> Cover</div>
                                    <?php endif ?>
                                    <div>
                                        <?php echo $row['merek'] ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php 
                                if(isset($kategori_per_baju[$row['id_baju']])){
                                    echo implode(', ', $kategori_per_baju[$row['id_baju']]);
                                }else{
                                    echo "<em>tidak ada kategori</em>";
                                }
                                
                                
                                ?>
                            </td>
                            <td><?php echo $row['ukuran'] ?></td>
                            <td><?php echo $row['stok'] ?></td>
                            <td><a href=" index.php?hal=ubah_baju&id=<?php echo urlencode($row['id_baju']); ?>" class="btn btn-warning btn-sm">ubah</a></td>
                        </tr>
                        <?php $no++ ?>
                        <?php endwhile; $mysqli->close(); ?>
                </tbody>
            </table> 
        </div>
    </div>
</div>
