<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>

    <?php
        $number0 = $_POST["number0"] ."<br>";
        
        echo "จำนวนเซนติเมตรที่กรอก : " . $number0 . "<br>";
        echo "แปลงเซนติเมตรเป็นนิ้วเท่ากับ ";
        $total = $number0  /  2.54 ;

        echo $total . " นิ้ว". "<br>" . "<br>"
    ?>

    <a href="box.php">กลับหน้ากรอกเซนติเมตร</a> <br> <br>
    <a href="index.php">กลับหน้าแรก</a>
</body>
</html>