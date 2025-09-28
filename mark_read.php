<?php
session_start();
include("db.php");
if(!isset($_SESSION['id'])) exit();

$my_id = $_SESSION['id'];
$receiver_id = $_POST['receiver_id'];

if($receiver_id=='group'){
    $conn->query("UPDATE messages SET is_read=1 WHERE receiver_id IS NULL AND sender_id!=$my_id");
} else {
    $conn->query("UPDATE messages SET is_read=1 WHERE sender_id=$receiver_id AND receiver_id=$my_id");
}
