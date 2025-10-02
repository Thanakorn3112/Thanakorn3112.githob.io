<?php 

//ประกาศ session เพื่อเก็บค่าในการ login
session_start();

//เรียกใช้ไฟล์ที่เชื่อมต่อกับฐานข้อมูล
require_once('../config/connect.php');

//Scirpt Alert ไว้ใช้ในการแจ้งเตือน
echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';


if(isset($_POST['savePay'])){
    $userId = $_POST['userId'];
    $payId = $_POST['payId'];
  
    $sql = "UPDATE payment SET paystatus = 'ชำระแล้ว' WHERE pay_id = '$payId' ";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo '<script>
        setTimeout(function () { 
        swal({
          title: "บันทึกสำเร็จ",         
          type: "success",
          confirmButtonText: "OK"
        },
        function(isConfirm){
          if (isConfirm) {
         window.location.href = "list_pay.php";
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
         window.location.href = "list_pay.php";
          }
        }); }, 1000);
         </script>';
      }
}
