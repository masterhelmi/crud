<?php

    $db_host = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "232101150_helmiputraramdhani_ti23a";
    

    $connect = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

    if(!$connect){
        echo "koneksi gagal". mysqli_connect_error();
    }