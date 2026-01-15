<?php

session_start();

require "../includes/config.php";

function response($status, $message, $data = null) {
        echo json_encode([
            'status' => $status,
            'message' => $message,
            'data' => $data
        ]);
    // echo json_encode($response);
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'GET') {
    response('error', 'GUNAKAN METHOD GET!');
}

$result = $mysqli->query("SELECT id_baju, merek, ukuran, stok, cover_baju FROM baju ORDER BY id_baju DESC");

// if(isset($_GET['id'])){
//     $id = intval($_GET['id']);  
//     $stmt = $mysqli->prepare("SELECT * FROM baju WHERE id_baju = ?");
//     $stmt->bind_param("i", $id);
//     $stmt->execute();
//     $baju = $stmt->get_result()->fetch_assoc();

//     if(!$baju){
//         response('error', 'Baju tidak ditemukan');
//     }
//     $stmt2 = $mysqli->prepare("SELECT k.nama_kategori FROM baju_kategori bk JOIN kategori k ON bk.id_kategori = k.id_kategori WHERE bk.id_baju = ?");
//     $stmt2->bind_param("i", $id);
//     $stmt2->execute();

//     $kategori = [];
//     $stmt2->bind_result($nama);

//     while($stmt2->fetch()){
//         $kategori[] = $nama;
//     }

//     $data = [
//         "id_baju" => $baju['id_baju'],
//         "merek" => $baju['merek'],
//         "ukuran" => $baju['ukuran'],
//         "stok" => $baju['stok'],
//         "cover" =>  "http://localhost/Tugas%20UTS_Admin_Perpustakaan_2411500048//uploads/baju/" . $baju['cover_baju']
//     ];
//     response('success', 'Detail buku ditemukan', $data);
// }

$daftar = [];
while($baju = $result->fetch_assoc()) {
    $daftar[] = [
        "id_baju" => $baju['id_baju'],
        "merek" => $baju['merek'],
        "ukuran" => $baju['ukuran'],
        "stok" => $baju['stok'],
        "cover" =>  "http://192.168.1.7/UAS_PAKREZKY//uploads/baju/" . $baju['cover_baju']
    ];
}

response('success', 'Daftar baju ditemukan', $daftar);


?>