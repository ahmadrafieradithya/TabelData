<?php
include 'koneksi.php';

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM students WHERE id = $id");
$siswa = $result->fetch_assoc();

if (!$siswa) {
    echo "Data tidak ditemukan";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $conn->real_escape_string($_POST['nama']);
    $jekel = $_POST['jekel'];
    $tanggalLahir = $_POST['tanggalLahir'];

    $sql = "UPDATE students SET nama='$nama', jekel='$jekel', tanggalLahir='$tanggalLahir' WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>
</head>
<body>
    <h2>Edit Siswa</h2>
    <form method="post" action="">
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($siswa['nama']) ?>" required><br><br>

        <label>Jenis Kelamin:</label><br>
        <select name="jekel" required>
            <option value="L" <?= $siswa['jekel'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
            <option value="P" <?= $siswa['jekel'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
        </select><br><br>

        <label>Tanggal Lahir:</label><br>
        <input type="date" name="tanggalLahir" value="<?= $siswa['tanggalLahir'] ?>" required><br><br>

        <button type="submit">Update</button>
    </form>
    <a href="index.php">Kembali</a>
</body>
</html>
