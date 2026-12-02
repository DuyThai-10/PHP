<?php
$arr = array("Nam", "Cương", "Hoa", "Phương", "Lan", "Ngọc", "Phúc", "Lộc", "Thọ", "Tình");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search = $_POST['search'] ?? '';
    $found = false;

    foreach ($arr as $value) {
        if (in_array($search, $arr)) {
            echo "Tìm thấy: " . htmlspecialchars($search, ENT_QUOTES, 'UTF-8');
            $found = true;
            break;
        }
    }

    if (!$found) {
        echo "Không tìm thấy: " . htmlspecialchars($search, ENT_QUOTES, 'UTF-8');
    }
}
?>