<?php
session_start();
include 'koneksi.php';

$id = $_POST['id'];
$name = $_POST['name'];
$bio = $_POST['bio'];

$sql = "UPDATE users SET name='$name', bio='$bio' WHERE id='$id'";
$db->exec($sql);

// update session
$_SESSION['user']['name'] = $name;
$_SESSION['user']['bio'] = $bio;

header("Location: profile.php");
exit;
?>