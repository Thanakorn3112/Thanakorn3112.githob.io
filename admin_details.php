<?php

session_start();
require_once('../config/connect.php');

$query = "SELECT * FROM users WHERE role = 1";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หอพักหญิงปรัญญาเทวี</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100%;
            background: aliceblue;
        }

        .edt {
            text-align: left !important;
        }
    </style>
</head>

<body>


    <!-- <div class="container"> -->
    <!-- Section: Design Block -->
    <section class="text-center">
        <!-- Background image -->
        <div class="p-1 bg-image" style="
                background-image: url('https://media.discordapp.net/attachments/1135048201485942836/1135256497241206804/5e9135ddc097194dac6e1375076d893d.jpg?width=703&height=505') ;
                background-size: cover;
                width: auto;
                height: 100px;">
        </div>
        <!-- Background image -->

        <div class="card mx-4 mx-md-5 shadow-5-strong" style="
                margin-top: -50px;
                background: hsla(0, 0%, 100%, 0.8);              
                ">
            <div class="card-body py-5 px-md-5">

                <div class="row d-flex justify-content-center">
                    <div class="col-lg-8" style="border-radius: 10px;">
                        <h2 class="fw-bold mb-5">ข้อมูลส่วนตัว</h2>
                        <?php
                        foreach ($result as $row) {
                        ?>

                            <div class="edt">
                                <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#edt<?= $row['id']; ?>">แก้ไข</button>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-outline">
                                        <label class="form-label">Username</label>
                                        <center><input type="text" value="<?= $row['username']; ?>" class="form-control" readonly></center>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="form-outline">
                                        <label class="form-label">Password</label>
                                        <center><input type="text" value="<?= $row['password']; ?>" class="form-control" readonly></center>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-outline">
                                        <label class="form-label">ชื่อ</label>
                                        <center><input type="text" value="<?= $row['fname']; ?>" class="form-control" readonly></center>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="form-outline">
                                        <label class="form-label">สกุล</label>
                                        <center><input type="text" value="<?= $row['lname']; ?>" class="form-control" readonly></center>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-outline">
                                        <label class="form-label">บัตรประชาชน</label>
                                        <center><input type="text" value="<?= $row['idCard']; ?>" class="form-control" readonly></center>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="form-outline">
                                        <label class="form-label">เบอร์โทร</label>
                                        <center><input type="text" value="<?= $row['tel']; ?>" class="form-control" readonly></center>
                                    </div>
                                </div>
                            </div>
                            <!-- Modal -->
                            <div class="modal fade" id="edt<?= $row['id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">แก้ไขข้อมูลส่วนตัว</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="function.php" method="post">
                                                <div class="row">
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label">ชื่อ</label>
                                                            <center><input type="text" name="fname" value="<?= $row['fname']; ?>" class="form-control"></center>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label">สกุล</label>
                                                            <center><input type="text" name="lname" value="<?= $row['lname']; ?>" class="form-control"></center>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label">บัตรประชาชน</label>
                                                            <center><input type="number" name="idCard" value="<?= $row['idCard']; ?>" class="form-control"></center>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label">เบอร์โทร</label>
                                                            <center><input type="number" name="tel" value="<?= $row['tel']; ?>" class="form-control"></center>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                        <div class="modal-footer">
                                            <input type="hidden" name="adminId" value="<?= $row['id']; ?>">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ยกเลิก</button>
                                            <button type="submit" name="editAdmin" class="btn btn-success">บันทึก</button>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                        <?php
                        }
                        ?>

                        <a href="main_admin.php"><button type="button" name="login" class="btn btn-dark btn-block mb-4">
                                กลับหน้าแรก
                            </button></a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Section: Design Block -->
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>