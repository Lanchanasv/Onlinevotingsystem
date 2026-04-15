<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.html");
}
include 'connect.php';

$result = $conn->query("SELECT * FROM candidates");

$icons = ["🏆","🔥","⭐","🎯","🚀"];
$i = 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h3>Welcome, <?php echo $_SESSION['username']; ?></h3>
<h2>🗳️ Choose Your Candidate</h2>

<form action="cast_vote.php" method="POST">
<?php while($row = $result->fetch_assoc()) { ?>
<label class="card">
<input type="radio" name="candidate" value="<?php echo $row['id']; ?>" required>
<h3><?php echo $icons[$i++ % count($icons)] . " " . $row['name']; ?></h3>
</label>
<?php } ?>

<button type="submit">Submit Vote</button>
</form>
</div>

</body>
</html>