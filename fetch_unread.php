<?php
session_start();
include("db.php");
if(!isset($_SESSION['id'])) exit();

$my_id = $_SESSION['id'];
$unread = [];

// Private unread
$res = $conn->query("SELECT sender_id, COUNT(*) AS cnt FROM messages WHERE receiver_id=$my_id AND is_read=0 GROUP BY sender_id");
while($r=$res->fetch_assoc()){ $unread[$r['sender_id']] = $r['cnt']; }

// Group unread
$res = $conn->query("SELECT COUNT(*) AS cnt FROM messages WHERE receiver_id IS NULL AND sender_id!=$my_id AND is_read=0");
$r = $res->fetch_assoc();
$unread['group'] = $r['cnt'];

echo json_encode($unread);
