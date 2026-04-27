<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>nilai akhir mahasiswa</title>
    <style>
        
    </style>
</head>
<body>
    <h1>tabel nilai akhir mahasiswa</h1>
    <a href=""><button>tambah</button></a>
    <table border=1 cellpadding = "10" cellspacing = "0">
        <tr>
           
            <th>no</th>
            <th>nim</th>
            <th>nama mahasiswa</th>
            <th>nama mata kuliah</th>
            <th>nilai absensi</th>
            <th>nilai tugas</th>
            <th>nilai uts</th>
            <th>nilai uas</th>
            <th>nilai akhir</th>
            <th>grade</th>
            <th>keterangan</th>


        </tr>

        <?php
            include('koneksi_nilaiakhir.php');
            $no = 1;
            
            $query = mysqli_query($connect, "SELECT * from nilai");
            while($row = mysqli_fetch_array($query)) {
            
        ?>

        <tr>
            
            <td><?php echo $no++ ?></td>
            <td><?php echo $row['nim'] ?></td>
            <td><?php echo $row['nama_mahasiswa'] ?></td>
            <td><?php echo $row['nama_mata_kuliah'] ?></td>
            <td><?php echo $row['nilai_absensi'] ?></td>
            <td><?php echo $row['nilai_tugas'] ?></td>
            <td><?php echo $row['nilai_uts'] ?></td>
            <td><?php echo $row['nilai_uas'] ?></td>
            

            

            
        </tr>
        <?php } ?>
    </table>
</body>
</html>

