<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // mang index
    $colors = array("red", "green", "blue", "yellow", "purple");
    foreach ($colors as $color) {
        echo "<span style='color: $color;'> $color</br></span>";
    }
    


    // mang key-value
     $info = array("name" => "John", "age" => 30, "city" => "New York");
    foreach ($info as $key => $value) {
        echo $key . ": " . $value . "<br>";
    }




    ?>



</body>
</html>