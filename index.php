<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>

    <h1>งานที่ 2 สุพัตรา BIT.2/5 เลขที่ 31</h1>

    <!-- คะแนนช่อง 1 = 10 -->
    <!-- คะแนนช่อง 2 = 10 -->
    <!-- คะแนนรวม  =  คะแนนช่อง 1 + คะแนนช่อง 2 -->
    <!-- output. = input1 + input2 -->
    <!-- 20. = 10 + 10 -->

    <!-- ข้อมูลจะส่งไปไหน(action="result.php") .  ส่งแบบไหน(post) -->
    <form action="result.php" method="post">
        <label for="">ชื่อนักศึกษา</label>
        <input type="text" name="student_name"> <br>

        <label for="">คะแนนช่อง 1</label>
        <input type="number" name="num1"> <br>

        <label for="">คะแนนช่อง 2</label>
        <input type="number" name="num2"> <br>

        <button>คำนวณ</button>

    </form>

    <a href="box.php">หน้าคำนวณเซนติเมตรเป็นนิ้ว</a>

</body>
</html>