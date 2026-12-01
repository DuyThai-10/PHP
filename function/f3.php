<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính điểm</title>
</head>
<body>
    <form method="POST">
        Số 1: <input type="" name="so1" required><br><br>
        Số 2: <input type="" name="so2" required><br><br>
        Năm: 
        <select name="nam">
            <option value="1">Năm 1</option>
            <option value="2">Năm 2</option>
        </select><br><br>
        <button type="submit">Tính</button>
    </form>

    <?php
        include 'f4.php'; 
    ?>
</body>
</html>

