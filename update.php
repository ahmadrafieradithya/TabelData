<?php include "config.php"; ?>

<?php
$id = $_GET['id'];
$result = mysqli_query($koneksi, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    $name   = $_POST['name'];
    $gender = $_POST['gender'];
    $tgl    = $_POST['tanggalLahir'];

    $query = "UPDATE students SET name='$name', gender='$gender', tanggalLahir='$tgl' WHERE id=$id";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
}
?>

<form method="POST">
    Nama: <input type="text" name="name" value="<?= $row['name']; ?>"><br>
    Gender:
    <select name="gender">
        <option value="Laki-laki" <?= $row['gender']=="Laki-laki"?"selected":""; ?>>Laki-laki</option>
        <option value="Perempuan" <?= $row['gender']=="Perempuan"?"selected":""; ?>>Perempuan</option>
    </select><br>
    Tanggal Lahir: <input type="date" name="tanggalLahir" value="<?= $row['tanggalLahir']; ?>"><br>
    <button type="submit" name="submit">Update</button>
</form>
