 <!-- //รายละเอียดสมาชิก -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หอพักหญิงปรัญญาเทวี</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css" integrity="sha384-b6lVK+yci+bfDmaY1u0zE8YYJt0TZxLEAFyYSLHId4xoVvsrQu3INevFKo+Xir8e" crossorigin="anonymous">

   
</head>

<body>


    <div class="row d-flex justify-content-center">
    <div class="col-lg-12">
            <div class="title">
                <h1 class="fw-bold mb-5 text-warning text-center p-3 mb-2 bg-secondary text-info">รายละเอียดสมาชิก</h1>
            </div>
        </div>

        <div class="col-lg-10">
        <div class="add_btn">
                <!-- <div class="item1">
                    <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#addRoom">อาจจะเป็นปุ่มรายงาน</button>
                </div> -->
                
                <div class="item2">
                    <div class="btn-group">
                        <a href="browse reports.php"><label type="button" class="btn btn-warning">ย้อนกลับ</label></a>
                    </div>
                </div>
                
                

            </div>
            <table class="table table-striped table-hover text-center">
                <thead>
                    <tr>
                        <th scope="col">ลำดับ</th>
                        <th scope="col">เลขห้อง</th>
                        <th scope="col">ชื่อผู้เช่า</th>
                        <th scope="col">เลขบัตรประจำตัวประชาชน</th>
                        <th scope="col">เบอร์โทรศัพท์</th>
                        <th scope="col">วันที่เพิ่ม</th>
                        <th scope="col">ประเภทห้อง</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require_once('../config/connect.php');
                    $query = "SELECT users.*, room.* FROM users
                    INNER JOIN room ON room.room_id = users.room
                    WHERE users.status = 1 AND users.role = 2 ORDER BY room ASC";
                    $result = mysqli_query($conn, $query);
                    $count = 1;

                    if (mysqli_num_rows($result) > 0) {
                        foreach ($result as $row) {
                    ?>
                            <tr>
                                <th scope="row"><?= $count++; ?></th>
                                <td><?= $row['room_number']; ?></td>
                                <td><?= $row['fname']; ?> <?= $row['lname']; ?></td>
                                <td><?= $row['idCard']; ?></td>
                                <td><?= $row['tel']; ?></td>
                                <td><?= $row['create_date']; ?></td>
                                <td><?= $row['room_type']; ?></td>
                               
                            </tr>

                            <!-- EditUser Modal -->
                            <div class="modal fade" id="delUser<?= $row['id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">ลบข้อมูล</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <h5>คุณต้องการลบผู้ใช้ ใช่หรือไม่</h5>
                                        </div>
                                        <div class=" modal-footer">
                                            <form action="function.php" method="post">
                                                <input type="hidden" name="userId" value="<?= $row['id']; ?>">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                                                <button type="submit" name="delUser" class="btn btn-success">ตกลง</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- EndEditUSER Modal -->

                            <!-- EditUser Modal -->
                            <div class="modal fade" id="editUser<?= $row['id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">แก้ไข</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <form action="function.php" method="post">
                                                <div class="row">
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">username</label>
                                                            <input type="text" id="form3Example2" name="username" value="<?= $row['username']; ?>" class="form-control" / readonly>

                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">password</label>
                                                            <input type="text" id="form3Example2" name="password" value="<?= $row['password']; ?>" class="form-control" / readonly>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">ชื่อ</label>
                                                            <input type="text" id="form3Example2" name="fname" value="<?= $row['fname']; ?>" class="form-control" />

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">นามสกุล</label>
                                                            <input type="text" id="form3Example2" name="lname" value="<?= $row['lname']; ?>" class="form-control" />

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">เลขบัตรประจำตัวประชาชน</label>
                                                            <input type="text" id="form3Example2" name="idCard" value="<?= $row['idCard']; ?>" class="form-control" / readonly>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">เบอร์โทรศัพท์</label>
                                                            <input type="number" id="form3Example2" name="tel" value="<?= $row['tel']; ?>" class="form-control" />

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">ย้ายห้องผู้เช่า</label>
                                                            <select class="form-select" name="room_number" aria-label="Default select example" required>
                                                                <option selected value="<?= $row['room_id']; ?>"><?= $row['room_number']; ?></option>
                                                                <!-- เลือกห้องพักจากตาราง room และเลือกเฉพาะห้องที่ว่าง -->
                                                                <?php
                                                                $sql = "SELECT room_id, room_number FROM room WHERE room_status = 'ว่าง'";
                                                                $resultSql = mysqli_query($conn, $sql);

                                                                if ($resultSql) {
                                                                    foreach ($resultSql as $room) {
                                                                ?>
                                                                        <option value="<?= $room['room_id']; ?>"><?= $room['room_number']; ?></option>
                                                                <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">จำนวนผู้เข้าพัก/คน</label>
                                                            <select class="form-select" name="member" aria-label="Default select example" required>
                                                                <option selected value="<?= $row['member']; ?>"><?= $row['member']; ?></option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">สัญญาเช่า/เดือน</label>
                                                            <select class="form-select" name="no_rent" aria-label="Default select example" required>
                                                                <option selected value="<?= $row['no_rent']; ?>"><?= $row['no_rent']; ?></option>
                                                                <option value="3">3</option>
                                                                <option value="6">6</option>
                                                                <option value="12">12</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                        </div>
                                        <div class=" modal-footer">
                                            <input type="hidden" name="userId" value="<?= $row['id']; ?>">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                                            <button type="submit" name="editUser" class="btn btn-success">บันทึก</button>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- EndEditUSER Modal -->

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
                                                        <label class="form-label" for="form3Example2">username</label>
                                                        <input type="text" id="form3Example2" name="username" value="<?= $row['username']; ?>" class="form-control" / readonly>

                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">password</label>
                                                        <input type="text" id="form3Example2" name="password" value="<?= $row['password']; ?>" class="form-control" / readonly>

                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">ชื่อ</label>
                                                        <input type="text" id="form3Example2" name="fname" value="<?= $row['fname']; ?>" class="form-control" / readonly>

                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">นามสกุล</label>
                                                        <input type="text" id="form3Example2" name="lname" value="<?= $row['lname']; ?>" class="form-control" / readonly>

                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">เลขบัตรประจำตัวประชาชน</label>
                                                        <input type="text" id="form3Example2" name="idCard" value="<?= $row['idCard']; ?>" class="form-control" / readonly>

                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">เบอร์โทรศัพท์</label>
                                                        <input type="text" id="form3Example2" name="tel" value="<?= $row['tel']; ?>" class="form-control" / readonly>

                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">ข้อมูลห้อง</label>
                                                        <input type="text" id="form3Example2" name="room" value="<?= $row['room_number']; ?>" class="form-control" / readonly>

                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">จำนวนผู้เข้าพัก/คน</label>
                                                        <input type="text" id="form3Example2" name="member" value="<?= $row['member']; ?>" class="form-control" / readonly>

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
                                                        <label class="form-label" for="form3Example2">สัญญาเช่า/เดือน</label>
                                                        <input type="text" id="form3Example2" name="per_rent" value="<?= $row['no_rent']; ?>" class="form-control" / readonly>

                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">สำเนาบัตรประชาชน</label><br>
                                                        <img style="cursor: pointer;" width="100px" height="100px" src="../upload/<?= $row['copyIdcard']; ?>" alt="" data-bs-toggle="modal" data-bs-target="#showPic<?= $row['copyIdcard']; ?>">
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <div class="form-outline">
                                                        <label class="form-label" for="form3Example2">รูปห้อง</label><br>
                                                        <img style="cursor: pointer;" width="100px" height="100px" src="../upload/<?= $row['room_pic']; ?>" alt="" data-bs-toggle="modal" data-bs-target="#showPic<?= $row['room_pic']; ?>">
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                        <div class=" modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ตกลง</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Enddetails Modal -->

                            <!-- Modal Show รูป -->
                            <div class="modal fade" id="showPic<?= $row['copyIdcard']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">สำเนาบัตรประชาชน</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <img width="100%" height="100%" src="../upload/<?= $row['copyIdcard']; ?>" alt="รูปใหญ่">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Modal Show รูป -->
                            <div class="modal fade" id="showPic<?= $row['room_pic']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">สำเนาบัตรประชาชน</h5>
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

                    <?php

                        }
                    }
                    ?>
                </tbody>
            </table>
                    
                    

            

                </div>
                </div>
            

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
