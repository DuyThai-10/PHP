
<?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        
        $dai = $_POST['dai'];
        $rong = $_POST['rong'];

        
        $S = $dai * $rong;

        
        echo "<h3>Dien tich HCN la: $S</h3>";

    //     if ($S > 90) {
    //     echo "<p> Xuat sac </p>";
    // } elseif ($S > 80) {
    //     echo "<p> Gioi </p>";
    // } elseif ($S > 70) {
    //     echo "<p> Kha </p>";
    // } elseif ($S > 60) {
    //     echo "<p> Trung Binh </p>";
    // } else {
    //      echo "<p> Yeu </p>";

    // }


    switch (true) {
        case ($S > 90):
            echo "<p> Xuat sac </p>";
            break; 
        case ($S > 80):
            echo "<p> Gioi </p>";
            break;
        case ($S > 70):
            echo "<p> Kha </p>";
            break;
        case ($S > 60):
            echo "<p> Trung Binh </p>";
            break;
        default: 
            echo "<p> Yeu </p>";
            break;
    }}

?>
