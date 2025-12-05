<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>About - FF Tournament</title>

<style>
  /* ======= FreeFire Tournament - About Page Style ======= */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
  }

  body {
    background: #0b0f19;
    color: #f1f5f9;
    line-height: 1.6;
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
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.4);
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
    margin-top: 50px;
    background: #1e293b;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 0 15px rgba(255, 255, 255, 0.05);
  }

  main h2 {
    color: #fbbf24;
    margin-bottom: 15px;
    font-size: 1.8rem;
    border-left: 5px solid #ef4444;
    padding-left: 10px;
  }

  main h3 {
    color: #38bdf8;
    margin-top: 25px;
    margin-bottom: 10px;
  }

  main p {
    color: #e2e8f0;
    margin-bottom: 15px;
  }

  ul {
    margin: 10px 0 20px 20px;
  }

  li {
    margin-bottom: 8px;
  }

  /* Footer */
  .site-footer {
    background: #111827;
    color: #9ca3af;
    text-align: center;
    padding: 20px;
    margin-top: 50px;
    border-top: 2px solid #1f2937;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .header-inner {
      flex-direction: column;
      gap: 10px;
    }

    nav {
      justify-content: center;
    }

    main {
      padding: 20px;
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
  <h2>About the Tournament</h2>
  <p>This tournament brings together the best players for a weekend of action-packed matches. Rules are simple:</p>
  <ul>
    <li>Team size: up to 4 players.</li>
    <li>Match format: Battle Royale — last team standing wins.</li>
    <li>Scoring: placement points + kills.</li>
    <li>Prizes: announced on event day.</li>
  </ul>

  <h3>Fair Play</h3>
  <p>Any cheating or toxic behavior will lead to immediate disqualification. We promote sportsmanship and fair gameplay for all participants.</p>
</main>

<footer class="site-footer">
  <div class="container">
    <p>&copy; <span id="year2"></span> FF Tournament • All Rights Reserved</p>
  </div>
</footer>

<script>
  document.getElementById("year2").textContent = new Date().getFullYear();
</script>
</body>
</html>
