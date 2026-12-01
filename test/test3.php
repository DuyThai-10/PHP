<?php
function inThongTin() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ten = $_POST["ten"] ?? "";
        $tuoi = $_POST["tuoi"] ?? "";
        $email = $_POST["email"] ?? "";
        echo "Tên tôi là: $ten, tuổi: $tuoi, email: $email";
    }
}