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

    <!-- Modal -->
    <div class="modal fade" id="addRoom" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">เพิ่มห้องพัก</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="function.php" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example1">เลขห้อง</label>
                                    <input type="text" id="form3Example1" name="room_number" class="form-control" / required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example1">ประเภทห้อง</label>
                                    <select class="form-select" name="room_type" aria-label="Default select example" required>
                                        <option selected>เลือกประเภทห้อง</option>
                                        <option value="พัดลม">พัดลม</option>
                                        <option value="แอร์">แอร์</option>
                                    </select>

                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example1">ราคาห้องพัก</label>
                                    <input type="number" id="form3Example1" name="room_price" class="form-control" / required>

                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example1">มีเฟอร์นิเจอร์และเครื่องใช้ไฟฟ้า</label>
                                    <select class="form-select" name="room_furniture" aria-label="Default select example" required>
                                        <option selected>เลือกเฟอร์นิเจอร์</option>
                                        <option value="มี">มี</option>
                                        <option value="ไม่มี">ไม่มี</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example2">ขนาดเตียง</label>
                                    <select class="form-select" name="room_bedsize" aria-label="Default select example" required>
                                        <option selected>เลือกขนาดเตียง</option>
                                        <option value="3.5">3.5 ฟุต</option>
                                        <option value="5">5 ฟุต</option>
                                        <option value="6">6 ฟุต</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example2">สถานะห้อง</label>
                                    <select class="form-select" name="room_status" aria-label="Default select example" required>
                                        <option selected>เลือกสถานะห้อง</option>
                                        <option value="ว่าง">ว่าง</option>
                                        <option value="ไม่ว่าง">ไม่ว่าง</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example2">เพิ่มรูปห้อง</label>
                                    <input type="file" id="myFile" name="room_pic" required>
                                </div>
                            </div>

                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="addRoom" class="btn btn-success">บันทึก</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal -->

    <div class="row d-flex justify-content-center">
        
        <div class="col-lg-12">
            <div class="title">
                <h1 class="fw-bold mb-5 text-warning text-center p-3 mb-2 bg-secondary text-info">จัดการห้องพัก</h1>
            </div>
        </div>

        <div class="col-lg-10">

            <div class="add_btn">
                <div class="item1">
                    <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#addRoom">เพิ่มห้องพัก</button>
                </div>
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
                        <th scope="col">เลขห้อง</th>
                        <th scope="col">ประเภทห้อง</th>
                        <th scope="col">ขนาดเตียง</th>
                        <th scope="col">เฟอร์นิเจอร์</th>
                        <th scope="col">ราคาห้อง</th>
                        <th scope="col">รูปห้อง</th>
                        <th scope="col">สถานะห้อง</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM room ORDER BY room_number ASC";
                    $result = mysqli_query($conn, $query);
                    $count = 1;

                    if (mysqli_num_rows($result) > 0) {
                        foreach ($result as $row) {
                    ?>
                            <tr>
                                <th scope="row"><?= $count++; ?></th>
                                <td><?= $row['room_number']; ?></td>
                                <td><?= $row['room_type']; ?></td>
                                <td><?= $row['room_bedsize']; ?> ฟุต</td>
                                <td><?= $row['room_furniture']; ?></td>
                                <td><?= $row['room_price']; ?></td>
                                <td>
                                    <img style="cursor: pointer;" width="50px" height="50px" src="../upload/<?= $row['room_pic']; ?>" alt="รูปห้อง" data-bs-toggle="modal" data-bs-target="#showPic<?= $row['room_pic']; ?>">
                                </td>
                                <td><?= $row['room_status']; ?></td>
                                <td>
                                    <button data-bs-toggle="modal" data-bs-target="#editRoom<?= $row['room_id']; ?>" class="btn btn-warning">แก้ไข</button>
                                    <a href="function.php?delRoom=<?= $row['room_id']; ?>"><button class="btn btn-danger">ลบ</button></a>
                                </td>
                            </tr>

                            <!-- Modal Show รูป -->
                            <div class="modal fade" id="showPic<?= $row['room_pic']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">รูปห้องพัก</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <img width="100%" height="100%" src="../upload/<?= $row['room_pic']; ?>" alt="รูปใหญ่">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- EditModal -->
                            <div class="modal fade" id="editRoom<?= $row['room_id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">แก้ไขห้องพัก</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="function.php" method="post" enctype="multipart/form-data">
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
                                                            <select class="form-select" name="room_type" aria-label="Default select example">
                                                                <option selected value="<?= $row['room_type']; ?>"><?= $row['room_type']; ?></option>
                                                                <option value="พัดลม">พัดลม</option>
                                                                <option value="แอร์">แอร์</option>
                                                            </select>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example1">ราคาห้องพัก/บาท</label>
                                                            <input type="number" id="form3Example1" name="room_price" value="<?= $row['room_price']; ?>" class="form-control" />

                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example1">มีเฟอร์นิเจอร์และเครื่องใช้ไฟฟ้า</label>
                                                            <select class="form-select" name="room_furniture" aria-label="Default select example">
                                                                <option selected value="<?= $row['room_furniture']; ?>"><?= $row['room_furniture']; ?></option>
                                                                <option value="มี">มี</option>
                                                                <option value="ไม่มี">ไม่มี</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">ขนาดเตียง/ฟุต</label>
                                                            <select class="form-select" name="room_bedsize" aria-label="Default select example">
                                                                <option selected value="<?= $row['room_bedsize']; ?>"><?= $row['room_bedsize']; ?> ฟุต</option>
                                                                <option value="3.5">3.5 ฟุต</option>
                                                                <option value="5">5 ฟุต</option>
                                                                <option value="6">6 ฟุต</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">สถานะห้อง</label>
                                                            <select class="form-select" name="room_status" aria-label="Default select example">
                                                                <option selected value="<?= $row['room_status']; ?>"><?= $row['room_status']; ?></option>
                                                                <option value="ว่าง">ว่าง</option>
                                                                <option value="ไม่ว่าง">ไม่ว่าง</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">รูปห้อง</label><br>
                                                            <img width="100px" height="100px" src="../upload/<?= $row['room_pic']; ?>" alt=""><br><br>
                                                            <input type="file" id="myFile" name="room_pic" value="<?= $row['room_pic']; ?>">
                                                        </div>
                                                    </div>

                                                </div>
                                        </div>
                                        <div class="modal-footer">
                                            <input type="hidden" name="room_id" value="<?= $row['room_id']; ?>">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ยกเลิก</button>
                                            <button type="submit" name="editRoom" class="btn btn-success">บันทึก</button>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- EndEditModal -->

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
  <div style="min-height: 350px;" role="main">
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