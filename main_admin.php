<?php

//ประกาศ session เพื่อเก็บค่าในการ login
session_start();

//เรียกใช้ไฟล์ที่เชื่อมต่อกับฐานข้อมูล
require_once('../config/connect.php');

try {
    // เชื่อมต่อฐานข้อมูล (แก้ไข DSN)
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // นับจำนวนคำร้องที่ยังไม่ได้อ่าน
    $stmt = $pdo->prepare("SELECT COUNT(*) AS unread_count FROM repair WHERE repair_status IN ('รอตรวจสอบ','กำลังดำเนินการ')");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $unreadCount = $result['unread_count'];
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

// ย้ายห้อง
try {
    // เชื่อมต่อฐานข้อมูล (แก้ไข DSN)
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // นับจำนวนคำร้องที่ยังไม่ได้อ่าน
    $stmt = $pdo->prepare("SELECT COUNT(*) AS unread_count FROM change_room WHERE change_status = 'รอตรวจสอบ '");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $unreadCount2 = $result['unread_count'];
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <header>
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <!-- <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> -->

        <!-- ============= homePage ============= -->
        <div *ngIf="!isLogin">
            <nav class="navbar navbar-expand-lg navbar-light  p-3 mb-2 bg-info">
                <!-- <a class="navbar-brand" href="#">Navbar</a> -->
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mr-auto">

                        <li class="nav-item active">
                            <a class="nav-link" href="room_details.php">จัดการห้อง </a>
                        </li>
                        <li class="nav-item notification">
                            <a class="nav-link" href="repair.php">แจ้งซ่อม</a>
                            <?php if ($unreadCount > 0): ?>
                                <span class="badge"><?php echo $unreadCount; ?></span>
                            <?php endif; ?>
                        </li>



                        <li class="nav-item active notification">
                            <a class="nav-link" href="moveroomadmin.php">แจ้งย้ายห้อง </a>
                            <?php if ($unreadCount2 > 0): ?>
                                <span class="badge"><?php echo $unreadCount2; ?></span>
                            <?php endif; ?>
                        </li>
                        <li class="nav-item active notification">
                            <a class="nav-link" href="billroomadmin.php">แจ้งบิลเก็บค่าห้อง </a>
                            <!-- <?php if ($unreadCount > 0): ?>
            <span class="badge"><?php echo $unreadCount; ?></span>
        <?php endif; ?> -->
                        </li>
                        <li class="nav-item active ">
                            <a class="nav-link" href="browse reports.php">เรียกดูรายงาน </a>

                        </li>
                        <div class="gap-30">
                            <li class="nav-item active ms-auto">
                                <a class="nav-link  justify-content-end" href="message.php">
                                    <i class="fa-solid fa-envelope mess"></i>
                                </a>
                            </li>
                        </div>

                        <!-- <li class="nav-item dropdown"> -->
                    </ul>
                </div>
            </nav>
    </header>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หอพักหญิงปรัญญาเทวี</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css" integrity="sha384-b6lVK+yci+bfDmaY1u0zE8YYJt0TZxLEAFyYSLHId4xoVvsrQu3INevFKo+Xir8e" crossorigin="anonymous">

    <style>
        .mess {
            font-size: 30px;
           
        }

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

        /* CSS สำหรับแสดงไอคอนแจ้งเตือน */
        .notification {
            position: relative;
            display: inline-block;
        }

        .notification .icon {
            font-size: 30px;
            /* ขนาดไอคอน */
            color: #333;
        }

        .notification .badge {
            position: absolute;
            top: -10px;
            right: -10px;
            padding: 5px 10px;
            border-radius: 50%;
            background-color: red;
            color: white;
            font-size: 14px;
        }
    </style>
</head>


<body>

    <!-- Modal -->
    <div class="modal fade" id="addUser" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">เพิ่มข้อมูลสมาชิก</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="function.php" method="post" enctype="multipart/form-data">
                        <div class="row">

                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example1">username</label>
                                    <input type="text" id="form3Example1" name="username" class="form-control" / required>

                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example1">password</label>
                                    <input type="password" id="form3Example1" name="password" class="form-control" / required>

                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example1">ชื่อ</label>
                                    <input type="text" id="form3Example1" name="firstname" class="form-control" / required>

                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example1">สกุล</label>
                                    <input type="text" id="form3Example1" name="lastname" class="form-control" / required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example2">เลขบัตรประจำตัวประชาชน</label>
                                    <input type="number" id="form3Example2" name="idCard" class="form-control" / required>

                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example2">เบอร์โทรศัพท์</label>
                                    <input type="number" id="form3Example2" name="tel" class="form-control" / required>

                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example2">ห้องพัก</label>
                                    <select class="form-select" name="room_number" aria-label="Default select example" required>
                                        <option selected>เลือกห้องผู้เช่า</option>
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
                                        <option selected>เลือกจำนวนผู้เช่า</option>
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
                                        <option selected>สัญญาเช่า/เดือน</option>
                                        <option value="3">3</option>
                                        <option value="6">6</option>
                                        <option value="12">12</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <label class="form-label" for="form3Example2">สำเนาบัตรประชาชน</label>
                                    <input type="file" id="myFile" name="upload" required>
                                </div>
                            </div>

                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="addUser" class="btn btn-success">บันทึก</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal -->

    <div class="row d-flex justify-content-center">
        <div class="col-lg-10">
            <div class="title" style="background-image: url('https://s.isanook.com/wo/0/ud/42/210425/210425-thumbnail.jpg?ip/crop/w1200h700/q80/webp'); background-size: cover; background-position: center; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); padding: 60px;">
                <h1 class="fw-bold mb-5 text-dark text-center text-white">หอพักหญิงปรัญญาเทวี</h1>
            </div>

        </div>

        <div class="col-lg-10">

            <div class="add_btn">
                <div class="item1">
                    <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#addUser">เพิ่มสมาชิก</button>
                    <!-- <a href="room_details.php">
                        <button class="btn btn-warning" type="button">จัดการห้อง</button>
                    </a>
                    <a href="repair.php">
                        <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#xampleModal">แจ้งซ่อม</button>
                    </a>
                    <a href="moveroomadmin.php">
                        <button class="btn btn-info" type="button" data-bs-toggle="modal" data-bs-target="#xampleModal">แจ้งย้ายห้อง</button>
                    </a>
                    <a href="billroomadmin.php">
                        <button class="btn btn-danger" type="button" data-bs-toggle="modal" data-bs-target="#xampleModal">แจ้งบิลเก็บค่าห้อง</button>
                    </a>
                    <a href="browse reports.php">
                        <button class="btn btn-secondary" type="button" data-bs-toggle="modal" data-bs-target="#xampleModal">เรียกดูรายงาน</button>
                    </a> -->

                </div>
                <div class="item2">
                    <div class="btn-group">

                        <!-- <div class="icon"><i class="bi bi-person-circle"></i></div> -->
                        <label type="button" class="btn btn-warning"><?= $_SESSION["fname"]; ?> <?= $_SESSION["lname"]; ?></label>
                        <button type="button" class="btn btn-warning dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="visually-hidden">Toggle Dropdown</span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a href="admin_details.php" class="dropdown-item" href="#">ข้อมูลส่วนตัว</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="function.php?admin_logout">ออกจากระบบ</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <table class="table table-striped table-hover text-center">
                <thead>
                    <tr>
                        <th scope="col">ลำดับ</th>
                        <th scope="col">เลขห้อง</th>
                        <th scope="col">ชื่อผู้เช่า</th>
                        <th scope="col">เบอร์โทรศัพท์</th>
                        <th scope="col">วันที่เพิ่ม</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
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
                                <td><?= $row['tel']; ?></td>
                                <td><?= $row['create_date']; ?></td>
                                <td>
                                    <button data-bs-toggle="modal" data-bs-target="#details<?= $row['id']; ?>" class="btn btn-info">รายละเอียด</button>
                                    <button data-bs-toggle="modal" data-bs-target="#editUser<?= $row['id']; ?>" class="btn btn-warning">แก้ไข</button>
                                    <button data-bs-toggle="modal" data-bs-target="#delUser<?= $row['id']; ?>" class="btn btn-danger">ลบ</button>
                                    <!-- <a href="function.php?delUser=<?= $row['id']; ?>"><button class="btn btn-danger">ลบ</button></a> -->
                                </td>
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
                                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ยกเลิก</button>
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
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ยกเลิก</button>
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
                                            <button type="button" class="btn btn-success" data-bs-dismiss="modal">ตกลง</button>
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
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ปิด</button>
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
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ปิด</button>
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