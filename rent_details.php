<?php
session_start();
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
        .person {
            display: flex;
            margin-left: 50px;
            padding: 20px;
            margin-top: -50px;
            align-items: center;
        }

        .content {
            padding: 5%;
        }

        .border {
            display: flex;
            justify-content: space-evenly;
            padding: 50px;
            background: #eee;
        }

        .display1 {
            width: 800px;
        }

        .input {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
        }

        label {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
        }

        .display2 {
            border: 1px solid;
            width: 320px;
            border-radius: 10px;
            background: #fff;
        }

        .noti {
            height: 40px;
            background: beige;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            border-radius: 10px 10px 0px 0px;
        }

        .dbill {
            padding: 5px;
        }

        .bill {
            display: flex;
            justify-content: space-between;
        }

        .bill p {
            font-size: 20px;
            font-weight: 500;
        }

        input {
            border-radius: 20px;
            height: 40px;
            font-size: 20px;
            text-align: center;
        }
    </style>

</head>

<body>

    <div class="row d-flex justify-content-center">
        <div class="col-lg-12">
            <div class="title">
                <h1 class="fw-bold mb-5 text-warning text-center p-3 mb-2 bg-secondary text-info">รายละเอียดการเช่า</h1>
            </div>
        </div>
    </div>

    <div class="main">
        <div class="person">
            <a href="main_user.php"><button class="btn btn-warning">กลับหน้าแรก</button></a>
        </div>

        <?php
        $query = "SELECT users.*, room.* FROM users INNER JOIN room ON room.room_id = users.room WHERE users.id = '" . $_SESSION["id"] . "' ";
        $result = mysqli_query($conn, $query);

        if ($result) {
            foreach ($result as $row) {
        ?>
                <div class="content">
                    <div class="border">
                        <div class="display1">
                            <div class="row">
                                <div class="col-md-6 input">
                                    <label for="">ชื่อ-สกุล</label>
                                    <input type="text" value="<?= $row['fname']; ?> <?= $row['lname']; ?>" readonly>
                                </div>
                                <div class="col-md-6 input">
                                    <label for="">ข้อมูลห้อง</label>
                                    <input type="text" value="<?= $row['room_number']; ?>" readonly>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 input">
                                    <label for="">เบอร์มือถือ</label>
                                    <input type="text" value="<?= $row['tel']; ?>" readonly>
                                </div>
                                <div class="col-md-6 input">
                                    <label for="">เลขบัตรประจำตัว</label>
                                    <input type="text" value="<?= $row['idCard']; ?>" readonly>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 input">
                                    <label for="">จำนวนผู้เข้าพัก/คน</label>
                                    <input type="text" value="<?= $row['member']; ?>" readonly>
                                </div>
                                <div class="col-md-6 input">
                                    <label for="">สัญญาเช่า/เดือน</label>
                                    <input type="text" value="<?= $row['no_rent']; ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <?php

                        $sql = "SELECT payment.*, room.room_number, room.room_id, room.room_price FROM payment INNER JOIN room ON room.room_id = payment.room_id 
                            WHERE payment.user_id = '" . $_SESSION['id'] . "'";
                        $resultSql = mysqli_query($conn, $sql);

                        if ($resultSql) {

                            foreach ($resultSql as $rowSql) {

                                if ($rowSql['month'] == 'Jan') {
                                    $mounth = "มกราคม";
                                } elseif ($rowSql['month'] == 'Feb') {
                                    $mounth = "กุมภาพันธ์";
                                } elseif ($rowSql['month'] == 'Mar') {
                                    $mounth = "มีนาคม";
                                } elseif ($rowSql['month'] == 'Apr') {
                                    $mounth = "เมษายน";
                                } elseif ($rowSql['month'] == 'May') {
                                    $mounth = "พฤษภาคม";
                                } elseif ($rowSql['month'] == 'Jun') {
                                    $mounth = "มิถุนายน";
                                } elseif ($rowSql['month'] == 'Jul') {
                                    $mounth = "กรกฎาคม";
                                } elseif ($rowSql['month'] == 'Aug') {
                                    $mounth = "สิงหาคม";
                                } elseif ($rowSql['month'] == 'Sep') {
                                    $mounth = "กันยายน";
                                } elseif ($rowSql['month'] == 'Oct') {
                                    $mounth = "ตุลาคม";
                                } elseif ($rowSql['month'] == 'Nov') {
                                    $mounth = "พฤศจิกายน";
                                } elseif ($rowSql['month'] == 'Dec') {
                                    $mounth = "ธันวาคม";
                                }

                                if ($rowSql['paystatus'] == 'ยังไม่ชำระ') {
                        ?>
                                    <div class="display2">
                                        <div class="noti">แจ้งเตือนค่าห้อง</div>
                                        <h4 class="text-center">เดือน <?= $mounth; ?></h4>
                                        <div class="row dbill">
                                            <div class="col-md-12 bill">
                                                <p>ค่าห้อง</p>
                                                <p><?= $rowSql['room_price']; ?></p>
                                            </div>
                                        </div>
                                        <div class="row dbill">
                                            <div class="col-md-12 bill">
                                                <p>ค่าน้ำ</p>
                                                <p><?= $rowSql['bill_elec']; ?></p>
                                            </div>
                                        </div>
                                        <div class="row dbill">
                                            <div class="col-md-12 bill">
                                                <p>ค่าไฟ</p>
                                                <p><?= $rowSql['bill_water']; ?></p>
                                            </div>
                                        </div>
                                        <div class="row dbill">
                                            <div class="col-md-12 bill">
                                                <p>รวม</p>
                                                <p><?= $rowSql['bill_result']; ?></p>
                                            </div>
                                        </div>

                                        <center>
                                            <a href="billroomuser.php">
                                                <button class="btn btn-info">จ่ายค่าห้อง</button>
                                            </a>
                                        </center>
                                    </div>
                                <?php
                                }
                                ?>

                        <?php
                            }
                        }
                        ?>


                    </div>

                </div>
        <?php
            }
        }
        ?>

    </div>

</body>

</html>