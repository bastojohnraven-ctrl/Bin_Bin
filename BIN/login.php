
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <link rel="stylesheet" href="styles.css">
  <style>
    :root {
  --primary: #6c63ff;
  --primary-glow: rgba(108, 99, 255, 0.35);
  --glass-bg: rgba(255, 255, 255, 0.08);
  --input-bg: rgba(255, 255, 255, 0.07);
}

body {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: radial-gradient(circle at top, #1f2639 0%, #0d111a 100%);
  font-family: "Poppins", sans-serif;
  color: #e9ebf5;
  margin: 0;
}

/* ✨ Smooth floating glass card */
.login-container {
  width: 380px;
  background: var(--glass-bg);
  padding: 2.8rem 2.2rem;
  border-radius: 1.5rem;
  backdrop-filter: blur(18px);
  box-shadow: 0 12px 40px rgba(0,0,0,0.45);
  animation: floatUp 0.9s ease forwards;
  opacity: 0;
}

@keyframes floatUp {
  from { transform: translateY(20px); opacity: 0; }
  to   { transform: translateY(0); opacity: 1; }
}

.login-container h2 {
  text-align: center;
  margin-bottom: 1.4em;
  font-size: 2.1rem;
  letter-spacing: 1px;
  color: #fff;
  position: relative;
}

.login-container h2::after {
  content: "";
  position: absolute;
  bottom: -8px;
  left: 50%;
  transform: translateX(-50%);
  width: 60px;
  height: 3px;
  background: linear-gradient(90deg, #ff7b00, #ff416c, #6c63ff);
  border-radius: 30px;
}

.login-container label {
  font-size: 1rem;
  font-weight: 500;
}

/* Classy clean inputs */
.login-container input {
  width: 95%;
  padding: 0.85em 1em;
  border-radius: 0.7em;
  border: 1px solid transparent;
  margin-top: 0.4em;
  margin-bottom: 1.3em;
  background: var(--input-bg);
  color: white;
  font-size: 0.98rem;
  transition: border 0.25s, box-shadow 0.25s;
}

.login-container input:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 15px var(--primary-glow);
}

/* 🚀 Button micro-animation */
.btn-submit {
  width: 100%;
  padding: 0.85em 0;
  border: none;
  border-radius: 2em;
  background: linear-gradient(120deg, #ff7b00, #ff416c, #6c63ff);
  background-size: 200%;
  color: #fff;
  font-weight: bold;
  font-size: 1.05rem;
  cursor: pointer;
  box-shadow: 0 4px 20px rgba(255, 94, 98, 0.22);
  transition: background-position 0.4s ease, transform 0.2s ease;
}

.btn-submit:hover {
  background-position: 100%;
  transform: translateY(-2px) scale(1.03);
}
  </style>
</head>
<body>
  <<div class="login-container">
    <h2>Login</h2>
    <form method="POST" action="login_process.php" autocomplete="off">
      <label for="username">Username or Email</label>
      <input type="text" id="username" name="username" required autocomplete="off">

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required autocomplete="off">

      <button type="submit" class="btn-submit">Login</button>
    </form>
  </div>
</body>
</html>