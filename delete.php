<?php
$conn = mysqli_connect("127.0.0.1", "root", "", "documents");

$id = $_GET['id'];

$sql = "DELETE FROM document WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    // xóa thành công
    header("Location: index.php");
    exit;
} else {
    // xóa lỗi
    die("xóa thất bại: " . mysqli_connect_error());
}
