<?php

include("koneksi_jurusan.php");

$nmjurusan = $_POST['nmjurusan'];
$nmfakultas = $_POST['nmfakultas'];

if (empty($nmjurusan) || empty($nmfakultas)) {
    echo "tolong masukan data woyy!!!";
    header("Location: formjurusan.php");
    exit();
} else {
    $query = mysqli_query($connect, "insert into jurusan (nama_jurusan, fakultas) values ('$nmjurusan', '$nmfakultas')");
}

if($query){
    echo "data berhasil disimpan";
    header("location: listdata_jurusan.php");
} else {
    echo "data gagal disimpan";
}
