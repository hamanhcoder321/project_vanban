<?php
require_once 'config/database.php';
require_once 'search.php';

?>

<?php include './includes/header.php'; ?>

<!-- Ndung hithị trong phần content-body -->
<div class="container">

    <!-- bảng dữ liệu -->
    <div class="table-section">
        <div class="table-header-info">
            <h2>Văn bản</h2>
            <form method="get" class="search-form">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="text" name="keyword" placeholder="Tìm kiếm theo số/tiêu đề"
                        class="search-input" value="<?= $_GET['keyword'] ?? '' ?>">
                </div>
                <button type="submit" class="btn-search">Tìm</button>
            </form>

            <a href="create.php" class="btn-add">Thêm Văn Bản</a>
        </div>

        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Số công văn</th>
                    <th>Tên văn bản</th>
                    <th>Phòng ban</th>
                    <th>Ngày ban hành</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>

                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['doc_number'] ?></td>
                            <td><?= $row['title'] ?></td>
                            <td><?= $row['department'] ?></td>
                            <td><?= date('d/m/Y', strtotime($row['created_date'])) ?></td>
                            <td>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit"><i
                                        class="fa-solid fa-pen-to-square"></i></a>
                                <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete"
                                    onclick="return confirm('Bạn có chắc muốn xóa?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">Không có dữ liệu</td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>

        <div class="pagination">
            Trang 1/1
            <button><i class="fa-solid fa-arrow-left"></i></button>
            <button>1</button>
            <button><i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>

    <?php mysqli_close($conn); ?>


</div>

<?php include './includes/footer.php'; ?>