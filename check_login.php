<?php

//ประกาศ session เพื่อเก็บค่าในการ login
session_start();

//เรียกใช้ไฟล์ที่เชื่อมต่อกับฐานข้อมูล
require_once('config/connect.php');

//Scirpt Alert ไว้ใช้ในการแจ้งเตือน
echo '<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>';
echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>';
echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';

///


///
//รับค่าจาก Form Login
if (isset($_POST['login'])) {

  //เก็บค่าจาก Form ไว้ในตัวแปร
  $username = $_POST['username'];
  $password = $_POST['password'];

  //Query เพื่อเช็คว่ามี username นี้ในระบบหรือยัง
  $query = "SELECT * FROM users WHERE username = '$username' AND status = 1";
  $result = mysqli_query($conn, $query);

  //ถ้ามีแล้วให้ fetch ข้อมูลเก็บไว้ใน session
  if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {

      $_SESSION["id"] = $row['id'];
      $_SESSION["username"] = $row['username'];
      $_SESSION["password"] = $row['password'];
      $_SESSION["fname"] = $row['fname'];
      $_SESSION["lname"] = $row['lname'];

      //เช็ครหัสผ่านที่กรอกเข้ามากับฐานข้อมูลว่าตรงกันไหม ถ้าไม่ตรงให้กลับไปที่หน้า login
      if ($row['password'] != $password) {
        echo '<script>
                setTimeout(function () { 
                swal({
                  title: "password ไม่ถูกต้อง",           
                  type: "error",
                  confirmButtonText: "OK"
                },
                function(isConfirm){
                  if (isConfirm) {
                 window.location.href = "login.php";
                  }
                }); }, 1000);
                 </script>';
      }
      //ถ้าตรงและเป็น admin ให้ไปที่หน้า main_admin
      else if ($row['password'] = $password) {

        if ($row['role'] == 1) {
          echo '<script>
                    setTimeout(function () { 
                    swal({
                      title: "เข้าสู่ระบบสำเร็จ",           
                      type: "success",
                      confirmButtonText: "OK"
                    },
                    function(isConfirm){
                      if (isConfirm) {
                     window.location.href = "admin/main_admin.php";
                      }
                    }); }, 1000);
                     </script>';
        }
        //ถ้าตรงและเป็น user ให้ไปที่หน้า main_user
        else if ($row['role'] == 2) {
          echo '<script>
                    setTimeout(function () { 
                    swal({
                      title: "เข้าสู่ระบบสำเร็จ",           
                      type: "success",
                      confirmButtonText: "OK"
                    },
                    function(isConfirm){
                      if (isConfirm) {
                     window.location.href = "user/main_user.php";
                      }
                    }); }, 1000);
                     </script>';
        }
      }
    }
  } else
  //ถ้าไม่มี username เลยให้กลับไปที่หน้า login
  {
    echo '<script>
        setTimeout(function () { 
        swal({
          title: "ไม่มี useranem นี้ในระบบ",           
          type: "error",
          confirmButtonText: "OK"
        },
        function(isConfirm){
          if (isConfirm) {
         window.location.href = "login.php";
          }
        }); }, 1000);
         </script>';
  }
}
$stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
$stmt->execute([$userId, "คำร้องของคุณได้รับการดำเนินการเรียบร้อยแล้ว"]);

$stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
$stmt->execute([$userId]);
$unreadCount = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$notifications = $stmt->fetchAll();

$stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
$stmt->execute([$notificationId]);
