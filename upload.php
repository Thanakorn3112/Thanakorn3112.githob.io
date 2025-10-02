<?php

session_start();
require_once('../config/connect.php');

//Scirpt Alert ไว้ใช้ในการแจ้งเตือน
echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';


if (isset($_POST['saveBill'])) {

    $payDate = date("Y-m-d");
    $payId = $_POST['payId'];
    $userId = $_POST['userId'];

    //สร้างตัวแปรวันที่เพื่อเอาไปตั้งชื่อไฟล์ใหม่
    $date1 = date("Ymd");
    //สร้างตัวแปรสุ่มตัวเลขเพื่อเอาไปตั้งชื่อไฟล์ที่อัพโหลดไม่ให้ชื่อไฟล์ซ้ำกัน
    $numrand = (mt_rand());
    $img_file = (isset($_POST['image']) ? $_POST['image'] : '');
    $upload = $_FILES['image']['name'];

    //มีการอัพโหลดไฟล์
    if ($upload != '') {

        //ตัดขื่อเอาเฉพาะนามสกุล
        $typefile = strrchr($_FILES['image']['name'], ".");

        //สร้างเงื่อนไขตรวจสอบนามสกุลของไฟล์ที่อัพโหลดเข้ามา
        if ($typefile == '.jpg' || $typefile  == '.jpeg' || $typefile  == '.png') {

            //โฟลเดอร์ที่เก็บไฟล์
            $path = "../upload/";
            //ตั้งชื่อไฟล์ใหม่เป็น สุ่มตัวเลข+วันที่
            $newname = $numrand . $date1 . $typefile;
            $path_copy = $path . $newname;
            //คัดลอกไฟล์ไปยังโฟลเดอร์
            move_uploaded_file($_FILES['image']['tmp_name'], $path_copy);

            $query = "UPDATE payment SET  `imgslip` = '$newname', `paydate` = '$payDate' WHERE `pay_id` = '$payId' ";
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
         window.location.href = "billroomuser.php";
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
         window.location.href = "billroomuser.php";
          }
        }); }, 1000);
         </script>';
            }
        }
    } else {
        echo '<script>
        setTimeout(function () { 
        swal({
          title: "อัปโหลดไม่สำเร็จ",         
          type: "error",
          confirmButtonText: "OK"
        },
        function(isConfirm){
          if (isConfirm) {
         window.location.href = "billroomuser.php";
          }
        }); }, 1000);
         </script>';
    }
}
