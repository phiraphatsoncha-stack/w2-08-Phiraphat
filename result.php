<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลลัพธ์</title>
    <style>
        body {
            background: #4a77b3;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
            font-family: sans-serif;
            color: #fff;
        }

        h1 { font-size: 2rem; margin-bottom: 10px; }

        .result {
            background: rgba(255,255,255,0.1);
            padding: 20px 30px;
            border-radius: 10px;
            font-size: 1.3rem;
            text-align: center;
        }

        a {
            margin-top: 20px;
            color: #fff;
        }
    </style>
</head>
<body>

<?php
    // รับค่าจากฟอร์ม
    $student_name = $_POST['student_name'];
    $liter = $_POST['liter'];

    // 1 แกลลอน (US) = 3.785411784 ลิตร
    $gallon = $liter / 3.785411784;
?>

    <h1>ผลการแปลงหน่วย</h1>

    <div class="result">
        <p>ชื่อนักศึกษา: <?= htmlspecialchars($student_name) ?></p>
        <p><?= htmlspecialchars($liter) ?> ลิตร</p>
        <p>=</p>
        <p><?= number_format($gallon, 4) ?> แกลลอน (US)</p>
    </div>

    <a href="index.php">← กลับไปกรอกใหม่</a>

</body>
</html>