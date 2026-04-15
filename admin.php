<?php
include 'connect.php';

$result = $conn->query("SELECT * FROM candidates");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>👨‍💼 Admin Dashboard</h2>

<table class="result-table">
<tr>
<th>Candidate</th>
<th>Votes</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['votes']; ?></td>
</tr>
<?php } ?>
</table>

<br>
<a href="result.php"><button>Back</button></a>

</div>

</body>
</html>