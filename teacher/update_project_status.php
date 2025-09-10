<?php

session_start();
require_once '../condb.php';

if (!isset($_SESSION['teacher_login']) || !isset($_POST['pj_id'], $_POST['status'])) {
    exit(json_encode(['success' => false, 'message' => 'Invalid request']));
}

try {
    $pj_id = $_POST['pj_id'];
    $status = $_POST['status'];

    // Update project status
    $stmt = $conn->prepare("UPDATE project SET approve_status = ? WHERE pj_id = ?");
    $stmt->execute([$status, $pj_id]);

    // Get group info and calculate progress
    $stmt = $conn->prepare("
        SELECT g.g_id, COUNT(CASE WHEN p.approve_status = 'pass' THEN 1 END) as passed,
        COUNT(*) as total
        FROM project p
        JOIN `group` g ON p.group1_id = g.g_id
        WHERE p.pj_id = ?
        GROUP BY g.g_id
    ");
    $stmt->execute([$pj_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    $progress = 0;
    if ($result) {
        $progress = ($result['passed'] / $result['total']) * 100;
    }

    echo json_encode([
        'success' => true,
        'progress' => round($progress),
        'group_id' => $result['g_id']
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}