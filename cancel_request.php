<?php
require_once('config/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $requestId = $_POST['repair_id'] ?? null;

    if (empty($requestId)) {
        echo "Error: ไม่พบค่าของ repair_id";
        exit;
    }

    try {
        // อัปเดตสถานะเป็น "ยกเลิก" แทนการลบ
        $stmt = $pdo->prepare("UPDATE repair SET repair_status = 'ยกเลิก' WHERE repair_id = ?");
        $stmt->execute([$requestId]);

        if ($stmt->rowCount()) {
            echo "ยกเลิกคำร้องเรียบร้อยแล้ว";
        } else {
            echo "ไม่พบคำร้องที่ต้องการยกเลิก (repair_id: $requestId)";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request method.";
}
?>
