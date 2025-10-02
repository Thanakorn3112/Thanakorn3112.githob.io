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

        .change {
            display: flex;
            margin-left: 50px;
            padding: 20px;
            margin-top: -20px;
            align-items: center;
        }

        .std {
            margin-top: 10px;
            margin-left: 60px;
        }

        .room {
            /* border: 1px solid; */
            margin-top: 20px;
            height: auto;
        }

        .col-md-2 button {
            width: 60px;
            height: 70px;
        }
    </style>
</head>


<body>

    <div class="row d-flex justify-content-center">
        <div class="col-lg-12">
            <div class="title">
                <h1 class="fw-bold mb-5 text-warning text-center p-3 mb-2 bg-secondary text-info">แจ้งย้ายห้อง</h1>
            </div>
        </div>
    </div>

    <div class="main">
        <div class="person">
            <a href="main_user.php"><button class="btn btn-warning">กลับหน้าแรก</button></a><br>
        </div>

        <?php
        $oldRoom  = "SELECT users.room, room_number FROM users INNER JOIN room ON room.room_id = users.room WHERE id = '" . $_SESSION['id'] . "' ";
        $resOldRoom = mysqli_query($conn, $oldRoom);
        $rowT = mysqli_fetch_assoc($resOldRoom);

        $query = "SELECT * FROM change_room WHERE user_id = '" . $_SESSION['id'] . "' ";
        $resulQ = mysqli_query($conn, $query);

        if (mysqli_num_rows($resulQ) > 0) {
            foreach ($resulQ as $rowQ) {
        ?>
                <div class="change">
                    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#changeModal<?= $rowQ['room_Id'] ?>">สถานะการย้ายห้อง</button>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="changeModal<?= $rowQ['room_Id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">รายละเอียดการย้ายห้อง</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?php
                                $select  = "SELECT * FROM room WHERE room_id = '" . $rowQ['room_Id'] . "' ";
                                $reSelect = mysqli_query($conn, $select);

                                if ($reSelect) {
                                    $rowR = mysqli_fetch_assoc($reSelect);
                                ?>
                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <div class="form-outline">
                                                <label class="form-label" for="form3Example1">เลขห้อง</label>
                                                <input type="text" id="form3Example1" name="room_number" value="<?= $rowR['room_number']; ?>" class="form-control" / readonly>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <div class="form-outline">
                                                <label class="form-label" for="form3Example1">ราคา</label>
                                                <input type="text" id="form3Example1" name="room_number" value="<?= $rowR['room_price']; ?>" class="form-control" / readonly>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <div class="form-outline">
                                                <label class="form-label" for="form3Example1">วันที่ทำรายการ</label>
                                                <input type="text" id="form3Example1" name="room_number" value="<?= $rowQ['create_date']; ?>" class="form-control" / readonly>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <div class="form-outline">
                                                <label class="form-label" for="form3Example1">สถานะ</label>
                                                <input type="text" id="form3Example1" name="room_number" value="<?= $rowQ['change_status']; ?>" class="form-control" / readonly>
                                            </div>
                                        </div>
                                    </div>
                                <?php
                                }
                                ?>


                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ปิด</button>
                            </div>

                        </div>
                    </div>
                </div>

        <?php
            }
        }

        ?>

        <div class="row std">
            <div class="status1">
                <div class="box1"></div>
                <p><button class="btn btn-success"></button>&nbsp;ว่าง</p>
            </div>
            <div class="status2">
                <div class="box2"></div>
                <p><button class="btn btn-danger"></button>&nbsp;ไม่ว่าง</p>
            </div>

        </div>

        <div class="container">
            <?php
            $sql = "SELECT * FROM room";
            $result = mysqli_query($conn, $sql);

            if ($result) {
            ?>
                <div class="row room">
                    <?php
                    foreach ($result as $row) {

                        if ($row['room_status'] == "ว่าง") {
                            $btnColor = "btn-success";
                            $roomId = $row['room_id'];
                        } elseif ($row['room_status'] == "ไม่ว่าง") {
                            $btnColor = "btn-danger";
                            $roomId = "ห้องไม่ว่าง";
                        }
                    ?>
                        <div class="col-md-2 text-center">
                            <?php if ($row['room_status'] == "ว่าง") {
                            ?>
                                <button class="btn <?= $btnColor; ?>" data-bs-toggle="modal" data-bs-target="#roomDesc<?= $roomId ?>"></button>
                            <?php
                            } elseif ($row['room_status'] == "ไม่ว่าง") {
                            ?>
                                <!-- <button class="btn <?= $btnColor; ?>" data-bs-toggle="modal" data-bs-target="#roomDesc<?= $roomId ?>"></button> -->
                                <button class="btn <?= $btnColor; ?>"></button>
                            <?php
                            }
                            ?>

                            <h5><?= $row['room_number']; ?></h5>
                        </div>

                        <!-- Modal -->
                        <div class="modal fade" id="roomDesc<?= $roomId; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">รายละเอียดห้อง</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="function.php" method="post">
                                            <div class="row">
                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example1">เลขห้อง</label>
                                                        <input type="text" id="form3Example1" name="room_number" value="<?= $row['room_number']; ?>" class="form-control" / readonly>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example1">ประเภทห้อง</label>
                                                        <input type="text" id="form3Example1" name="room_type" value="<?= $row['room_type']; ?>" class="form-control" / readonly>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example1">ราคาห้องพัก/บาท</label>
                                                        <input type="text" id="form3Example1" name="room_price" value="<?= $row['room_price']; ?>" class="form-control" / readonly>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example1">มีเฟอร์นิเจอร์และเครื่องใช้ไฟฟ้า</label>
                                                        <input type="text" id="form3Example1" name="room_furniture" value="<?= $row['room_furniture']; ?>" class="form-control" / readonly>
                                                    </div>
                                                </div>


                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example1">ขนาดเตียง/ฟุต</label>
                                                        <input type="text" id="form3Example1" name="room_bedsize" value="<?= $row['room_bedsize']; ?>" class="form-control" / readonly>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">รูปห้อง</label><br>
                                                        <center><img width="600px" height="400px" src="../upload/<?= $row['room_pic']; ?>" alt=""></center>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <input class="form-check-input" type="radio" name="chageRoom" id="flexRadioDefault1" required>
                                                        <label class="form-check-label" for="flexRadioDefault1">
                                                            เลือกเพื่อย้ายห้อง
                                                        </label>
                                                    </div>
                                                </div>

                                            </div>
                                    </div>
                                    <div class="modal-footer">

                                        <input type="hidden" name="roomId" value="<?= $roomId; ?>">
                                        <input type="hidden" name="userId" value="<?= $_SESSION['id']; ?>">
                                        <input type="hidden" name="oldRoom" value="<?= $rowT['room']; ?>">
                                        <input type="hidden" name="oldRoomNumber" value="<?= $rowT['room_number']; ?>">
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ปิด</button>
                                        <button type="submit" name="changeRoom" class="btn btn-success">บันทึก</button>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                <?php
                    }
                }
                ?>
                </div>


        </div>


    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>