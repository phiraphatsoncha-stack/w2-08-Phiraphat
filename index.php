<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            background: #84aee5;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
            font-family: sans-serif;
            color: #ffffff;
            -webkit-text-stroke: 0.5px black;
        }

        h1 {
            margin-bottom: 20px;
            font-size: 2rem;
            text-align: center;
            -webkit-text-stroke: 1px black;
        }

        h2 {
            -webkit-text-stroke: 1px black;
        }

        form {
            background: rgba(0, 0, 0, 0.1);
            padding: 20px 50px;
            border-radius: 10px;
            font-size: 1.5rem;
        }

        label {
            display: inline-block;
            width: 150px;
        }

        input {
            margin: 20px 0;
            padding: 6px;
            width: 250px;
        }

        button {
            margin: 8px 0;
            padding: 6px;
            width: 300px;
            height: 75px;
            background: #FFFF;
            font-size: 2rem;
        }

    </style>
</head>
<body>

    <h1>งานที่ 2 นายพีรภัทร สอนชา BIT.2/5 เลขที่ 8</h1>
    <h2>โปรแกรมแปลงหน่วย ลิตร → แกลลอน (US)</h2>

    <!-- สูตร: 1 แกลลอน (US) = 3.785411784 ลิตร -->
    <!-- output (gallon) = input (liter) / 3.785411784 -->

    <!-- ข้อมูลจะส่งไปที่ result.php -->
    <form id="myform" action="result.php" method="post">
        <label for="">ชื่อนักศึกษา</label>
        <input type="text" name="student_name"> <br>

        <label for="">ปริมาณ (ลิตร)</label>
        <input type="number" step="any" name="liter"> <br>  
    </form>
        <button form="myform">คำนวณ</button>
        
</body>
</html>