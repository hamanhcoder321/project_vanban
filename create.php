<?php include './includes/header.php'; ?>
<?php
$conn = mysqli_connect("127.0.0.1", "root", "", "documents");

if (isset($_POST['submit'])) {
    $doc_number = $_POST['doc_number'];
    $title = $_POST['title'];
    $department = $_POST['department'];
    $created_date = $_POST['created_date'];

    $sql = "INSERT INTO document (doc_number, title, department, created_date)
            VALUES (?, ?, ?, ?)";  // ssss cho kiểu string cho các cot bản ghi để mysqli xủ lý dlieu choogs injection 

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $doc_number, $title, $department, $created_date);
    // khai báo sss cho các cột
    mysqli_stmt_execute($stmt); // thực thi bind duw lieu

    header("Location: index.php"); // thêm xong quay vè index.php
    exit;
}
?>


<div class="table-section">
    <div class="table-header-info">
        <h2>Thêm văn bản</h2>
        <a href="index.php" class="btn-add">Quay lại</a>
    </div>

    <form action="" method="post" class="form-create">
        <div class="form-group">
            <label>Số công văn</label>
            <input type="text" name="doc_number" required>
        </div>

        <div class="form-group">
            <label>Tên văn bản</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Phòng ban</label>
            <select name="department" required>
                <option value="">Chọn phòng ban</option>
                <option value="Hành chính">Hành chính</option>
                <option value="Nhân sự">Nhân sự</option>
                <option value="Kế toán">Kế toán</option>
                <option value="CNTT">CNTT</option>
            </select>
        </div>

        <div class="form-group">
            <label>Ngày ban hành</label>
            <input type="date" name="created_date" required>
        </div>

        <div class="form-actions">
            <button type="submit" name="submit" class="btn-save">
                 Lưu
            </button>
            <a href="index.php" class="btn-cancel">Hủy</a>
        </div>
    </form>
</div>

<?php include './includes/footer.php'; ?>