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
                <h1 class="fw-bold mb-5 text-warning text-center p-3 mb-2 bg-secondary text-info">แจ้งย้ายห้อง</h1>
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

            <table class="table table-striped table-hover text-center">
                <thead>
                    <tr>
                        <th scope="col">ลำดับ</th>
                        <th scope="col">ชื่อผู้แจ้งย้าย</th>
                        <th scope="col">ห้องเดิม</th>
                        <th scope="col">ห้องที่จะย้าย</th>
                        <th scope="col">วันที่ทำรายการ</th>
                        <th scope="col">สถานะ</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT users.*, room.*, change_room.*, change_room.create_date as dateChange, change_room.room_number as newRoom,
                            room.room_number as oldRoom
                            FROM users
                            INNER JOIN room ON room_id = users.room
                            INNER JOIN change_room ON change_room.user_id = users.id
                            ORDER BY change_room.change_id DESC
                            ";


                    $result = mysqli_query($conn, $sql);

                    $count = 1;

                    if (mysqli_num_rows($result) > 0) {
                        foreach ($result as $row) {
                    ?>
                            <tr>
                                <td><?= $count++; ?></td>
                                <td><?= $row['fname']; ?> <?= $row['lname']; ?></td>
                                <td><?= $row['oldRoomNumber']; ?></td>
                                <td><?= $row['newRoom']; ?></td>
                                <td><?= $row['dateChange']; ?></td>

                                <?php
                                $color = ($row['change_status'] == 'อนุมัติ') ? 'green' : 'red'; 
                                ?>
                                <td style="color: <?= $color; ?>">
                                    <?= htmlspecialchars ($row['change_status']); ?></td>
                                <td>
                                    <button data-bs-toggle="modal" data-bs-target="#moveroom<?= $row['id']; ?>" class="btn btn-info">รายละเอียด</button>
                                    <!-- <a data-bs-toggle="modal" data-bs-target="#moveroom<?= $row['id']; ?>" class="btn btn-info">test</a> -->
                                </td>
                            </tr>

                            <!-- Modal -->
                            <div class="modal fade" id="moveroom<?= $row['id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">รายละเอียดการย้ายห้อง</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="aprrove_move_room.php" method="post">
                                                <div class="row">
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">ชื่อ</label>
                                                            <input type="text" id="form3Example2" name="fname,lname" value="<?= $row['fname']; ?> <?= $row['lname']; ?>" class="form-control" / readonly>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">ห้องเดิม</label>
                                                            <input type="text" id="form3Example2" name="oldRoom" value="<?= $row['oldRoomNumber']; ?>" class="form-control" / readonly>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">ห้องที่จะย้าย</label>
                                                            <input type="text" id="form3Example2" name="newRoom" value="<?= $row['newRoom']; ?>" class="form-control" / readonly>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">วันที่ทำรายการ</label>
                                                            <input type="text" id="form3Example2" name="dateChange" value="<?= $row['dateChange']; ?>" class="form-control" / readonly>

                                                        </div>
                                                    </div>


                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">สถานะ</label>
                                                            <select class="form-select" name="change_status" aria-label="Default select example">
                                                                <option selected value="<?= $row['change_status']; ?>"><?= $row['change_status']; ?></option>
                                                                <option value="ไม่อนุมัติ">ไม่อนุมัติ</option>
                                                                <option value="อนุมัติ">อนุมัติ</option>
                                                            </select>

                                                        </div>
                                                    </div>


                                                </div>

                                        </div>


                                        <div class=" modal-footer">
                                            <input type="hidden" name="userId" value="<?= $row['id']; ?>">
                                            <input type="hidden" name="oldRoomId" value="<?= $row['room_id']; ?>">
                                            <input type="hidden" name="newRoomId" value="<?= $row['room_Id']; ?>">
                                            <input type="hidden" name="changeId" value="<?= $row['change_id']; ?>">

                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ยกเลิก</button>
                                            <?php
                                            if ($row['change_status'] == "รอตรวจสอบ") {
                                            ?>
                                                <button type="submit" name="saveChange" class="btn btn-success" data-bs-dismiss="modal">บันทึก</button>
                                            <?php
                                            }
                                            ?>

                                        </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
        </div>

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
</div> <!-- main -->
  <div style="min-height: 370px;" role="main">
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