<?php
$host = 'db';                  // ชื่อ service mysql ใน docker-compose
$dbname = 'final_db_67703052'; // ชื่อฐานข้อมูลของคุณ
$user = 'root';
$pass = 'root';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}