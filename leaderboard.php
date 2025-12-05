<?php
$conn = new mysqli('localhost', 'root', '', 'ff_tournament');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM leaderboard ORDER BY rank_position ASC");
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Leaderboard - FF Tournament</title>
<style>
/* ======= Leaderboard Page Style ======= */
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    background:#0b0f19;
    color:#f1f5f9;
    font-family:"Poppins",sans-serif;
    display: flex;
    flex-direction: column;
}

body {
    display: flex;
    flex-direction: column;
}

.container {
    width:95%;
    max-width:900px;
    margin:30px auto;
    flex: 1; /* Make container take remaining space */
}

h2 {
    text-align:center;
    color:#fbbf24;
    margin-bottom:20px;
}

table {
    width:100%;
    border-collapse:collapse;
    background:#1e293b;
    border-radius:10px;
    overflow:hidden;
}

th, td {
    padding:12px;
    text-align:left;
    border-bottom:1px solid #2c3345;
}

th {
    background:#111827;
}

tr:hover {
    background:#2c3345;
}

.rank {
    font-weight:700;
    color:#22c55e;
}

.footer {
    text-align:center;
    padding: 20px;
    color:#94a3b8;
    background:#111827;
    border-top:2px solid #1f2937;
    margin-top: auto; /* Push footer to bottom */
}
</style>
</head>
<body>

<div class="container">
<h2>🏆 FF Tournament Leaderboard</h2>
<table>
<thead>
<tr>
<th>Rank</th>
<th>Team Name</th>
<th>Points</th>
<th>Added On</th>
</tr>
</thead>
<tbody>
<?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td class="rank"><?php echo $row['rank_position']; ?></td>
            <td><?php echo htmlspecialchars($row['team_name']); ?></td>
            <td><?php echo $row['points']; ?></td>
            <td><?php echo $row['added_on']; ?></td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="4" style="text-align:center;">No leaderboard entries yet.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>

<div class="footer">© <?php echo date("Y"); ?> FF Tournament</div>

</body>
</html>

<?php $conn->close(); ?>
