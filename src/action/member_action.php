<?php
require '../config/db.php';

$action = $_GET['action'] ?? '';

if ($action == 'fetch') {
    $stmt = $pdo->query("SELECT * FROM members ORDER BY id DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

if ($action == 'insert') {
    $stmt = $pdo->prepare("INSERT INTO members (member_id, fullname, faculty) VALUES (?, ?, ?)");
    $stmt->execute([
        $_POST['member_id'],
        $_POST['fullname'],
        $_POST['faculty']
    ]);
    echo json_encode(["status" => "success"]);
}

if ($action == 'delete') {
    $stmt = $pdo->prepare("DELETE FROM members WHERE id=?");
    $stmt->execute([$_POST['id']]);
    echo json_encode(["status" => "deleted"]);
}

if ($action == 'update') {
    $stmt = $pdo->prepare("UPDATE members SET member_id=?, fullname=?, faculty=? WHERE id=?");
    $stmt->execute([
        $_POST['member_id'],
        $_POST['fullname'],
        $_POST['faculty'],
        $_POST['id']
    ]);
    echo json_encode(["status" => "updated"]);
}
?>