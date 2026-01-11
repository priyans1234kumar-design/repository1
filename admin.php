<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

$file = __DIR__ . "/gate_entries.csv";
$data = [];

if (file_exists($file)) {
    $data = array_map("str_getcsv", file($file));
}

$headers = $data ? array_shift($data) : [];

/* SORT: Latest first */
usort($data, function($a, $b) {
    return strtotime(($b[4] ?? '').' '.($b[5] ?? '')) - strtotime(($a[4] ?? '').' '.($a[5] ?? ''));
});

/* DATE FILTER */
$filterDate = $_GET['date'] ?? '';
if ($filterDate) {
    $data = array_filter($data, function($row) use ($filterDate) {
        return isset($row[4]) && $row[4] === $filterDate;
    });
}

$total = count($data);
?>
<!DOCTYPE html>
<html>
<head>
<title>GNIM Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{margin:0;font-family:Arial;background:#f4f6f9;}
header{background:#004e92;color:white;padding:15px;display:flex;justify-content:space-between;}
header a{color:white;text-decoration:none;margin-left:15px;}
.container{padding:20px;}
.card{background:white;padding:15px;border-radius:10px;margin-bottom:15px;}
input,select{padding:8px;margin-right:10px;}
table{width:100%;border-collapse:collapse;background:white;}
th,td{border:1px solid #ddd;padding:8px;font-size:13px;}
th{background:#004e92;color:white;}
</style>

<script>
function searchTable(){
  let val = document.getElementById("search").value.toLowerCase();
  document.querySelectorAll("tbody tr").forEach(row=>{
    row.style.display = row.innerText.toLowerCase().includes(val) ? "" : "none";
  });
}
</script>
</head>

<body>

<header>
  <h3>GNIM Gate Entry – Admin Panel</h3>
  <div>
    <a href="download.php">⬇ Download CSV</a>
    <a href="logout.php">Logout</a>
  </div>
</header>

<div class="container">

<div class="card">
  <strong>Total Entries:</strong> <?php echo $total; ?>
</div>

<div class="card">
<form method="GET">
  <input type="date" name="date" value="<?php echo htmlspecialchars($filterDate); ?>">
  <button type="submit">Filter</button>
  <a href="admin.php">Reset</a>
</form>
</div>

<div class="card">
  <input id="search" placeholder="Search..." onkeyup="searchTable()">
</div>

<div class="card" style="overflow-x:auto">
<table>
<thead>
<tr>
<?php foreach($headers as $h) echo "<th>$h</th>"; ?>
</tr>
</thead>
<tbody>
<?php foreach($data as $row): ?>
<tr>
<?php foreach($row as $cell) echo "<td>$cell</td>"; ?>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

</div>

</body>
</html>
