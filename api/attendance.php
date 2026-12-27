<?php
include_once "db.php";

$action = $_GET['action'] ?? "";
$course_id = $_POST['course_id'] ?? "";
$date = $_POST['date'] ?? "";

// 獨立判斷 1：沒有管理員權限就導回，並停止執行
if (!isset($_SESSION['admin'])) {
    to("../back.php?do=roll_call&course_id={$course_id}");
    exit();
}

// 獨立判斷 2：執行儲存
if ($action === 'save') {
    // 先刪除舊點名紀錄
    $Attendance->del(['course_id' => $course_id, 'date' => $date]);

    // 批次儲存點名紀錄
    foreach ($_POST['student_id'] ?? [] as $idx => $sid) {
        $Attendance->save([
            'course_id'  => $course_id,
            'student_id' => $sid,
            'date'       => $date,
            'status'     => $_POST['status'][$idx]
        ]);
    }

    to("../back.php?do=roll_call&course_id={$course_id}");
}
?>
