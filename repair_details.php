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
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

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

        .button {
            padding: 5px;
            background-color: red;
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            border-bottom-left-radius: 10px;
            border-bottom-right-radius: 10px;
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
                        <th scope="col">ลำดับ</th>
                        <th scope="col">รายการแจ้งซ่อม</th>
                        <th scope="col">รูปแจ้งซ่อม</th>
                        <th scope="col">วันที่แจ้ง</th>
                        <th scope="col">สถานะ</th>
                        <th scope="col">action</th>

                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM repair WHERE user_Id = '" . $_SESSION['id'] . "' ";
                    $result = mysqli_query($conn, $query);
                    $count = 1;

                    if (mysqli_num_rows($result) > 0) {
                        foreach ($result as $row) {
                    ?>
                            <tr>
                                <th scope="row"><?= $count++; ?></th>
                                <td><?= $row['repair_name']; ?></td>
                                <td>
                                    <img style="cursor: pointer;" width="50px" height="50px" src="../upload/<?= $row['repair_pic']; ?>" alt="รูปห้อง" data-bs-toggle="modal" data-bs-target="#showPic<?= $row['repair_pic']; ?>">
                                </td>
                                <td><?= $row['create_date']; ?></td>

                                <?php
                                // กำหนดสีตามค่าของ repair_status
                                $color = ($row['repair_status'] == 'รอตรวจสอบ') ? 'red' : (($row['repair_status'] == 'กำลังดำเนินการ') ? 'orange' : (($row['repair_status'] == 'ตรวจสอบแล้ว') ? 'green' : 'gray'));

                                ?>
                                <td style="color: <?= $color; ?>">
                                    <?= htmlspecialchars($row['repair_status']); ?>
                                </td>

                                <td>
                                    <?php if ($row['repair_status'] == 'รอตรวจสอบ'): ?>
                                        <form class="cancelForm" method="POST" action="update_status.php">
                                            <!-- ซ่อน input เพื่อส่งค่า repair_id -->
                                            <input type="hidden" name="repair_id" value="<?= $row['repair_id']; ?>">

                                            <!-- ปุ่มยกเลิกที่อยู่ภายในฟอร์ม -->
                                            <button type="button" class="button cancel-btn confirmCancelBtn">
                                                <span>ยกเลิก</span>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>

                            </tr>
                            <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
                            <script>
                                document.querySelectorAll('.confirmCancelBtn').forEach(function(button) {
                                    button.addEventListener('click', function(e) {
                                        const form = this.closest('.cancelForm'); // เลือกฟอร์มที่ใกล้ที่สุด

                                        swal({
                                                title: "คุณแน่ใจหรือไม่?",
                                                text: "ต้องการยกเลิกรายการนี้ใช่หรือไม่?",
                                                icon: "warning",
                                                buttons: true,
                                                dangerMode: true,
                                            })
                                            .then((willCancel) => {
                                                if (willCancel) {
                                                    form.submit(); // ส่งฟอร์มที่เกี่ยวข้องกับปุ่มนี้
                                                }
                                            });
                                    });
                                });
                            </script>


                            <script>
                                $.ajax({
                                    url: 'update_status.php',
                                    type: 'POST',
                                    data: {
                                        repair_id: repairId
                                    },
                                    success: function(response) {
                                        alert(response); // แสดงข้อความจาก PHP
                                        location.reload(); // รีเฟรชหน้าเว็บ
                                    },
                                    error: function(xhr, status, error) {
                                        console.error('Error:', error);
                                    }
                                });
                            </script>

                            <!-- Modal Show รูป -->
                            <div class="modal fade" id="showPic<?= $row['repair_pic']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">รูปห้องพัก</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <img width="100%" height="100%" src="../upload/<?= $row['repair_pic']; ?>" alt="รูปใหญ่">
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
</body>
<footer class="bg-light text-center text-lg-start">
    <!-- Copyright -->
    <div class="text-center p-1" style="background-color: rgba(0, 0, 0, 0.2);">
        © 2020 Copyright:
        <a class="text-dark" href="https://mdbootstrap.com/">MDBootstrap.com</a>
    </div>
    <!-- Copyright -->
</footer>

</html>