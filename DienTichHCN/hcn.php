
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dien tich HCN</title>
</head>
<body>

    <h3>Dien tich HCN</h3>

    <form action="" method="POST">
        <label for="dai">Chieu dai:</label>
        <input type="number" name="dai" id="dai" required>

        <br><br>

        <label for="rong">Chieu rong:</label>
        <input type="number" name="rong" id="rong" required>

        <br><br>

        <button type="submit">Tinh dien tich</button>
    </form>

    <?php
        include 'xuli.php';
    ?>

</body>
</html>
