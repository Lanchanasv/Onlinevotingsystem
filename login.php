<?php
session_start();
include 'connect.php';

$username = $_POST['username'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    if ($user['has_voted'] == 1) {
        header("Location: result.php");
    } else {
        header("Location: vote.php");
    }
} else {
    echo "<h2>Invalid Login</h2>";
}
?>