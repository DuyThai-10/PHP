<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
$course =array(
    'Front-end'=>array(
        'title'=>'Khóa học lập trình Front-end online',
        'fee'=>1000,
    ),
    'Back-end'=>array(
        'title'=>'Khóa học lập trình Back-end online',
        'fee'=>2000,
    ),);


foreach($course as $key=>$value){
    echo $key."<br>";
    echo "Tên khóa học: ".$value['title']."<br>";
    echo "Học phí: ".$value['fee']." USD<br><br>";
}

?>
</body>
</html>