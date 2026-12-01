<?php
$fileJson = __DIR__ . "/products.json";

// Đọc danh sách từ file JSON (nếu file chưa có thì tạo mảng rỗng)
$sanPhamBanChay = [];
if (file_exists($fileJson)) {
    $noiDung = file_get_contents($fileJson);
    $ giaiMa = json_decode($noiDung, true);
    if (is_array($giaiMa)) {
        $sanPhamBanChay = $giaiMa;
    }
}

// Hàm lưu mảng hiện tại xuống file products.json
function luuDanhSachJson($filePath, $danhSach) {
    $jsonMoi = json_encode($danhSach, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($filePath, $jsonMoi);
}

// XÓA sản phẩm theo vị trí index
if (isset($_GET["xoa"])) {
    $indexXoa = (int)$_GET["xoa"];
    if (isset($sanPhamBanChay[$indexXoa])) {
        array_splice($sanPhamBanChay, $indexXoa, 1);
        luuDanhSachJson($fileJson, $sanPhamBanChay);
    }
    header("Location: " . strtok($_SERVER["REQUEST_URI"], "?"));
    exit;
}

// Lấy thông tin sản phẩm cần SỬA
$spDangSua = null;
$indexSua = null;
if (isset($_GET["sua"])) {
    $indexCanSua = (int)$_GET["sua"];
    if (isset($sanPhamBanChay[$indexCanSua])) {
        $indexSua = $indexCanSua;
        $spDangSua = $sanPhamBanChay[$indexCanSua];
    }
}

// THÊM mới hoặc LƯU SỬA khi submit form POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id       = trim($_POST["id"] ?? "");
    $ten      = trim($_POST["ten"] ?? "");
    $hinh     = trim($_POST["hinh"] ?? "");
    $gia      = (int)($_POST["gia"] ?? 0);
    $hanhDong = $_POST["hanh_dong"] ?? "them";

    if ($id !== "" && $ten !== "" && $hinh !== "") {
        $duLieuSp = array(
            "id"   => $id,
            "ten"  => $ten,
            "hinh" => $hinh,
            "gia"  => $gia
        );

        if ($hanhDong === "sua" && isset($_POST["index_sua"])) {
            $idx = (int)$_POST["index_sua"];
            if (isset($sanPhamBanChay[$idx])) {
                $sanPhamBanChay[$idx] = $duLieuSp;
            }
        } else {
            array_push($sanPhamBanChay, $duLieuSp);
        }

        luuDanhSachJson($fileJson, $sanPhamBanChay);
    }

    header("Location: " . strtok($_SERVER["REQUEST_URI"], "?"));
    exit;
}