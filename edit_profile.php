<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profil</title>
</head>
<body>
    <h2>Edit Profil</h2>

    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id" value="<?= $user['id']; ?>">

        <label>Nama:</label><br>
        <input type="text" name="name" value="<?= $user['name']; ?>"><br><br>

        <label>Bio:</label><br>
        <textarea name="bio"><?= $user['bio']; ?></textarea><br><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>