<?php

include("koneksi_universitas.php");

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$prodi = $_POST['prodi'];
$angkatan = $_POST['angkatan'];



if (empty($nim) || empty($nama)) {
    echo "tolong masukan data woyy!!!";
    header("Location: form_universitas.php");
    exit();
} elseif (empty($nim) || empty($prodi)) {
    header("Location: form_universitas.php");
    exit();
} elseif (empty($nim) || empty($angkatan)) {
    header("Location: form_universitas.php");
    exit();
} elseif (empty($nama) || empty($prodi)) {
    header("Location: form_universitas.php");
    exit();
} elseif (empty($nama) || empty($angkatan)) {
    header("Location: form_universitas.php");
    exit();
} elseif (empty($prodi) || empty($angkatan)) {
    header("Location: form_universitas.php");
    exit();
}else {
    $query = mysqli_query($connect, "insert into mahasiswa (nim, nama, prodi, angkatan) values ('$nim', '$nama', '$prodi', '$angkatan')");

}

if($query){
    echo "data berhasil disimpan";
    header("location: listdata_universitas.php");
} else {
    echo "data gagal disimpan";
}
