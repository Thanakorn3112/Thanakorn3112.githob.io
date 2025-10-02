<?php

//ประกาศ session เพื่อเก็บค่าในการ login
session_start();

//เรียกใช้ไฟล์ที่เชื่อมต่อกับฐานข้อมูล
require_once('../config/connect.php');

//Scirpt Alert ไว้ใช้ในการแจ้งเตือน
echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';

// logout
if (isset($_GET['userLogout'])) {
  session_start(); //to ensure you are using same session
  session_destroy(); //destroy the session
  header("location:../login.php"); //to redirect back to "index.php" after logging out
  exit();
}

//แจ้งซ่อม
if (isset($_POST['repair'])) {
  $userId = $_POST['userId'];
  $roomId = $_POST['roomId'];
  $inputRepair = $_POST['inputRepair'];
  $status = "รอตรวจสอบ";
  $create_date = date("Y-m-d");

  //สร้างตัวแปรวันที่เพื่อเอาไปตั้งชื่อไฟล์ใหม่
  $date1 = date("Ymd");
  //สร้างตัวแปรสุ่มตัวเลขเพื่อเอาไปตั้งชื่อไฟล์ที่อัพโหลดไม่ให้ชื่อไฟล์ซ้ำกัน
  $numrand = (mt_rand());
  $img_file = (isset($_POST['upload']) ? $_POST['upload'] : '');
  $upload = $_FILES['upload']['name'];

  //มีการอัพโหลดไฟล์
  if ($upload != '') {

    //ตัดขื่อเอาเฉพาะนามสกุล
    $typefile = strrchr($_FILES['upload']['name'], ".");

    //สร้างเงื่อนไขตรวจสอบนามสกุลของไฟล์ที่อัพโหลดเข้ามา
    if ($typefile == '.jpg' || $typefile  == '.jpeg' || $typefile  == '.png') {

      //โฟลเดอร์ที่เก็บไฟล์
      $path = "../upload/";
      //ตั้งชื่อไฟล์ใหม่เป็น สุ่มตัวเลข+วันที่
      $newname = $numrand . $date1 . $typefile;
      $path_copy = $path . $newname;
      //คัดลอกไฟล์ไปยังโฟลเดอร์
      move_uploaded_file($_FILES['upload']['tmp_name'], $path_copy);

      $query = "INSERT INTO `repair` (`repair_id`, `repair_name`, `repair_pic`, `user_Id`, `room_Id`, `repair_status`, `create_date`) 
            VALUES ('', '$inputRepair', '$newname', '$userId', '$roomId', '$status', '$create_date');";
      $result = mysqli_query($conn, $query);

      if ($result) {
        echo '<script>
                setTimeout(function () { 
                swal({
                  title: "บันทึกรายการสำเร็จ",         
                  type: "success",
                  confirmButtonText: "OK"
                },
                function(isConfirm){
                  if (isConfirm) {
                 window.location.href = "repair.php";
                  }
                }); }, 1000);
                 </script>';
      } else {
        echo '<script>
                setTimeout(function () { 
                swal({
                  title: "บันทึกรายการไม่สำเร็จ",         
                  type: "error",
                  confirmButtonText: "OK"
                },
                function(isConfirm){
                  if (isConfirm) {
                 window.location.href = "repair.php";
                  }
                }); }, 1000);
                 </script>';
      }
    }
  }
}

//แจ้งย้ายห้อง
if (isset($_POST['changeRoom'])) {
  $userId = $_POST['userId'];
  $roomId = $_POST['roomId'];
  $oldRoom = $_POST['oldRoom'];
  $oldRoomNumber = $_POST['oldRoomNumber'];
  $room_number = $_POST['room_number'];
  $changeStatus = "รอตรวจสอบ";
  $create_date = date("Y-m-d");

  $sql = "INSERT INTO `change_room`
          (`change_id`, 
          `user_Id`, 
          `room_Id`,
          `room_number`,  
          `oldRoom_Id`,  
          `oldRoomNumber`,  
          `change_status`, 
          `create_date`) 
          VALUES 
          ('',
          '$userId',
          '$roomId',
          '$room_number',
          '$oldRoom',
          '$oldRoomNumber',
          '$changeStatus',
          '$create_date')";
  $result = mysqli_query($conn, $sql);

  if ($result) {
    echo '<script>
    setTimeout(function () { 
    swal({
      title: "บันทึกรายการสำเร็จ",         
      type: "success",
      confirmButtonText: "OK"
    },
    function(isConfirm){
      if (isConfirm) {
     window.location.href = "move_room.php";
      }
    }); }, 1000);
     </script>';
  } else {
    echo '<script>
    setTimeout(function () { 
    swal({
      title: "บันทึกรายการไม่สำเร็จ",         
      type: "error",
      confirmButtonText: "OK"
    },
    function(isConfirm){
      if (isConfirm) {
     window.location.href = "move_room.php";
      }
    }); }, 1000);
     </script>';
  }
}
