<?php include './includes/header.php'; ?>
<?php
$conn = mysqli_connect("127.0.0.1", "root", "", "documents");

$id = $_GET['id'] ?? 0;
$id = (int) $id; // injection url

// Lấy dliệu cũ
$sql = "SELECT * FROM document WHERE id = ?"; // lấy id 1 bàn ghi
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<p>Văn bản không tồn tại</p>"; // nếu ko có thì hiển thị ko tòn tại
    exit;
}

// cập nhật dữ liệu
if (isset($_POST['submit'])) { // gửi dlieu bawfg post
    $doc_number = $_POST['doc_number'];
    $title = $_POST['title'];
    $department = $_POST['department'];
    $created_date = $_POST['created_date']; // lấy dư liw ng dùng nhập sửa

    $sqlUpdate = "UPDATE document 
                  SET doc_number = ?, title = ?, department = ?, created_date = ? 
                  WHERE id = ?"; // cập nhật đúng cọt và bản ghi theo id ssssi 
    $stmtUpdate = mysqli_prepare($conn, $sqlUpdate);
    mysqli_stmt_bind_param(
        $stmtUpdate,
        "ssssi",
        $doc_number,
        $title,
        $department,
        $created_date,
        $id 
    ); // tham số tuyền vào ? là ssssi: strig(doc_number), string(title), string(department), string(create_date), int(id) để mysqli xử lý dư liweu khỏi bị injection 
    mysqli_stmt_execute($stmtUpdate);

    header("Location: index.php"); // cập nhaajtt xong thi vê index.php
    exit;
}
?>

<div class="table-section">
    <div class="table-header-info">
        <h2>Sửa văn bản</h2>
        <a href="index.php" class="btn-add">Quay lại</a>
    </div>

    <form action="" method="post" class="form-create">
        <div class="form-group">
            <label>Số công văn</label>
            <input type="text" name="doc_number" value="<?= htmlspecialchars($data['doc_number']) ?>" required>
        </div>

        <div class="form-group">
            <label>Tên văn bản</label>
            <input type="text" name="title" value="<?= htmlspecialchars($data['title']) ?>" required>
        </div>

        <div class="form-group">
            <label>Phòng ban</label>
            <select name="department" required>
                <option value="">Chọn phòng ban</option>
                <?php
                $departments = ['Hành chính', 'Nhân sự', 'Kế toán', 'CNTT'];
                foreach ($departments as $dep):
                    ?>
                    <option value="<?= $dep ?>" <?= $data['department'] == $dep ? 'selected' : '' ?>>
                        <?= $dep ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Ngày ban hành</label>
            <input type="date" name="created_date" value="<?= $data['created_date'] ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit" name="submit" class="btn-save">
                <i class="fa-solid fa-pen-to-square"></i> Cập nhật
            </button>
            <a href="index.php" class="btn-cancel">Hủy</a>
        </div>
    </form>
</div>

<?php include './includes/footer.php'; ?>