<!-- //รายงานห้องพัก -->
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
                <h1 class="fw-bold mb-5 text-warning text-center p-3 mb-2 bg-secondary text-info">รายละเอียดแจ้งซ่อม</h1>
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
                        <th scope="col">รายการแจ้งซ่อม</th>
                        <th scope="col">วันที่แจ้ง</th>
                        <th scope="col">สถานะ</th>
                        <th scope="col">รูป</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require_once('../config/connect.php');
                    $query = "SELECT * FROM `repair` INNER JOIN room ON room.room_id = repair.room_Id ORDER BY repair.repair_id DESC";
                    $result = mysqli_query($conn, $query);
                    $count = 1;

                    if (mysqli_num_rows($result) > 0) {
                        foreach ($result as $row) {
                    ?>
                            <tr>
                                <th scope="row"><?= $count++; ?></th>
                                <td><?= $row['room_number']; ?></td>
                                <td><?= $row['repair_name']; ?></td>
                                <!-- <td>
                                    <img style="cursor: pointer;" width="50px" height="50px" src="../upload/<?= $row['repair_pic']; ?>" alt="รูปห้อง" data-bs-toggle="modal" data-bs-target="#showPic<?= $row['repair_pic']; ?>">
                                </td> -->
                                <td><?= $row['create_date']; ?></td>
                                <td><?= $row['repair_status']; ?></td>
                                
                                <td>
                                    <img style="cursor: pointer;" width="50px" height="50px" src="../upload/<?= $row['repair_pic']; ?>" alt="รูปห้อง" data-bs-toggle="modal" data-bs-target="#showPic<?= $row['repair_pic']; ?>">
                                </td>
                                <!-- <td><button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#showDetails<?= $row['repair_id']; ?>">รายละเอียด</button></td> -->
                            </tr>

                            <!-- Modal Show รูป -->
                            <div class="modal fade" id="showPic<?= $row['repair_id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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


                            <!-- Modal  -->
                            <div class="modal fade" id="showDetails<?= $row['repair_id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">รายละเอียดการแจ้งซ่อม</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="function.php" method="post">
                                                <div class="row">
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">รหัสแจ้งซ่อม</label>
                                                            <input type="text" id="form3Example2" value="<?= $row['room_number']; ?>" class="form-control" / readonly>

                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">รายการแจ้งซ่อม</label>
                                                            <input type="text" id="form3Example2" value="<?= $row['repair_name']; ?>" class="form-control" / readonly>

                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">วันที่แจ้งซ่อม</label>
                                                            <input type="text" id="form3Example2" value="<?= $row['create_date']; ?>" class="form-control" / readonly>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">สถานะ</label>
                                                            <select class="form-select" name="repair_status" aria-label="Default select example" required>
                                                                <option selected value="<?= $row['repair_status']; ?>"><?= $row['repair_status']; ?></option>
                                                                <option value="ตรวจสอบแล้ว">ตรวจสอบแล้ว</option>
                                                            </select>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-12 mb-4">
                                                        <div class="form-outline">
                                                            <label class="form-label" for="form3Example2">รูปที่แจ้งซ่อม</label><br>
                                                            <div class="pic text-center">
                                                                <img style="cursor: pointer; width: 600px; height: 400px;" src="../upload/<?= $row['repair_pic']; ?>" alt="รูปแจ้งซ่อม">
                                                            </div>

                                                        </div>
                                                    </div>

                                                </div>

                                        </div>

                                        <div class=" modal-footer">
                                            <input type="hidden" name="repair_id" value="<?= $row['repair_id']; ?>">
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ปิด</button>
                                            <button type="subnmit" name="saveRepair" class="btn btn-success" data-bs-dismiss="modal">บันทึก</button>
                                        </div>
                                        </form>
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