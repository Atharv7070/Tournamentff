<?php
// admin.php - Combined Admin: Registrations, Matches, Leaderboard
// Database connection
$conn = new mysqli('localhost', 'root', '', 'ff_tournament');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* ------------------ REGISTRATION ACTIONS ------------------ */
// Accept registration
if (isset($_GET['accept'])) {
    $id = (int)$_GET['accept'];
    $stmt = $conn->prepare("UPDATE registrations SET status='Accepted' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php");
    exit();
}

// Delete registration
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM registrations WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php");
    exit();
}

/* ------------------ MATCH ACTIONS ------------------ */
// Add Match
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_match'])) {
    $title = $conn->real_escape_string($_POST['match_title']);
    $date = $conn->real_escape_string($_POST['match_date']);
    $map = $conn->real_escape_string($_POST['map_name']);
    $teams = (int)$_POST['total_teams'];
    $entry = $conn->real_escape_string($_POST['entry_fee']);
    $prize = $conn->real_escape_string($_POST['prize_pool']);

    $stmt = $conn->prepare("INSERT INTO matches (match_title, match_date, map_name, total_teams, entry_fee, prize_pool) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiss", $title, $date, $map, $teams, $entry, $prize);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php");
    exit();
}

// Delete match
if (isset($_GET['delete_match'])) {
    $id = (int)$_GET['delete_match'];
    $stmt = $conn->prepare("DELETE FROM matches WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php");
    exit();
}

/* ------------------ LEADERBOARD ACTIONS ------------------ */
// Add to leaderboard
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_leaderboard'])) {
    $team_lb = $conn->real_escape_string($_POST['lb_team_name']);
    $points = (int)$_POST['lb_points'];
    $rank = (int)$_POST['lb_rank_position'];

    $stmt = $conn->prepare("INSERT INTO leaderboard (team_name, points, rank_position) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $team_lb, $points, $rank);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php");
    exit();
}

// Delete leaderboard entry
if (isset($_GET['delete_lb'])) {
    $id = (int)$_GET['delete_lb'];
    $stmt = $conn->prepare("DELETE FROM leaderboard WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php");
    exit();
}

