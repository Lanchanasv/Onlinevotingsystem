<?php
include "connect.php";
$res=$conn->query("SELECT * FROM candidates");

$labels=[];
$data=[];

while($r=$res->fetch_assoc()){
$labels[]=$r['name'];
$data[]=$r['votes'];
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.chartBox{
width:300px;
margin:20px auto;
background:white;
padding:15px;
border-radius:15px;
}
</style>

</head>
<body>

<div class="box">
<h2>📊 Results</h2>

<div class="chartBox">
<canvas id="pieChart"></canvas>
</div>

<?php
$res2=$conn->query("SELECT * FROM candidates");
while($r=$res2->fetch_assoc()){
?>
<div class="card">
<?= $r['name'] ?> — <?= $r['votes'] ?> votes
</div>
<?php } ?>

</div>

<script>
const ctx=document.getElementById('pieChart');

new Chart(ctx,{
type:'pie',
data:{
labels:<?= json_encode($labels) ?>,
datasets:[{
data:<?= json_encode($data) ?>,
backgroundColor:['#667eea','#f093fb','#4facfe']
}]
},
options:{
responsive:true,
plugins:{
legend:{
position:'bottom'
}
}
}
});
</script>

</body>
</html>