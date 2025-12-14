<?php
include "config/koneksi.php";

if (isset($_POST['simpan'])) {
    $nis = $_POST['nis'];
    $name = $_POST['name'];
    $class = $_POST['class'];

    mysqli_query($conn,
      "INSERT INTO student (nis, name, class)
       VALUES ('$nis','$name','$class')"
    );
    header("Location: students.php");
}
?>

<form method="post">
    NIS: <input type="text" name="nis"><br>
    Nama: <input type="text" name="name"><br>
    Kelas: <input type="text" name="class"><br>
    <button name="simpan">Simpan</button>
</form>
