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

        .delt {
            margin-top: -20px;
            margin-left: 50px;
            padding: 20px;
        }

        .content {
            padding: 5%;
        }

        .head {
            padding: 20px;
            margin-left: 50px;
            margin-right: 50px;
            height: 80px;
            background: #eee;
            display: flex;
            align-items: center;
        }

        .head label {
            font-size: 24px;
            font-weight: 700;
        }

        .head input {
            margin-left: 16px;
            font-size: 20px;
            width: 500px;
        }

        .img {
            padding: 20px;
            margin-left: 50px;
            margin-right: 50px;
            background: #eee;
            margin-top: 20px;
            height: 400px;
            text-align: center;
        }

        .item1 {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        i {
            font-size: 160px;
        }

        .item1 label {
            margin-left: 10px;
            font-size: 20px;
            font-weight: 700;
        }

        .footer {
            padding: 20px;
            margin-left: 50px;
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
    </div>

    <div class="main">
        <div class="person">
            <a href="main_user.php"><button class="btn btn-warning">กลับหน้าแรก</button></a>
        </div>

        <div class="delt">
            <a href="repair_details.php"><button type="button" class="btn btn-info">รายละเอียดการแจ้งซ่อม</button></a>
        </div>

        <?php
        $query = "SELECT * FROM users WHERE id = '" . $_SESSION["id"] . "' ";
        $result = mysqli_query($conn, $query);

        if ($result) {
            foreach ($result as $row) {
        ?>
                <form action="function.php" method="post" enctype="multipart/form-data">
                    <div class="head">
                        <label>แจ้งรายการซ่อม</label>
                        <input type="text" name="inputRepair" placeholder="แจ้งซ่อม..">
                    </div>

                    <div class="img">
                        <div class="item1">
                            <i class="bi bi-camera"></i>
                            <label for="">แทรกรูปภาพ</label><br>
                        </div>
                        <input type="file" id="myFile" name="upload">
                    </div>

                    <div class="footer">
                        <input type="hidden" name="userId" value="<?= $row['id']; ?>">
                        <input type="hidden" name="roomId" value="<?= $row['room']; ?>">
                        <button type="submit" name="repair" class="btn btn-success">บันทึก</button>
                    </div>
                </form>

        <?php
            }
        }
        ?>
    </div>

</body>

</html>