<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

$action = $_POST['action'] ?? '';
$response = ['status' => 'error', 'message' => 'Invalid Request'];

try {
    // 1. ดึงข้อมูลสมาชิก (Read)
    if ($action == 'fetch') {
        $stmt = $conn->query("SELECT * FROM members ORDER BY id DESC");
        echo json_encode($stmt->fetchAll());
        exit;
    }

    // 2. เพิ่ม/แก้ไขข้อมูล (Create/Update)
    if ($action == 'add' || $action == 'update') {
        $m_id = trim($_POST['member_id'] ?? '');
        $fullname = trim($_POST['fullname'] ?? '');
        $faculty = trim($_POST['faculty'] ?? '');

        if (!$m_id || !$fullname || !$faculty) {
            throw new Exception("กรุณากรอกข้อมูลให้ครบทุกช่อง");
        }

        if ($action == 'add') {
            $stmt = $conn->prepare("INSERT INTO members (member_id, fullname, faculty) VALUES (?, ?, ?)");
            $stmt->execute([$m_id, $fullname, $faculty]);
            $response = ['status' => 'success', 'message' => 'บันทึกข้อมูลเรียบร้อย'];
        } else {
            $id = $_POST['id'] ?? 0;
            $stmt = $conn->prepare("UPDATE members SET member_id=?, fullname=?, faculty=? WHERE id=?");
            $stmt->execute([$m_id, $fullname, $faculty, $id]);
            $response = ['status' => 'success', 'message' => 'อัปเดตข้อมูลเรียบร้อย'];
        }
    }

    // 3. ลบข้อมูล (Delete)
    if ($action == 'delete') {
        $id = $_POST['id'] ?? 0;
        $stmt = $conn->prepare("DELETE FROM members WHERE id = ?");
        $stmt->execute([$id]);
        $response = ['status' => 'success', 'message' => 'ลบข้อมูลสำเร็จ'];
    }

} catch (Exception $e) {
    $response = ['status' => 'error', 'message' => $e->getMessage()];
}

echo json_encode($response);