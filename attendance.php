<?php
include "config/koneksi.php";

$data = mysqli_query($conn, "
SELECT attendance.*, students.name 
FROM attendance
JOIN students ON attendance.student_id = students.id
");
?>

<h2>Absensi</h2>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Tanggal</th>
    <th>Status</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['name']; ?></td>
    <td><?= $row['date']; ?></td>
    <td><?= $row['status']; ?></td>
</tr>
<?php } ?>
</table>
