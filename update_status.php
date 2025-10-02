<?php
require_once('../config/connect.php');

if (isset($_POST['repair_id'])) {
  $repairId = $_POST['repair_id'];

  $sql = "UPDATE repair SET repair_status = 'ยกเลิก' WHERE repair_id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $repairId);

  if ($stmt->execute()) {
    $stmt->close();
    $conn->close();

    echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>';
    echo '<script>
                setTimeout(function () { 
                swal({
                  title: "บันทึกยกเลิกรายการสำเร็จ",         
                  icon: "success",
                  buttons: {
                    confirm: {
                      text: "OK",
                      className: "center-button"
                    }
                  }
                }).then(function() {
                    window.location.href = "repair_details.php";
                });
                }, 1000);
              </script>';

    echo '<style>
                .swal-button {
                  width: 100px; /* กำหนดขนาดปุ่มที่ต้องการ */
                }
                .swal-button.center-button {
                  display: block;
                  margin: 0 auto;
                }
                .swal-footer{
                text-align: center;
                }
              </style>';
  } else {
    echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>';
    echo '<script>
                setTimeout(function () { 
                swal({
                  title: "บันทึกรายการไม่สำเร็จ",         
                  icon: "error",
                  button: "OK"
                }).then(function() {
                    window.location.href = "repair_details.php";
                });
                }, 1000);
              </script>';

    echo '<style>
              .swal-button {
                width: 100px; /* กำหนดขนาดปุ่มที่ต้องการ */
              }
              .swal-button.center-button {
                display: block;
                margin: 0 auto;
              }
              .swal-footer{
              text-align: center;
              }
            </style>';
  }
}
