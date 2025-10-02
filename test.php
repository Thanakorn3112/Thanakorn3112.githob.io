<?php

// ประกาศ session เพื่อเก็บค่าในการ login
session_start();

// เรียกใช้ไฟล์ที่เชื่อมต่อกับฐานข้อมูล
require_once('../config/connect.php');

try {
    // เชื่อมต่อฐานข้อมูล (แก้ไข DSN)
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    /////////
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
    //////////

    // นับจำนวนคำร้องที่ยังไม่ได้อ่าน
    $stmt = $pdo->prepare("SELECT COUNT(*) AS unread_count FROM repair WHERE repair_status = 'ตรวจสอบแล้ว'");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $unreadCount = $result['unread_count'];
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<!-- <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification</title>
</head>
<body>

    <h1>การแจ้งเตือนคำร้องใหม่</h1>

    <p>คุณมีคำร้องที่ยังไม่ได้อ่าน: <strong><?php echo $unreadCount; ?></strong> รายการ</p>

</body>
</html> -->
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification</title>
    <style>
        /* CSS สำหรับแสดงไอคอนแจ้งเตือน */
        .notification {
            position: relative;
            display: inline-block;
        }

        .notification .icon {
            font-size: 30px;
            /* ขนาดไอคอน */
            color: #333;
        }

        .notification .badge {
            position: absolute;
            top: -10px;
            right: -10px;
            padding: 5px 10px;
            border-radius: 50%;
            background-color: green;
            color: white;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="notification">
        <span class="icon">🔔</span>
        <?php if ($unreadCount > 0): ?>
            <span class="badge"><?= $unreadCount ?></span>
        <?php endif; ?>
    </div>

    <div class="notification">
        <ul>
            <?php foreach ($notifications as $notification): ?>
                <li class="<?= $notification['is_read'] ? '' : 'unread' ?>">
                    <?= $notification['message'] ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <h1>การแจ้งเตือนคำร้องใหม่</h1>

    <!-- แสดงไอคอนพร้อมจำนวนคำร้องที่ยังไม่ได้อ่าน -->
    <div class="notification">
        <!-- ไอคอนแจ้งเตือน ใช้ฟอนต์อิคอน หรืออิโมจิ -->
        <span class="icon">🔔</span>
        <!-- จำนวนคำร้องที่ยังไม่ได้อ่าน -->
        <?php if ($unreadCount > 0): ?>
            <span class="badge"><?php echo $unreadCount; ?></span>
        <?php endif; ?>
    </div>

</body>

</html>