<?php


$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_baju';

$mysqli = new mysqli ($db_host, $db_user, $db_pass, $db_name);

if($mysqli->connect_error){
    die("Koneksi Gagal... : ". $mysqli->connect_error);
}


?>