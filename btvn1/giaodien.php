<?php include "xuli.php"; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm bán chạy</title>
    <link rel="stylesheet" href="giaodien.css">
</head>
<body>

<div class="khung-san-pham">
    <form method="POST" class="form-sp">
        <input type="hidden" name="so" value="<?= $so ?>">
        <input type="text"   name="id"   placeholder="ID"   value="<?= $sua['id'] ?>" required>
        <input type="text"   name="ten"  placeholder="Tên"  value="<?= $sua['ten'] ?>" required>
        <input type="text"   name="hinh" placeholder="Ảnh"  value="<?= $sua['hinh'] ?>" required>
        <input type="number" name="gia"  placeholder="Giá"  value="<?= $sua['gia'] ?>" required>
        <button type="submit" name="luu">Lưu</button>
    </form>

    <h2 class="tieu-de-muc">Sản phẩm bán chạy</h2>

    <div class="grid-san-pham">
        <?php foreach ($ds as $vitri => $sp) { ?>
            <div class="sp-card">
                <img src="<?= $sp['hinh'] ?>">
                <div>ID: <?= $sp['id'] ?></div>
                <div class="sp-ten"><?= $sp['ten'] ?></div>
                <div class="sp-gia"><?= $sp['gia'] ?>₫</div>
                <button type="button" class="btn-gio-hang">🛒</button>
                <a href="giaodien.php?sua=<?= $vitri ?>">Sửa</a>
                <a href="giaodien.php?xoa=<?= $vitri ?>">Xóa</a>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>