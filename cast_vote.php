<?php
session_start();
include 'connect.php';

$user_id = $_SESSION['user_id'];
$candidate_id = $_POST['candidate'];

$check = $conn->query("SELECT has_voted FROM users WHERE id=$user_id");
$row = $check->fetch_assoc();

if ($row['has_voted'] == 1) {
    echo "<h2>You already voted!</h2>";
    exit();
}

$conn->query("UPDATE candidates SET votes = votes + 1 WHERE id=$candidate_id");
$conn->query("UPDATE users SET has_voted = 1 WHERE id=$user_id");

echo "<h2>✅ Vote Submitted!</h2>";
echo "<a href='result.php'>View Results</a>";
?>