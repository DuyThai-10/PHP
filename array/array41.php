<?php include "array4.php"; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm bán chạy</title>
    <link rel="stylesheet" href="array4.css">
</head>
<body>

    <div class="khung-san-pham">
        <form method="POST" class="form-them-sp">
            <input type="text" name="id" placeholder="ID (vd: 5)" required>
            <input type="text" name="ten" placeholder="Tên sản phẩm" required>
            <input type="text" name="hinh" placeholder="Ảnh (vd: anh1.jpg)" required>
            <input type="number" name="gia" placeholder="Giá (vd: 250000)" required>
            <button type="submit">Thêm sản phẩm</button>
        </form>

        <h2 class="tieu-de-muc">Sản phẩm bán chạy</h2>

        <div class="grid-san-pham">
            <?php
            foreach ($sanPhamBanChay as $sp) {
                echo "<div class='sp-card'>";
                echo "<img src='$sp[hinh]'>";
                echo "<div class='sp-id'>ID: $sp[id]</div>";
                echo "<div class='sp-ten'>$sp[ten]</div>";
                echo "<div class='sp-gia'>$sp[gia]₫</div>";
                echo "<button type='button' class='btn-gio-hang'>🛒</button>";
                echo "</div>";
            }
            ?>
        </div>
    </div>

</body>
</html>