/* ------------------ FETCH DATA ------------------ */
$registrations = $conn->query("SELECT * FROM registrations ORDER BY reg_date DESC");
$matches = $conn->query("SELECT * FROM matches ORDER BY match_date ASC");
$leaderboard = $conn->query("SELECT * FROM leaderboard ORDER BY rank_position ASC");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Panel - FF Tournament</title>
<style>
/* ======= Admin Panel Styles ======= */
body { background:#0b0f19; color:#f1f5f9; font-family:"Poppins",sans-serif; margin:0; padding:0; }
.container { width:95%; max-width:1100px; margin:20px auto; padding-bottom:40px; }
.header { text-align:center; padding:18px 0; }
.header h1 { color:#fbbf24; margin:0; }
.section-title { color:#fbbf24; margin:20px 0; font-size:1.25rem; }
table { width:100%; border-collapse:collapse; background:#1e293b; border-radius:10px; overflow:hidden; margin-bottom:30px; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #2c3345; vertical-align:middle; }
th { background:#111827; color:#38bdf8; }
tr:hover { background:#2c3345; }
a.btn { padding:6px 10px; border-radius:6px; color:#fff; text-decoration:none; margin-right:6px; display:inline-block; }
a.accept { background:#22c55e; }
a.delete { background:#ef4444; }
.form, form.add-form { background:#1e293b; padding:18px; border-radius:10px; margin-bottom:20px; }
.form label, form.add-form label { display:block; color:#38bdf8; margin-top:8px; }
.form input, form.add-form input, form.add-form select { width:100%; padding:10px; margin-top:6px; border:none; border-radius:6px; background:#0b0f19; color:#f1f5f9; }
.form button, form.add-form button { background:#22c55e; color:#fff; border:none; padding:10px 14px; border-radius:6px; cursor:pointer; margin-top:12px; }
.form button:hover, form.add-form button:hover { background:#16a34a; }
.columns { display:grid; grid-template-columns: 1fr 1fr; gap:20px; align-items:start; }
@media (max-width:900px){ .columns { grid-template-columns: 1fr; } }
.status-pending { color:#fbbf24; font-weight:700; }
.status-accepted { color:#22c55e; font-weight:700; }
.note { color:#94a3b8; font-size:0.95rem; margin-top:6px; }
hr { border:0; border-top:1px solid #334155; margin:30px 0; }
</style>
</head>
<body>

<div class="container">
  <div class="header">
    <h1>🏆 FF Tournament — Admin Panel</h1>
    <div class="note">Manage registrations, matches, and leaderboard from one place.</div>
  </div>

  <!-- ========== REGISTRATION SECTION ========== -->
  <section>
    <div class="section-title">Registrations (Accept / Delete)</div>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Team / Player</th>
          <th>Captain</th>
          <th>Contact</th>
          <th>Players</th>
          <th>Team Type</th>
          <th>Entry Fee</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($registrations && $registrations->num_rows > 0): ?>
          <?php while($row = $registrations->fetch_assoc()): ?>
            <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo htmlspecialchars($row['team_name']); ?></td>
              <td><?php echo htmlspecialchars($row['captain_name']); ?></td>
              <td><?php echo htmlspecialchars($row['contact']); ?></td>
              <td><?php echo htmlspecialchars($row['player_ids']); ?></td>
              <td><?php echo htmlspecialchars($row['team_type']); ?></td>
              <td><?php echo htmlspecialchars($row['entry_fee']); ?></td>
              <td class="<?php echo strtolower($row['status']); ?>"><?php echo htmlspecialchars($row['status']); ?></td>
              <td>
                <?php if($row['status'] != 'Accepted'): ?>
                  <a href="?accept=<?php echo $row['id']; ?>" class="btn accept">Accept</a>
                <?php endif; ?>
                <a href="?delete=<?php echo $row['id']; ?>" class="btn delete" onclick="return confirm('Delete this registration?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="9" style="text-align:center;color:#94a3b8;">No registrations yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>

  <hr>

  <!-- ========== MATCH MANAGEMENT SECTION ========== -->
  <section>
    <div class="section-title">Matches (Battle Royale style)</div>

    <form method="POST" class="add-form">
      <div class="columns">
        <div>
          <label>Match Title</label>
          <input type="text" name="match_title" placeholder="e.g. BR Ranked Match 1" required>
        </div>
        <div>
          <label>Date & Time</label>
          <input type="datetime-local" name="match_date" required>
        </div>
        <div>
          <label>Map Name</label>
          <input type="text" name="map_name" placeholder="e.g. Bermuda" required>
        </div>
        <div>
          <label>Total Teams</label>
          <input type="number" name="total_teams" placeholder="e.g. 12 or 48" required>
        </div>
        <div>
          <label>Entry Fee</label>
          <input type="text" name="entry_fee" placeholder="e.g. Free or ₹50" required>
        </div>
        <div>
          <label>Prize Pool</label>
          <input type="text" name="prize_pool" placeholder="e.g. ₹500" required>
        </div>
      </div>
      <button type="submit" name="add_match">Add Match</button>
    </form>

    <table>
      <thead>
        <tr><th>ID</th><th>Title</th><th>Date & Time</th><th>Map</th><th>Teams</th><th>Entry</th><th>Prize</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php if ($matches && $matches->num_rows > 0): ?>
          <?php while($m = $matches->fetch_assoc()): ?>
            <tr>
              <td><?php echo $m['id']; ?></td>
              <td><?php echo htmlspecialchars($m['match_title']); ?></td>
              <td><?php echo date('M d, Y • H:i', strtotime($m['match_date'])); ?></td>
              <td><?php echo htmlspecialchars($m['map_name']); ?></td>
              <td><?php echo (int)$m['total_teams']; ?></td>
              <td><?php echo htmlspecialchars($m['entry_fee']); ?></td>
              <td><?php echo htmlspecialchars($m['prize_pool']); ?></td>
              <td><a href="?delete_match=<?php echo $m['id']; ?>" class="btn delete" onclick="return confirm('Delete this match?')">Delete</a></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="8" style="text-align:center;color:#94a3b8;">No matches scheduled.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>

  <hr>

  <!-- ========== LEADERBOARD MANAGEMENT SECTION ========== -->
  <section>
    <div class="section-title">Leaderboard (Add / Delete)</div>

    <form method="POST" class="add-form">
      <div class="columns">
        <div>
          <label>Team Name</label>
          <input type="text" name="lb_team_name" placeholder="Team name" required>
        </div>
        <div>
          <label>Points</label>
          <input type="number" name="lb_points" placeholder="Points" required>
        </div>
        <div>
          <label>Rank Position</label>
          <input type="number" name="lb_rank_position" placeholder="Rank (1,2,3...)" required>
        </div>
      </div>
      <button type="submit" name="add_leaderboard">Add to Leaderboard</button>
    </form>

    <table>
      <thead>
        <tr><th>Rank</th><th>Team Name</th><th>Points</th><th>Added On</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php if ($leaderboard && $leaderboard->num_rows > 0): ?>
          <?php while($lb = $leaderboard->fetch_assoc()): ?>
            <tr>
              <td><?php echo (int)$lb['rank_position']; ?></td>
              <td><?php echo htmlspecialchars($lb['team_name']); ?></td>
              <td><?php echo (int)$lb['points']; ?></td>
              <td><?php echo $lb['added_on']; ?></td>
              <td><a href="?delete_lb=<?php echo $lb['id']; ?>" class="btn delete" onclick="return confirm('Delete this leaderboard entry?')">Delete</a></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="5" style="text-align:center;color:#94a3b8;">No leaderboard entries yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>

</div>

</body>
</html>

<?php
// Close connection
$conn->close();
?>
