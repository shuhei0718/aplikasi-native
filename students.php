<?php
include "config/koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM student");
?>

<h2>Data Siswa</h2>
<a href="add_students.php">Tambah Siswa</a>

<table border="1">
<tr>
    <th>NIS</th>
    <th>Nama</th>
    <th>Kelas</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['nis']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['class']; ?></td>
</tr>
<?php } ?>
</table>
