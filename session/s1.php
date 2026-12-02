<?php
session_start();

if (!isset($_SESSION['san_pham'])) {
    $_SESSION['san_pham'] = [
        ["id" => "1", "ten" => "Áo dài thêu họa tiết vtc", "gia" => 122000, "hinh" => "anh1.jpg"],
        ["id" => "2", "ten" => "Áo dài truyền thống",       "gia" => 400000, "hinh" => "anh1.jpg"],
        ["id" => "3", "ten" => "Áo dài",                    "gia" => 350000, "hinh" => "anh1.jpg"],
        ["id" => "4", "ten" => "Áo dài hiện đại",           "gia" => 564000, "hinh" => "anh1.jpg"],
    ];
}

// Khi người dùng bấm nút submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = $_POST['id'];
    $ten  = $_POST['ten'];
    $gia  = $_POST['gia'];
    $hinh = $_POST['hinh'];

    // Thêm sản phẩm mới vào mảng nằm trong session
    $_SESSION['san_pham'][] = [
        "id"   => $id,
        "ten"  => $ten,
        "gia"  => $gia,
        "hinh" => $hinh
    ];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm</title>
    <link rel="stylesheet" href="s1.css">
</head>
<body>
   <h3>Thêm sản phẩm mới</h3>
    <form method="POST">
        <input type="text" name="id" placeholder="Nhập ID" required>
        <input type="text" name="ten" placeholder="Nhập tên sản phẩm" required>
        <input type="number" name="gia" placeholder="Nhập giá" required>
        <input type="text" name="hinh" placeholder="Tên file ảnh (vd: anh1.jpg)" required>
        <button type="submit">Thêm</button>
    </form>

    <div class="list">
        <?php foreach ($_SESSION['san_pham'] as $sp) { ?>
            <div class="card">
                <img src="<?php echo $sp['hinh']; ?>" alt="">
                <div class="ten"><?php echo $sp['ten']; ?></div>
                <div class="gia"><?php echo $sp['gia']; ?> đ</div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>