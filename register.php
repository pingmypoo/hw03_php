<?php
// เมื่อกดปุ่มลงทะเบียน
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $topic  = $_POST['topic'];
    $food   = isset($_POST['food']) ? implode(", ", $_POST['food']) : "ไม่เลือก";
    $type   = $_POST['type'];

    // เตรียมข้อความบันทึกลงไฟล์
    $data = "ชื่อ-นามสกุล: $name\n";
    $data .= "Email: $email\n";
    $data .= "หัวข้ออบรม: $topic\n";
    $data .= "อาหารที่ต้องการ: $food\n";
    $data .= "รูปแบบการเข้าร่วม: $type\n";
    $data .= "--------------------------\n";

    // เขียนลงไฟล์ register.txt
    file_put_contents("register.txt", $data, FILE_APPEND);

    echo "<p style='color:green;'>ลงทะเบียนเรียบร้อยแล้ว</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ฟอร์มลงทะเบียนอบรม</title>
</head>
<body>

<h2>ฟอร์มลงทะเบียนอบรม</h2>

<form method="post">
    ชื่อ-นามสกุล:<br>
    <input type="text" name="name" required><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    หัวข้ออบรม:<br>
    <select name="topic">
        <option value="AI สำหรับงานสำนักงาน">AI สำหรับงานสำนักงาน</option>
        <option value="Cyber Security">Cyber Security</option>
        <option value="Web Development">Web Development</option>
    </select><br><br>

    อาหารที่ต้องการ:<br>
    <input type="checkbox" name="food[]" value="ปกติ"> ปกติ
    <input type="checkbox" name="food[]" value="มังสวิรัติ"> มังสวิรัติ
    <input type="checkbox" name="food[]" value="ฮาลาล"> ฮาลาล
    <br><br>

    รูปแบบการเข้าร่วม:<br>
    <input type="radio" name="type" value="Onsite" required> Onsite
    <input type="radio" name="type" value="Online"> Online
    <br><br>

    <button type="submit">ลงทะเบียน</button>
</form>

</body>
</html>
