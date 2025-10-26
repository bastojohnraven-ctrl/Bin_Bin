<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Top 10 Games in the World</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
  <style>
    /* You can move this CSS to styles.css if you want */
  .header-flex {
  display: flex;
  justify-content: space-between; /* Title left-center, buttons right */
  align-items: center;
  padding: 0 2rem;
  max-width: 1200px;
  margin: 0 auto; /* center container nicely */
}

.btn-group {
  display: flex;
  gap: 0.8rem; /* space between Sign Up + Logout */
}

.signup-btn,
.logout-btn {
  padding: 0.7em 2em;
  border: none;
  border-radius: 2em;
  font-weight: bold;
  font-size: 1.1rem;
  cursor: pointer;
  transition: 0.22s;
  outline: none;
}

/* SIGN UP → Blue/Purple Glow */
.signup-btn {
  background: linear-gradient(135deg, #007bff, #7e5bef);
  color: #fff;
  box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
}

.signup-btn:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 25px rgba(130, 87, 230, 0.6);
}

/* LOGOUT → Fiery Orange Glow */
.logout-btn {
  background: linear-gradient(135deg, #ff416c, #ff7b00);
  color: #fff;
  box-shadow: 0 5px 15px rgba(255, 94, 98, 0.35);
}

.logout-btn:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 25px rgba(255, 114, 78, 0.6);
}

@media (max-width: 600px) {
  .header-flex {
    flex-direction: column;
    align-items: flex-start;
    gap: 1em;
  }
  .btn-group { width: 100%; justify-content: flex-end; }
}

  </style>
</head>
<body>
  <header>
  <div class="header-flex">
    <h1 class="header-title-center">🌟 Top 10 Games in the World 🌍</h1>
    <div class="btn-group">
      <button class="signup-btn" onclick="window.location.href='signup.php'">Sign Up</button>
      <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
    </div>
  </div>
  <p class="subtitle">Discover the most iconic and beloved games played by millions!</p>
</header>

  
  <main>
    <section class="games-list">
      <article class="game-card">
        <img src="MINECRAFT.jpg" alt="Minecraft">
        <div class="game-info">
          <h2>1. Minecraft</h2>
          <p>The sandbox phenomenon with endless creativity and adventure.</p>
        </div>
      </article>
      <article class="game-card">
        <img src="GTA.jpg" alt="Grand Theft Auto V">
        <div class="game-info">
          <h2>2. Grand Theft Auto V</h2>
          <p>Open-world crime, chaos, and storytelling at its peak.</p>
        </div>
      </article>
      <article class="game-card">
        <img src="TETS.jpg" alt="Tetris">
        <div class="game-info">
          <h2>3. Tetris</h2>
          <p>The timeless puzzle game loved across generations.</p>
        </div>
      </article>
      <article class="game-card">
        <img src="PUB.jpg" alt="PUBG: Battlegrounds">
        <div class="game-info">
          <h2>4. PUBG: Battlegrounds</h2>
          <p>The battle royale that started a worldwide craze.</p>
        </div>
      </article>
      <article class="game-card">
        <img src="WII.jpg" alt="Wii Sports">
        <div class="game-info">
          <h2>5. Wii Sports</h2>
          <p>Family fun and sports simulation for all ages.</p>
        </div>
      </article>
      <article class="game-card">
        <img src="MON.jpg" alt="Pokémon">
        <div class="game-info">
          <h2>6. Pokémon Series</h2>
          <p>Catch, train, and battle in the world of Pokémon.</p>
        </div>
      </article>
      <article class="game-card">
        <img src="BROS.jpg" alt="Super Mario Bros.">
        <div class="game-info">
          <h2>7. Super Mario Bros.</h2>
          <p>The iconic platformer that defined a generation of gamers.</p>
        </div>
      </article>
      <article class="game-card">
        <img src="MARIO.jpg" alt="Mario Kart 8 Deluxe">
        <div class="game-info">
          <h2>8. Mario Kart 8 Deluxe</h2>
          <p>Fast-paced racing fun with Mario and friends.</p>
        </div>
      </article>
      <article class="game-card">
        <img src="RED.jpg" alt="Red Dead Redemption 2">
        <div class="game-info">
          <h2>9. Red Dead Redemption 2</h2>
          <p>An epic tale of life in America’s unforgiving heartland.</p>
        </div>
      </article>
      <article class="game-card">
        <img src="ZLD.jpg" alt="The Legend of Zelda: Breath of the Wild">
        <div class="game-info">
          <h2>10. The Legend of Zelda: Breath of the Wild</h2>
          <p>Explore a vast world in this masterpiece of adventure.</p>
        </div>
      </article>
    </section>
  </main>

  <footer>
    <p>Made with ❤️ by Game Enthusiasts &middot; 2025</p>
  </footer>
</body>
</html>