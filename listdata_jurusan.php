<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Jurusan</title>
    <style></style>
</head>
<body>
    <h1>List data jurusan</h1>
    <a href="formjurusan.php"><button>Tambah</button></a>
    <table border=1>
        <tr>
            <th>No</th>
            <th>Nama Jurusan</th>
            <th>Fakultas</th>
            <th>aksi</th>
        </tr>

        <?php
            include('koneksi_jurusan.php');
            $no = 1;
            $query = mysqli_query($connect, "SELECT * FROM Jurusan");
            while($row = mysqli_fetch_array($query)) {
        ?>

        <tr>
            <td><?php echo $no++ ?></td>
            <td><?php echo $row['nama_jurusan'] ?></td>
            <td><?php echo $row['fakultas'] ?></td>
            <td>Edit | Delete</td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

