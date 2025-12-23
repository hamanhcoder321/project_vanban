<?php
require_once 'config/database.php';

$keyword = $_GET['keyword'] ?? ''; // keyword từ url nếu chưa nhập rỗg
$keyword = trim($keyword);

if ($keyword !== '') { // nêu nhâp thì tìm kiếm
    $sql = "
        SELECT * FROM document
        WHERE doc_number LIKE ?
           OR title LIKE ?
    "; // tìm kiếm theo docnumb hoặc title
    $stmt = mysqli_prepare($conn, $sql); // ktra dữ lijeu chống injection 
    $search = "%$keyword%"; // keyword vị trí có 2 tham số 
    mysqli_stmt_bind_param($stmt, "ss", $search, $search);
} else {
    $sql = "SELECT * FROM document";
    $stmt = mysqli_prepare($conn, $sql); // nếu ko serch thì lấy toàn bộ
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
