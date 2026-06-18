<?php
// 1. เปิดใช้งาน session เพื่อเข้าถึงเซสชันปัจจุบัน
session_start();

// 2. ล้างค่าตัวแปร session ทั้งหมดที่เคยบันทึกไว้ (เช่น email, role, login)
$_SESSION = array();

// 3. ทำลาย session ในระบบอย่างสมบูรณ์
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// 4. ส่งผู้ใช้กลับไปยังหน้าแรก (index.php)
header("Location: index00.php");
exit();
?>