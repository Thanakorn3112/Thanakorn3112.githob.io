<?php
session_start();
require_once('../config/connect.php');

//Scirpt Alert ไว้ใช้ในการแจ้งเตือน
echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';



if (isset($_POST['saveBill'])) {
    $userId = $_POST['userId'];
    $roomId = $_POST['roomId'];
    $month = $_POST['month'];
    $bill_elec = $_POST['bill_elec'];
    $bill_water = $_POST['bill_water'];
    $bill_result = $_POST['bill_result'];
    $paySatus = "ยังไม่ได้ชำระ";

    $sql = "INSERT INTO `payment`(`pay_id`, `user_id`, `room_id`, `imgslip`, `month`, `bill_elec`, `bill_water`, `bill_result`, `paystatus`, `paydate`)
    VALUES ('','$userId','$roomId','','$month','$bill_elec','$bill_water','$bill_result','$paySatus','')";
    $result = mysqli_query($conn, $sql);

    if($result){
        echo '<script>
        setTimeout(function () { 
        swal({
          title: "บันทึกสำเร็จ",         
          type: "success",
          confirmButtonText: "OK"
        },
        function(isConfirm){
          if (isConfirm) {
         window.location.href = "billroomadmin.php";
          }
        }); }, 1000);
         </script>';
    } else {
        echo '<script>
        setTimeout(function () { 
        swal({
          title: "บันทึกไม่สำเร็จ",         
          type: "error",
          confirmButtonText: "OK"
        },
        function(isConfirm){
          if (isConfirm) {
         window.location.href = "billroomadmin.php";
          }
        }); }, 1000);
         </script>';
    }
}
