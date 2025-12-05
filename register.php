<?php
// Initialize message variable
$formMsg = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Connect to MySQL
    $conn = new mysqli('localhost', 'root', '', 'ff_tournament');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get and sanitize form data
    $team = $conn->real_escape_string($_POST['team']);
    $captain = $conn->real_escape_string($_POST['captain']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $players = $conn->real_escape_string($_POST['players']);
    $teamType = $conn->real_escape_string($_POST['team_type']);
    $entryFee = $conn->real_escape_string($_POST['entry_fee']);

    // Insert into database
    $sql = "INSERT INTO registrations (team_name, captain_name, contact, player_ids, team_type, entry_fee)
            VALUES ('$team', '$captain', '$contact', '$players', '$teamType', '$entryFee')";

    if ($conn->query($sql) === TRUE) {
        $formMsg = "✅ Registration Submitted Successfully!";
    } else {
        $formMsg = "❌ Error: " . $conn->error;
    }

    $conn->close();
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Register - FF Tournament</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
body { background:#0b0f19; color:#f1f5f9; line-height:1.6; }
.container { width:90%; max-width:700px; margin:0 auto; }
header { background:#111827; padding:15px 0; box-shadow:0 3px 10px rgba(0,0,0,0.4); }
.header-inner { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; }
.logo { color:#38bdf8; font-size:1.5rem; font-weight:700; }
nav { display:flex; gap:20px; flex-wrap:wrap; }
nav a { color:#f1f5f9; text-decoration:none; font-weight:500; transition:0.3s; }
nav a:hover { color:#38bdf8; }
.btn { background:#ef4444; padding:8px 14px; border-radius:8px; color:#fff; font-weight:600; transition:0.3s; cursor:pointer; }
.btn:hover { background:#dc2626; transform:scale(1.05); }
main h2 { color:#fbbf24; font-size:1.8rem; margin:30px 0 20px; text-align:center; }
.reg-form { background:#1e293b; padding:30px; border-radius:12px; box-shadow:0 0 15px rgba(0,0,0,0.3); margin-top:20px; }
.reg-form label { display:block; margin-bottom:6px; font-weight:500; color:#38bdf8; }
.reg-form input, .reg-form select { width:100%; padding:10px 12px; margin-bottom:20px; border:2px solid #2c3345; border-radius:8px; background:#0b0f19; color:#f1f5f9; font-size:1rem; transition:0.3s; }
.reg-form input:focus, .reg-form select:focus { border-color:#22c55e; outline:none; box-shadow:0 0 10px #22c55e55; }
.form-msg { margin-top:15px; text-align:center; font-weight:600; color:#22c55e; }
.site-footer { background:#111827; color:#9ca3af; text-align:center; padding:20px; margin-top:50px; border-top:2px solid #1f2937; }
@media (max-width:768px) { .header-inner { flex-direction:column; gap:10px; } }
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
<h2>Register Your Team / Player</h2>

<form id="regForm" class="reg-form" method="POST" action="register.php">
  <label>Team Name (or Player)</label>
  <input type="text" name="team" required>

  <label>Captain Name</label>
  <input type="text" name="captain" required>

  <label>Contact (WhatsApp / Mobile)</label>
  <input type="text" name="contact" required>

  <label>Player IDs (comma separated)</label>
  <input type="text" name="players" placeholder="player1, player2, player3, player4">

  <label>Team Type</label>
  <select name="team_type" required>
    <option value="">--Select Team Type--</option>
    <option value="Solo">Solo</option>
    <option value="Duo">Duo</option>
    <option value="Squad">Squad</option>
  </select>

  <label>Entry Fee</label>
  <select name="entry_fee" required>
    <option value="">--Select Entry Fee--</option>
    <option value="Free">Free</option>
    <option value="50">₹50</option>
    <option value="100">₹100</option>
  </select>

  <button type="submit" class="btn">Submit Registration</button>
</form>

<div class="form-msg"><?php echo $formMsg; ?></div>
</main>

<footer class="site-footer">
<div class="container">
<p>&copy; <?php echo date("Y"); ?> FF Tournament • All Rights Reserved</p>
</div>
</footer>

</body>
</html>
