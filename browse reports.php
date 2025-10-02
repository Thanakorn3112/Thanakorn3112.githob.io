<!-- <?php

//ประกาศ session เพื่อเก็บค่าในการ login
session_start();

//เรียกใช้ไฟล์ที่เชื่อมต่อกับฐานข้อมูล
require_once('../config/connect.php');
?>

<?php
$months = array(
    'Jan' => 'มกราคม',
    'Feb' => 'กุมภาพันธ์',
    'Mar' => 'มีนาคม',
    'Apr' => 'เมษายน',
    'May' => 'พฤษภาคม',
    'Jun' => 'มิถุนายน',
    'Jul' => 'กรกฎาคม',
    'Aug' => 'สิงหาคม',
    'Sep' => 'กันยายน',
    'Oct' => 'ตุลาคม',
    'Nov' => 'พฤศจิกายน',
    'Dec' => 'ธันวาคม'
);
?> -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หอพักหญิงปรัญญาเทวี</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css" integrity="sha384-b6lVK+yci+bfDmaY1u0zE8YYJt0TZxLEAFyYSLHId4xoVvsrQu3INevFKo+Xir8e" crossorigin="anonymous">

    <style>
        body {
            height: 100%;
            background: aliceblue;
        }

        .add_btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
        }
        .person {
            display: flex;
            padding: 20px;
            margin-top: -50px;
            align-items: center;
        }
        .icon {
            margin-left: 50px;
            font-size: 50px;
            padding-right: 20px;
        }
        a {
            text-decoration: none;
        }
        .name {
            font-size: 20px;
            font-weight: 700;
        }
        .btn-menu {
            display: flex;
            align-items: center;
            padding: 20px;
            justify-content: space-evenly;
        }
        .item {
            cursor: pointer;
            border: 4px solid;
            border-radius: 10px;
            padding: 10px;
            color: #838996;
        }
        .btn-menu i {
            font-size: 200px;
        }
        .btn-menu h4 {
            font-weight: 700;
            font-size: 20px;
            text-align: center;
        }
        .footer {
            margin-top: 8%;
            display: flex;
            justify-content: space-between;
            padding: 20px;
        }
        .footer button {
            margin-left: 50px;
            margin-right: 50px;
            font-size: 20px;
            font-weight: 700;
        }
        

        
    </style>
</head>

<body>


    <div class="row d-flex justify-content-center">
    <div class="col-lg-12">
            <div class="title">
                <h1 class="fw-bold mb-5 text-warning text-center p-3 mb-2 bg-secondary text-info">รายงานทั้งหมด</h1>
            </div>
        </div>

        <div class="col-lg-10">
        <div class="add_btn">
                <!-- <div class="item1">
                    <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#addRoom">อาจจะเป็นปุ่มรายงาน</button>
                </div> -->
                <div class="item2">
                    <div class="btn-group">
                        <a href="main_admin.php"><label type="button" class="btn btn-warning">กลับหน้าแรก</label></a>
                    </div>
                </div>
            </div>
        <div class="item1">
                    
                    

            <div class="container">
            <div class="row">
            <div class="col">
            <!-- <a href="memberdetails.php">
                        <button class="btn btn-success" type="button">ดูรายงานสมาชิก</button>
                    </a>
            </div>
            <div class="col">
            <a href="roomreport.php">
                        <button class="btn btn-success" type="button">ดูรายงานห้องพัก</button>
                    </a>
            </div>
            <div class="col">
            <a href="repair_report.php">
                        <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#xampleModal">ดูรายงานแจ้งซ้อม</button>
                    </a>
            </div>
            <div class="col">
            <a href="billcollection_report.php">
                        <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#xampleModal">ดูรายงานบิลเก็บค่าห้อง</button>
                    </a>
            </div> -->

            <div class="btn-menu">
            <a href="memberdetails.php">
                <div class="item">
                <i class="bi bi-file-earmark-person"></i>
                    <h4>ดูรายงานสมาชิก</h4>
                </div>
            </a>
            <a href="roomreport.php">
                <div class="item">
                <i class="bi bi-house-gear"></i>
                    <h4>ดูรายงานห้องพัก</h4>
                </div>
            </a>
            <a href="repair_report.php">
                <div class="item">
                <i class="bi bi-gear"></i>
                    <h4>ดูรายงานแจ้งซ่อม</h4>
                </div>
            </a>
            <a href="billcollection_report.php">
                <div class="item">
                <i class="bi bi-journal"></i>
                    <h4>ดูรายงานบิลเก็บค่าห้อง</h4>
                </div>
            </a>

        </div>
            </div>
            </div>

                </div>
                </div>
            

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</div> <!-- main -->
  <div style="min-height: 300px;" role="main">
    <router-outlet></router-outlet>
  </div>
</footer>
<!-- Footer -->
<div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.025);">
    © 2021 Copyright:
    <a class="text-reset fw-bold" href="https://mdbootstrap.com/">MDBootstrap.com</a>
  </div>
</html>
</html>