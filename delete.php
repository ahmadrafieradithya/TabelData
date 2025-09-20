<?php
include 'koneksi.php';

$id = intval($_GET['id']);
$conn->query("DELETE FROM students WHERE id = $id");
header("Location: index.php");
exit;
