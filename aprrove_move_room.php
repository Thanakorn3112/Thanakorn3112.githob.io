<?php
session_start();
require_once('../config/connect.php');

//Scirpt Alert ไว้ใช้ในการแจ้งเตือน
echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';


if (isset($_POST['saveChange'])) {
    $userId = $_POST['userId'];
    $oldRoomId = $_POST['oldRoomId'];
    $newRoomId = $_POST['newRoomId'];
    $changeId = $_POST['changeId'];
    $change_status = $_POST['change_status'];

    if ($change_status == "อนุมัติ") {

        //setห้องเดิมให้เป็นสถานะว่าง
        $approve = "UPDATE room SET room_status = 'ว่าง' WHERE room_id = '$oldRoomId' ";
        $resApprove = mysqli_query($conn, $approve);
    
        //set ห้องใหม่
        $newRoomApp = "UPDATE room SET room_status = 'ไม่ว่าง' WHERE room_id = '$newRoomId' ";       
        $resnewRoomApp = mysqli_query($conn, $newRoomApp);

        //update ข้อมูลของผู้เช่า
        $userUpdate  = "UPDATE users SET room = '$newRoomId' WHERE id = '$userId' ";    
        $resUserUpdate = mysqli_query($conn, $userUpdate);

        //update ว่าอนุมัติแล้ว
        $cApprove = "UPDATE change_room SET change_status = '$change_status' WHERE change_id = '$changeId' ";
        $resultC = mysqli_query($conn, $cApprove);

        if ($resApprove && $resnewRoomApp && $resUserUpdate && $resultC) {
            echo '<script>
            setTimeout(function () { 
            swal({
              title: "บันทึกสำเร็จ",         
              type: "success",
              confirmButtonText: "OK"
            },
            function(isConfirm){
              if (isConfirm) {
             window.location.href = "moveroomadmin.php";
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
         window.location.href = "moveroomadmin.php";
          }
        }); }, 1000);
         </script>';
        }
    } else {

        $notApprove = "UPDATE change_room SET change_status = '$change_status' WHERE change_id = '$changeId' ";
        $resultNot = mysqli_query($conn, $notApprove);

        if ($resultNot) {
            echo '<script>
        setTimeout(function () { 
        swal({
          title: "บันทึกสำเร็จ",         
          type: "success",
          confirmButtonText: "OK"
        },
        function(isConfirm){
          if (isConfirm) {
         window.location.href = "moveroomadmin.php";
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
         window.location.href = "moveroomadmin.php";
          }
        }); }, 1000);
         </script>';
        }
    }
}
