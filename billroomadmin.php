<?php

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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หอพักหญิงปรัญญาเทวี</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css" integrity="sha384-b6lVK+yci+bfDmaY1u0zE8YYJt0TZxLEAFyYSLHId4xoVvsrQu3INevFKo+Xir8e" crossorigin="anonymous">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

        <div class="col-lg-10">

            <div class="add_btn">
                <div class="item1">
                <div class="btn-group">
                        <a href="main_admin.php"><label type="button" class="btn btn-warning">กลับหน้าแรก</label></a>
                    </div>
                </div>
                <div class="item2">
                    
                    <div class="btn-group">
                        <a href="list_pay.php"><label type="button" class="btn btn-warning">รายการ</label></a>
                    </div>
                </div>
            </div>

            <table class="table table-striped table-hover text-center">
                <thead>
                    <tr>
                        <th scope="col">ลำดับ</th>
                        <th scope="col">เลขห้อง</th>
                        <th scope="col">ชื่อผู้เช่า</th>
                        <th scope="col"></th>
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
                                <td>
                                    <button data-bs-toggle="modal" data-bs-target="#details<?= $row['id']; ?>" class="btn btn-info">แจ้งบิล</button>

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
                                            <form action="saveBill.php" method="post" id="sumForm">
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
                                                            <select class="form-select" name="month" aria-label="Default select example" required>
                                                                <option selected>เลือกเดือน</option>
                                                                <?php
                                                                foreach ($months as $key => $value) {
                                                                    $selected = $key == date('M') ? 'Selected' : '';
                                                                    echo "<Option value=\"{$key}\" {$selected}>{$value}</option>";
                                                                }
                                                                ?>
                                                            </select>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">ค่าเช่า/บาท</label>
                                                            <input type="text" id="rent" name="rent" value="<?= $row['room_price']; ?>" class="form-control" / readonly>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">ค่าไฟ/บาท</label>
                                                            <input type="number" id="bill_elec" step="any" name="bill_elec" class="form-control" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">ค่าน้ำ/บาท</label>
                                                            <input type="number" id="bill_water" step="any" name="bill_water" class="form-control" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">รวมทั้งหมด/บาท</label>
                                                            <input type="text" id="result" name="bill_result" class="form-control">
                                                        </div>
                                                    </div>

                                                </div>

                                        </div>
                                        <div class=" modal-footer">
                                            <input type="hidden" name="userId" value="<?= $row['id']; ?>">
                                            <input type="hidden" name="roomId" value="<?= $row['room_id']; ?>">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ยกเลิก</button>
                                            <button type="submit" class="btn btn-success" name="saveBill">บันทึก</button>
                                        </div>
                                        </form>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const rentInput = document.getElementById('rent');
        const billElecInput = document.getElementById('bill_elec');
        const billWaterInput = document.getElementById('bill_water');
        const resultInput = document.getElementById('result');
        // Function to update the total bill in real-time
        function updateTotalBill() {
            const rent = parseFloat(rentInput.value) || 0;
            const billElec = parseFloat(billElecInput.value) || 0;
            const billWater = parseFloat(billWaterInput.value) || 0;
            const totalBill = rent + billElec + billWater;
            resultInput.value = totalBill.toFixed(2); // Display with 2 decimal places
        }

        // Add event listeners to input fields
        rentInput.addEventListener('input', updateTotalBill);
        billElecInput.addEventListener('input', updateTotalBill);
        billWaterInput.addEventListener('input', updateTotalBill);
    </script>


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