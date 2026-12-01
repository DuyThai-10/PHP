<?php include 'test3.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        Ten:
        <input type="text" name="ten" required pattern="[A-Za-zÀ-ỹ\s]+" title="Chỉ được nhập chữ cái"><br><br>
        Tuổi:
        <input type="number" name="tuoi" required><br><br>
        Email:
        <input type="email" name="email" required><br><br>

        <button type="submit">Gửi</button>
    </form>

    <p><?php inThongTin(); ?></p>
</body>
</html>