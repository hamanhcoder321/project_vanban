<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống quản lý văn bản</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- wrapper chứa toàn bộ trang, dùng flexbox để chia sidebar và ndung -->
    <div class="wrapper">

        <!-- Sidebar btrái -->
        <aside class="sidebar">
            
            <ul class="menu-list">
                <li class="active"><a href="index.php">Trang chủ</a></li>
            </ul>
        </aside>

        <div class="main-content-area">
            <header class="top-header">
                <div class="breadcrumb">Trang Chủ / Văn Bản</div>
                <div class="logo">ManhCoder.vn</div>
            </header>

            <!-- Vùng chứa nội idex (filter, table) -->
            <div class="content-body">
                <!-- Nội dung chính của trang từ index.php -->