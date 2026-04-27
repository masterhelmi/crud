<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>mahasiswa</title>
    <style>
    </style>
</head>
<body>
    <h1>data</h1>
    <a href="form_universitas.php"><button>tambah</button></a>
    <table border=1 cellpadding = "10" cellspacing = "0">
        <tr>
           
            <th>ID_nilai</th>
            <th>nim</th>
            <th>nilai</th>
            <th>sks</th>
            

        </tr>

        <?php
            include('koneksi_universitas.php');
            $query = mysqli_query($connect, "SELECT ID_nilai, nim, nilai, sks from nilai inner join matakuliah on nilai.Kode_mk = matakuliah.Kode_mk");
            while($row = mysqli_fetch_array($query)) {
        ?>

        <tr>
            <td><?php echo $row['ID_nilai'] ?></td>
            <td><?php echo $row['nim'] ?></td>
            <td><?php echo $row['nilai'] ?></td>
            <td><?php echo $row['sks'] ?></td>
            
        </tr>
        <?php } ?>
    </table>
</body>
</html>

