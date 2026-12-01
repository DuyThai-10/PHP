<?php
// Hàm 1: Tính trung bình
function tinhTB($a, $b, $nam) {
    if ($nam == '1') {
        return ($a + $b) / 2;
    } else {
        return ($a + $b) / 3;
    }
}

// Hàm 2: Xếp loại
function xepLoai($tb) {
    switch (true) {
        case ($tb >= 8): return "Giỏi";
        case ($tb >= 6.5): return "Khá";
        case ($tb >= 5): return "Trung bình";
        default: return "Yếu";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $so1 = $_POST['so1'] ?? '';
    $so2 = $_POST['so2'] ?? '';
    $nam = $_POST['nam'] ?? '1';

    //  Phải là số
    if (!is_numeric($so1) || !is_numeric($so2)) {
        echo "<p>Điểm phải là số!</p>";
        return;
    }

    // Từ 0 đến 10
    if ($so1 < 0 || $so1 > 10 || $so2 < 0 || $so2 > 10) {
        echo "<p>Điểm phải từ 0 đến 10!</p>";
        return;
    }

    $tb = tinhTB($so1, $so2, $nam);
    echo "<p>Điểm TB: $tb</p>";
    echo "<p>Xếp loại: <b>" . xepLoai($tb) . "</b></p>";
}

