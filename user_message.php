<?php

//ประกาศ session เพื่อเก็บค่าในการ login
session_start();

//เรียกใช้ไฟล์ที่เชื่อมต่อกับฐานข้อมูล
require_once('../config/connect.php');
?>
<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <title>รายการแจ้งเตือน</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }

        .head {
            text-align: center;
            padding: 20px;
            font-size: 24px;
            font-weight: bold;
            background-color: #f2f2f2;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .table-container {
            display: flex;
            justify-content: center;
            margin-top: 40px;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .person {
            display: flex;
            margin-left: 50px;
            padding: 20px;
            margin-top: 20px;
            align-items: center;
        }
    </style>
</head>

<body>

    <div class="head">รายการแจ้งเตือน

    </div>
    <div class="person">
        <a href="main_user.php"><button class="btn btn-warning">กลับหน้าแรก</button></a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>วันที่</th>
                    <th>ข้อความแจ้งเตือน</th>
                    <th>สถานะ</th>

                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>15 มิ.ย. 2567</td>
                    <td>📢 ระบบจะปิดปรับปรุงคืนนี้เวลา 22:00 น.</td>
                    <td>ยังไม่อ่าน</td>
                </tr>
                <tr>
                    <td>14 มิ.ย. 2567</td>
                    <td>⚠️ โปรดอัปเดตรหัสผ่านของคุณก่อนวันที่ 30 มิ.ย.</td>
                    <td>อ่านแล้ว</td>
                </tr>
                <tr>
                    <td>12 มิ.ย. 2567</td>
                    <td>✅ ระบบทำการสำรองข้อมูลสำเร็จ</td>
                    <td>อ่านแล้ว</td>
                </tr>
            </tbody>
        </table>
    </div>



</body>

</html>