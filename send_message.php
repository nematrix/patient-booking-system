<?php
session_start();
include("db.php");
if(!isset($_SESSION['id'])) exit();

$sender_id = $_SESSION['id'];
$sender_role = $_SESSION['role'];
$message = $_POST['message'];
$receiver_id = $_POST['receiver_id']; 

if($receiver_id=='group'){ $receiver_id = NULL; }

$stmt = $conn->prepare("INSERT INTO messages(sender_id, receiver_id, message, sender_role) VALUES (?,?,?,?)");
$stmt->bind_param("iiss",$sender_id,$receiver_id,$message,$sender_role);
$stmt->execute();
echo "success";
