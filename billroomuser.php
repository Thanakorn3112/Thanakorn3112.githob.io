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
                <h1 class="fw-bold mb-5 text-warning text-center p-3 mb-2 bg-secondary text-info">แจ้งบิลเก็บค่าห้อง</h1>
            </div>
        </div>
    </div>
    <div class="row d-flex justify-content-center">
        <div class="col-lg-8">
            <div class="title">
                <!-- <h2 class="fw-bold mb-5 text-dark text-center">แจ้งบิลเก็บค่าห้อง</h2> -->

            </div>
        </div>

        <div class="col-lg-10">

            <div class="add_btn">

                <div class="item2">
                    <div class="btn-group">
                        <a href="main_user.php"><label type="button" class="btn btn-warning">กลับหน้าแรก</label></a>
                    </div>
                </div>
            </div>

            <table class="table table-striped table-hover text-center">
                <thead>
                    <tr>

                        <th scope="col">เลขห้อง</th>
                        <th scope="col">ชื่อผู้เช่า</th>
                        <th scope="col">เดือน</th>
                        <th scope="col">สถานะ</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT users.fname, users.lname, room.room_number, room.room_price, payment.* FROM users 
                    INNER JOIN room ON room.room_id = users.room 
                    INNER JOIN payment ON payment.user_id = users.id 
                    WHERE users.id = '" . $_SESSION['id'] . "'
                    ORDER BY payment.pay_id DESC";
                    $result = mysqli_query($conn, $query);

                    $count = 1;

                    if (mysqli_num_rows($result) > 0) {
                        foreach ($result as $row) {

                            if ($row['month'] == 'Jan') {
                                $mounth = "มกราคม";
                            } elseif ($row['month'] == 'Feb') {
                                $mounth = "กุมภาพันธ์";
                            } elseif ($row['month'] == 'Mar') {
                                $mounth = "มีนาคม";
                            } elseif ($row['month'] == 'Apr') {
                                $mounth = "เมษายน";
                            } elseif ($row['month'] == 'May') {
                                $mounth = "พฤษภาคม";
                            } elseif ($row['month'] == 'Jun') {
                                $mounth = "มิถุนายน";
                            } elseif ($row['month'] == 'Jul') {
                                $mounth = "กรกฎาคม";
                            } elseif ($row['month'] == 'Aug') {
                                $mounth = "สิงหาคม";
                            } elseif ($row['month'] == 'Sep') {
                                $mounth = "กันยายน";
                            } elseif ($row['month'] == 'Oct') {
                                $mounth = "ตุลาคม";
                            } elseif ($row['month'] == 'Nov') {
                                $mounth = "พฤศจิกายน";
                            } elseif ($row['month'] == 'Dec') {
                                $mounth = "ธันวาคม";
                            }
                    ?>
                            <tr>
                                <!-- <th scope="row"><?= $count++; ?></th> -->
                                <td><?= $row['room_number']; ?></td>
                                <td><?= $row['fname']; ?> <?= $row['lname']; ?></td>
                                <td><?= $mounth; ?></td>
                                <td><?= $row['paystatus']; ?></td>
                                <td>
                                    <button data-bs-toggle="modal" data-bs-target="#details<?= $row['id']; ?>" class="btn btn-info">รายละเอียด</button>

                                </td>
                            </tr>


                            <!-- details Modal -->
                            <div class="modal fade" id="details<?= $row['id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">รายละเอียดข้อมูล</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">เลขห้อง</label>
                                                        <input type="text" id="form3Example2" name="room_number" value="<?= $row['room_number']; ?>" class="form-control" / readonly>

                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">ชื่อ</label>
                                                        <input type="text" id="form3Example2" name="fname" value="<?= $row['fname']; ?> <?= $row['lname']; ?>" class="form-control" / readonly>

                                                    </div>
                                                </div>


                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">เดือน</label>
                                                        <input type="text" id="form3Example2" name="fname" value="<?= $mounth; ?>" class="form-control" / readonly>

                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">ค่าเช่า/บาท</label>
                                                        <input type="text" id="form3Example2" name="rent" value="<?= $row['room_price']; ?>" class="form-control" / readonly>

                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">ค่าไฟ/บาท</label>
                                                        <input type="text" id="form3Example2" name="" value="<?= $row['bill_elec']; ?>" class="form-control" / required>

                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">ค่าน้ำ/บาท</label>
                                                        <input type="text" id="form3Example2" name="" value="<?= $row['bill_water']; ?>" class="form-control" / required>

                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">รวมทั้งหมด/บาท</label>
                                                        <input type="text" id="form3Example2" name="" value="<?= $row['bill_result']; ?>" class="form-control" / required>

                                                    </div>
                                                </div>

                                                <div class="col-md-12 mb-4">
                                                    <div class="form-outline text-center">
                                                        <label class="form-label" for="form3Example2">QR Code</label><br>
                                                        <img width="200" height="200" src="../img/uou.jpg" alt="QR Code">
                                                    </div>
                                                </div>

                                            </div>

                                            <form action="upload.php" method="POST" enctype="multipart/form-data">
                                                <div class="col-md-12 mb-4">
                                                    <div class="form-outline text-center">
                                                        <label class="form-label" for="form3Example2">เพิ่มรูปสลิป</label><br>
                                                        <input type="file" name="image" id="image" accept="image/*" required>
                                                    </div>
                                                </div>
                                        </div>
                                        <div class="modal-footer">
                                            <input type="hidden" name="payId" value="<?= $row['pay_id']; ?>">
                                            <input type="hidden" name="userId" value="<?= $row['user_id']; ?>">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ยกเลิก</button>
                                            <?php
                                            if ($row['paystatus'] == "ยังไม่ได้ชำระ") {
                                            ?>
                                                <button type="submit" name="saveBill" class="btn btn-success">บันทึก</button>
                                            <?php
                                            }
                                            ?>

                                        </div>

                                    </div>
                                    </form>
                                </div>
                            </div>
                            <!-- Enddetails Modal -->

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