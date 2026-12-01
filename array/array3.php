<?php
$sanPhamBanChay = array(
    array(
        "ten"  => "Áo dài thêu họa tiết vtc",
        "gia"  => 122000,
        "hinh" => "anh1.jpg"
    ),
    array(
        "ten"  => "Áo dài truyền thống",
        "gia"  => 400000,
        "hinh" => "anh1.jpg"
    ),
    array(
        "ten"  => "Áo dài",
        "gia"  => 350000,
        "hinh" => "anh1.jpg"
    ),
    array(
        "ten"  => "Áo dài hiện đại",
        "gia"  => 564000,
        "hinh" => "anh1.jpg"
    )
);


?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm bán chạy</title>
    <style>
        .grid-san-pham {
    max-width: 1100px;       
    margin: 0 auto;          
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.sp-card {
    border: 1px solid #bdb6b6;
    padding: 10px;
    text-align: center;
}

.sp-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.sp-ten, .sp-gia {
    margin: 8px;
}

.btn-gio-hang {
    border: 1px solid #bbbbbb;
    background: #ffffff;
    padding: 4px 12px;
    cursor: pointer;
}

    </style>
</head>

<body>

    <div class="khung-san-pham">
        <h2 class="tieu-de-muc">Sản phẩm bán chạy</h2>

        <div class="grid-san-pham">
            <?php
            foreach ($sanPhamBanChay as $sp) {
                echo "<div class='sp-card'>";
                echo "<img src='$sp[hinh]' >";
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