<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'ff_tournament');
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch upcoming matches (sorted by date)
$sql = "SELECT * FROM matches ORDER BY match_date ASC";
$result = $conn->query($sql);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Upcoming Matches - FF Tournament</title>
<style>
/* ======= FF Tournament Matches Page Style ======= */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

html, body {
  height: 100%;
  background: #0b0f19;
  color: #f1f5f9;
  line-height: 1.6;
}

/* Make footer stick to bottom */
body {
  display: flex;
  flex-direction: column;
}

.container {
  width: 90%;
  max-width: 1100px;
  margin: 0 auto;
}

/* Header */
header {
  background: #111827;
  padding: 15px 0;
  box-shadow: 0 3px 10px rgba(0,0,0,0.4);
}

.header-inner {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
}

.logo {
  color: #38bdf8;
  font-size: 1.5rem;
  font-weight: 700;
}

nav {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}

nav a {
  color: #f1f5f9;
  text-decoration: none;
  font-weight: 500;
  transition: 0.3s;
}

nav a:hover {
  color: #38bdf8;
}

.btn {
  background: #ef4444;
  padding: 8px 14px;
  border-radius: 8px;
  color: #fff;
  font-weight: 600;
  transition: 0.3s;
}

.btn:hover {
  background: #dc2626;
  transform: scale(1.05);
}

/* Main Content */
main {
  flex: 1;
  margin-top: 50px;
}

main h2 {
  color: #fbbf24;
  font-size: 1.8rem;
  margin-bottom: 20px;
  border-left: 5px solid #ef4444;
  padding-left: 10px;
}

/* Matches Table */
.matches-table {
  width: 100%;
  border-collapse: collapse;
  background: #1e293b;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 0 15px rgba(0,0,0,0.3);
}

.matches-table th,
.matches-table td {
  padding: 12px 15px;
  text-align: center;
}

.matches-table th {
  background: #111827;
  color: #38bdf8;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.matches-table tbody tr {
  border-bottom: 1px solid #2c3345;
  transition: 0.3s;
}

.matches-table tbody tr:nth-child(odd) {
  background: #1e293b;
}

.matches-table tbody tr:nth-child(even) {
  background: #16202b;
}

.matches-table tbody tr:hover {
  background: #2563eb;
  color: #fff;
  transform: scale(1.02);
}

/* Footer always at bottom */
.site-footer {
  background: #111827;
  color: #9ca3af;
  text-align: center;
  padding: 20px;
  border-top: 2px solid #1f2937;
  margin-top: auto;
}

/* Responsive */
@media (max-width: 768px) {
  .header-inner {
    flex-direction: column;
    gap: 10px;
  }

  main h2 {
    font-size: 1.5rem;
  }

  .matches-table th,
  .matches-table td {
    padding: 10px;
    font-size: 0.9rem;
  }
}
</style>
</head>
<body>

<header class="site-header">
  <div class="container header-inner">
    <h1 class="logo">FF Tournament</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="matches.php">Matches</a>
      <a href="leaderboard.php">Leaderboard</a>
      <a href="register.php" class="btn">Register</a>
    </nav>
  </div>
</header>

<main class="container">
  <h2>Upcoming Matches</h2>
  <table class="matches-table">
    <thead>
      <tr>
        <th>Match ID</th>
        <th>Match Title</th>
        <th>Date & Time</th>
        <th>Map</th>
        <th>Total Teams</th>
        <th>Entry Fee</th>
        <th>Prize Pool</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['match_title']); ?></td>
            <td><?php echo date('M d, Y • H:i', strtotime($row['match_date'])); ?></td>
            <td><?php echo htmlspecialchars($row['map_name']); ?></td>
            <td><?php echo $row['total_teams']; ?></td>
            <td><?php echo htmlspecialchars($row['entry_fee']); ?></td>
            <td><?php echo htmlspecialchars($row['prize_pool']); ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="7" style="text-align:center;color:#94a3b8;">No upcoming matches found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</main>

<footer class="site-footer">
  <div class="container">
    <p>&copy; <span id="year3"></span> FF Tournament • All Rights Reserved</p>
  </div>
</footer>

<script>
  document.getElementById("year3").textContent = new Date().getFullYear();
</script>

</body>
</html>

<?php
$conn->close();
?>
