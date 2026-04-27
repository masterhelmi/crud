<?php

    $db_host = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "mahasiswa";

    $connect = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

    if(!$connect){
        echo "koneksi gagal";
    } 