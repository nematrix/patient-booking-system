<?php
session_start();
include("db.php");
if(!isset($_SESSION['id'])) exit();

$my_id = $_SESSION['id'];
$receiver_id = $_GET['receiver_id'];
$receiver_role = $_GET['receiver_role'];

if($receiver_id=='group'){
    $sql = "SELECT m.*, u.name AS sender_name, m.timestamp 
            FROM messages m 
            JOIN users u ON m.sender_id=u.id 
            WHERE m.receiver_id IS NULL 
            ORDER BY m.timestamp ASC";
} else {
    $sql = "SELECT m.*, u.name AS sender_name, m.timestamp 
            FROM messages m 
            JOIN users u ON m.sender_id=u.id 
            WHERE (m.sender_id=$my_id AND m.receiver_id=$receiver_id)
               OR (m.sender_id=$receiver_id AND m.receiver_id=$my_id)
            ORDER BY m.timestamp ASC";
}

$res = $conn->query($sql);
$messages = [];
while($row = $res->fetch_assoc()){ $messages[] = $row; }
echo json_encode($messages);
