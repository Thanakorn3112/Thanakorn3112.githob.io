<?php

$file_name = "รายงานแจ้งซ่อม.xls";
header("Content-Disposition: attachment; filename=\"$file_name\"");
header("Content-Type: application/vnd.ms-excel");

//ประกาศ session เพื่อเก็บค่าในการ login
session_start();

//เรียกใช้ไฟล์ที่เชื่อมต่อกับฐานข้อมูล
require_once('../config/connect.php');
?>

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
    </style>
</head>

<body>

    <div class="row d-flex justify-content-center">
        <div class="col-lg-12">
            <div class="title">
                <h1 class="fw-bold mb-5 text-warning text-center p-3 mb-2 bg-secondary text-info">แจ้งซ่อม</h1>
            </div>
        </div>

        <div class="col-lg-10">

            <table class="table table-striped table-hover text-center">
                <thead>
                    <tr>
                        <th scope="col">ลำดับ</th>
                        <th scope="col">เลขห้อง</th>
                        <th scope="col">รายการแจ้งซ่อม</th>
                        <!-- <th scope="col">รูปแจ้งซ่อม</th> -->
                        <th scope="col">วันที่แจ้ง</th>
                        <th scope="col">สถานะ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    //เรียกใช้ไฟล์ที่เชื่อมต่อกับฐานข้อมูล
                 
                    require_once('../config/connect.php');
                    
                    $query = "SELECT * FROM `repair` INNER JOIN room ON room.room_id = repair.room_Id ORDER BY repair.repair_id DESC";
                    $result = mysqli_query($conn, $query);
                    $count = 1;

                    if (mysqli_num_rows($result) > 0) {
                        foreach ($result as $row) {
                    ?>
                            <tr>
                                <th scope="row"><?= $count++; ?></th>
                                <td><?= $row['room_number']; ?></td>
                                <td><?= $row['repair_name']; ?></td>
                                <!-- <td>
                                    <img style="cursor: pointer;" width="50px" height="50px" src="../upload/<?= $row['repair_pic']; ?>" alt="รูปห้อง" data-bs-toggle="modal" data-bs-target="#showPic<?= $row['repair_pic']; ?>">
                                </td> -->
                                <td><?= $row['create_date']; ?></td>
                                <td><?= $row['repair_status']; ?></td>
                            </tr>


                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>


        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>