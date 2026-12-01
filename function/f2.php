<?php

$hello = $_POST['name'];

function hienthi(){
    global $hello;
    echo "Chao ban " . $hello " .<br>";
}


?>