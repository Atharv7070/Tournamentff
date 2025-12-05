<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Free Fire Tournament</title>
  <style>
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

    header {
      background: #111827;
      padding: 15px 0;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.4);
    }

    .container {
      width: 90%;
      max-width: 1100px;
      margin: 0 auto;
    }

    nav {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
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

    .hero {
      text-align: center;
      padding: 80px 20px;
      background: linear-gradient(135deg, #111827, #1e293b);
      border-bottom: 3px solid #ef4444;
    }

    .hero h2 {
      font-size: 2rem;
      margin-bottom: 15px;
      color: #f9fafb;
    }

    .hero p {
      color: #cbd5e1;
      font-size: 1.1rem;
      margin-bottom: 20px;
    }

    .hero .btn.large {
      padding: 12px 20px;
      font-size: 1.1rem;
      background: #22c55e;
      border: none;
      border-radius: 8px;
      box-shadow: 0 0 10px #22c55e60;
    }

    .hero .btn.large:hover {
      background: #16a34a;
      box-shadow: 0 0 18px #22c55e99;
    }

    .features {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      margin: 50px auto;
      flex-wrap: wrap;
    }

    .card {
      background: #1e293b;
      border-radius: 12px;
      padding: 25px;
      flex: 1 1 280px;
      transition: 0.4s;
      box-shadow: 0 0 12px rgba(255, 255, 255, 0.05);
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 0 25px rgba(59, 130, 246, 0.3);
    }

    .card h3 {
      color: #38bdf8;
      margin-bottom: 10px;
      font-size: 1.3rem;
    }

    .about-quick {
      background: #111827;
      border-left: 5px solid #ef4444;
      border-radius: 8px;
      padding: 25px;
      margin: 40px 0;
    }

    .about-quick h3 {
      color: #fbbf24;
      margin-bottom: 15px;
    }

    .about-quick ol {
      margin-left: 20px;
    }

    .about-quick li {
      margin-bottom: 10px;
    }

    .site-footer {
      background: #111827;
      color: #9ca3af;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
      border-top: 2px solid #1f2937;
    }

    @media (max-width: 768px) {
      nav {
        gap: 10px;
      }

      .hero h2 {
        font-size: 1.6rem;
      }

      .features {
        flex-direction: column;
        align-items: center;
      }

      .card {
        width: 90%;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="container">
      <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="matches.php">Matches</a>
        <a href="leaderboard.php">Leaderboard</a>
        <a href="register.php" class="btn">Register</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container">
        <h2>Join the Ultimate Battle Royale Tournament</h2>
        <p>Compete with players worldwide. Prizes for top teams. Sign up now and prove your skills!</p>
        <p><a href="register.php" class="btn large">Join Now</a></p>
      </div>
    </section>

    <section class="features container">
      <div class="card">
        <h3>Easy Registration</h3>
        <p>Sign up solo or as a team. Simple registration form.</p>
      </div>
      <div class="card">
        <h3>Live Matches</h3>
        <p>See upcoming matches, schedules, and results.</p>
      </div>
      <div class="card">
        <h3>Leaderboard</h3>
        <p>Top players and teams shown on the leaderboard.</p>
      </div>
    </section>

    <section class="container about-quick">
      <h3>How it works</h3>
      <ol>
        <li>Register your team or player account.</li>
        <li>Get scheduled for matches.</li>
        <li>Play, score points, and climb the leaderboard.</li>
      </ol>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; <span id="year"></span> FF Tournament • Built with ❤️</p>
    </div>
  </footer>

  <script>
    document.getElementById("year").textContent = new Date().getFullYear();
  </script>
</body>
</html>
