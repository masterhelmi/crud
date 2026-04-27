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
    <h1>List data Mahasiswa</h1>
    <table border=1 cellpadding = "10" cellspacing = "0">
        <tr>
            <th>ID_nilai</th>
            <th>nim</th>
            <th>Kode_mk</th>
            <th>nilai</th>
            <th>Kode_mk</th>
            <th>nama_mk</th>
            <th>sks</th>
        </tr>

        <?php
            include('koneksi_mahasiswa.php');
            $query = mysqli_query($connect, "SELECT * FROM nilai inner join matakuliah on matakuliah.Kode_mk = nilai.Kode_mk ");
            while($row = mysqli_fetch_array($query)) {
        ?>

        <tr>
            
            <td><?php echo $row['ID_nilai'] ?></td>
            <td><?php echo $row['nim'] ?></td>
            <td><?php echo $row['Kode_mk'] ?></td>
            <td><?php echo $row['nilai'] ?></td>
            <td><?php echo $row['Kode_mk'] ?></td>
            <td><?php echo $row['nama_mk'] ?></td>
            <td><?php echo $row['sks'] ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

