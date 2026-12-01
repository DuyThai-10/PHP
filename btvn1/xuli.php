<?php
$file = "products.json";
$ds = json_decode(file_get_contents($file), true) ?: [];

if (isset($_GET["xoa"])) {
    array_splice($ds, (int)$_GET["xoa"], 1);
    file_put_contents($file, json_encode($ds, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: giaodien.php");
    exit;
}

if (isset($_POST["luu"])) {
    $sp = [
        "id"   => $_POST["id"],
        "ten"  => $_POST["ten"],
        "gia"  => (int)$_POST["gia"],
        "hinh" => $_POST["hinh"]
    ];

    if ($_POST["so"] === "") {
        $ds[] = $sp;
    } else {
        $ds[(int)$_POST["so"]] = $sp;
    }

    file_put_contents($file, json_encode($ds, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: giaodien.php");
    exit;
}

$so = "";
$sua = ["id" => "", "ten" => "", "gia" => "", "hinh" => ""];
if (isset($_GET["sua"])) {
    $so = $_GET["sua"];
    $sua = $ds[(int)$so];
}