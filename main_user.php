<?php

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css" integrity="sha384-b6lVK+yci+bfDmaY1u0zE8YYJt0TZxLEAFyYSLHId4xoVvsrQu3INevFKo+Xir8e" crossorigin="anonymous">

    <style>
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
            color: #000;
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
            color: #000;
        }

        .btn-menu i {
            font-size: 250px;
        }

        .btn-menu h4 {
            font-weight: 700;
            font-size: 20px;
            text-align: center;
        }

        .footer {
            margin-top: 2%;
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

        .mess {
            font-size: 30px;
        }
    </style>

</head>


<body>

    <div class="row d-flex justify-content-center">
        <div class="col-lg-12">

            <div class="title" style="background-image: url('https://s.isanook.com/wo/0/ud/42/210425/210425-thumbnail.jpg?ip/crop/w1200h700/q80/webp'); background-size: cover; background-position: center; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); padding: 50px;">
                <h1 class="fw-bold mb-5 text-dark text-center text-white">หอพักหญิงปรัญญาเทวี</h1>
            </div>
        </div>
    </div>
    <br>
    <br>
    <div class="main">
        <div class="person">
            <div class="icon"><i class="bi bi-person-circle"></i></div>
            <div class="name"><?= $_SESSION["fname"]; ?> <?= $_SESSION["lname"]; ?></div>


            <div class=" ">
                <a href="user_message.php">
                    <i class="bi bi-envelope-fill icon"></i>
                </a>
            </div>
            <!-- <li class="nav-item active ms-auto icon">
                    <a class="nav-link  justify-content-end" href="message.php">
                        <i class="fa-solid fa-envelope mess"></i>
                    </a>
                </li> -->


        </div>

        <div class="btn-menu">
            <a href="rent_details.php">
                <div class="item">
                    <i class="bi bi-house"></i>
                    <h4>รายละเอียดการเช่า</h4>
                </div>
            </a>
            <a href="repair.php">
                <div class="item">
                    <i class="bi bi-gear"></i>
                    <h4>แจ้งซ่อม</h4>
                </div>
            </a>
            <a href="move_room.php">
                <div class="item">
                    <i class="bi bi-houses"></i>
                    <h4>ย้ายห้อง</h4>
                </div>
            </a>
            <a href="billroomuser.php">
                <div class="item">
                    <i class="bi bi-send-fill"></i>
                    <h4>ดูบิลชำระ</h4>
                </div>
            </a>

        </div>

        <div class="footer">
            <div class="btn-report">
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#Userr">กฎของหอพัก</button>
            </div>
            <div class="btn-exit">
                <a href="function.php?userLogout"><button class="btn btn-danger">ออกจากระบบ</button></a>
            </div>
        </div>

    </div>

    <!-- กฎ -->
    <div class="modal fade" id="Userr" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="fw-bold mb-5 text-danger text-center ">กฎของหอพัก</h3>
                    <!-- <h5 class="modal-title" id="exampleModalLabel">กฎของหอพัก</h5> -->
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="function.php" method="post" enctype="multipart/form-data">
                        <div class="row">

                            <h4>1.หอพักเปิดประตูเวลา 06:00 และปิดประตู 22:00 เป็นต้นไป</h4> <br>
                            <h4>2.ห้ามผู้ชายขึ้นบนหอพัก </h4> <br>
                            <h4>3.ก่อนย้ายออกต้องแจ้งล่วงหน้า 1 เดือน</h4> <br>
                            <h4>4.ค่าเช่าชำระไม่เกินวันที่ 5 ของเดือน เกินกำหนดจะปรับวันละ 100 บาท</h4> <br>









                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ปิด</button>
                    <!-- <button type="submit" name="addUser" class="btn btn-success">ปิด</button> -->
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- กฎ -->




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>