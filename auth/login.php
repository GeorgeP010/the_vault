<?php
require_once '../assets/includes/config.php';
redirectIfLoggedIn();

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error_message = 'Username and password are required.';
    } else {
        try {
            $pdo = getDBConnection();
            
            // Find user by username or email
            $stmt = $pdo->prepare("SELECT id, username, password, first_name, last_name, naam FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['naam'] = $user['naam'];
                
                header('Location: dashboard.php');
                exit();
            } else {
                $error_message = 'Invalid username or password.';
            }
        } catch(PDOException $e) {
            $error_message = 'Login failed. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - The Vault</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    :root {
      --bg-light: #f8f9fa; --bg-dark: #121212; --text-light: #111; --text-dark: #eee;
      --accent-light: #bfa14a; --accent-dark: #d4af37; --accent-hover-light: #9a7f36; --accent-hover-dark: #a5820a;
      --card-bg-light: #fff; --card-bg-dark: #1f1f1f; --border-light: #e9ecef; --border-dark: #333;
      --header-bg-light: #fff; --header-bg-dark: #1c1c1c; --header-border-light: #e0e0e0; --header-border-dark: #333;
    }
    body {
      font-family: 'Montserrat', sans-serif; background-color: var(--bg-color); color: var(--text-color);
      display: flex; flex-direction: column; min-height: 100vh;
      transition: background-color 0.5s ease, color 0.5s ease;
    }
    body:not(.dark) {
      --bg-color: var(--bg-light); --text-color: var(--text-light); --accent-color: var(--accent-light);
      --accent-hover: var(--accent-hover-light); --header-bg: var(--header-bg-light); --header-border: var(--header-border-light);
      --card-bg: var(--card-bg-light);
    }
    body.dark {
      --bg-color: var(--bg-dark); --text-color: var(--text-dark); --accent-color: var(--accent-dark);
      --accent-hover: var(--accent-hover-dark); --header-bg: var(--header-bg-dark); --header-border: var(--header-border-dark);
      --card-bg: var(--card-bg-dark);
    }
    main { flex-grow: 1; display: flex; align-items: center; justify-content: center; }
    header {
      display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 4rem;
      background-color: var(--header-bg); border-bottom: 1px solid var(--header-border);
      position: sticky; top: 0; z-index: 1000;
    }
    .logo, a.logo {
      font-family: 'Didot', serif; font-size: 2.5rem; font-weight: 700; letter-spacing: 0.2em;
      color: inherit; text-decoration: none; text-transform: uppercase;
    }
    nav a {
      color: inherit; text-decoration: none; font-weight: 500; margin-left: 3rem; font-size: 1rem;
      text-transform: uppercase; letter-spacing: 0.1em; position: relative;
    }
    nav a:not(.logo)::after {
      content: ''; position: absolute; width: 0%; height: 2px; bottom: -4px; left: 0;
      background-color: var(--accent-color); transition: width 0.3s ease;
    }
    nav a:not(.logo):hover::after { width: 100%; }
    nav a:not(.logo):hover { color: var(--accent-color); }
    #theme-toggle {
      background: none; border: 1px solid currentColor; color: inherit; padding: 0.5rem 0.8rem;
      margin-left: 3rem; font-size: 1rem; cursor: pointer; border-radius: 5px;
    }
    .login-card {
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius: 10px;
      padding: 3rem;
      width: 100%;
      max-width: 450px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      transition: background-color 0.5s ease, border-color 0.5s ease;
    }

    .auth-title {
      font-family: 'Didot', serif;
      font-size: 2.5rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 2rem;
      color: var(--text-color);
      text-transform: uppercase;
      letter-spacing: 0.1em;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      font-size: 0.9rem;
      color: var(--text-color);
    }

    .form-control {
      width: 100%;
      padding: 0.8rem 1rem;
      border: 1px solid var(--card-border);
      border-radius: 5px;
      font-size: 1rem;
      background-color: var(--bg-color);
      color: var(--text-color);
      transition: border-color 0.3s ease, background-color 0.5s ease;
    }

    .form-control:focus {
      outline: none;
      border-color: var(--accent-color);
    }

    .btn-primary {
      width: 100%;
      background-color: var(--accent-color);
      color: #fff;
      border: none;
      padding: 0.8rem 2rem;
      font-size: 1rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
      margin-top: 1rem;
    }

    .btn-primary:hover {
      background-color: var(--accent-hover);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    body.dark .btn-primary {
      color: #121212;
    }

    .alert {
      padding: 1rem;
      margin-bottom: 1rem;
      border-radius: 5px;
      font-weight: 500;
    }

    .alert-danger {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    body.dark .alert-danger {
      background-color: #2c1618;
      color: #f5c6cb;
      border-color: #721c24;
    }

    .auth-link {
      display: block;
      text-align: center;
      margin-top: 1.5rem;
      color: var(--accent-color);
      text-decoration: none;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      font-size: 0.9rem;
      transition: color 0.3s ease;
    }

    .auth-link:hover {
      color: var(--accent-hover);
    }

    body.dark .auth-link {
      color: var(--accent-dark);
    }

    body.dark .auth-link:hover {
      color: var(--accent-hover-dark);
    }

    footer { background-color: #111; color: #ccc; text-align: center; padding: 2rem 1rem; }
  </style>
</head>
<body>

<header>
  <a href="../Rest/index.php" class="logo">THE VAULT</a>
  <nav>
    <a href="../Rest/index.php">Home</a>
    <a href="../Rest/categorieen.php">Categorieën</a>
    <a href="../over-ons/over-ons.php">Over ons</a>
    <a href="register.php">Register</a>
    <button id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
  </nav>
</header>

<main>
  <div class="login-card">
    <h1 class="auth-title">Login</h1>
    
    <?php if ($error_message): ?>
      <div class="alert alert-danger">
        <?php echo htmlspecialchars($error_message); ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label for="username" class="form-label">Username of Email</label>
        <input type="text" id="username" name="username" class="form-control" required>
      </div>

      <div class="form-group">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>

      <button type="submit" class="btn-primary">Login</button>
    </form>

    <a href="register.php" class="auth-link">Don't have an account? Register here</a>
  </div>
</main>

<footer>
  &copy; 2025 The Vault — Alle rechten voorbehouden.
</footer>

<script>
  const themeToggle = document.getElementById('theme-toggle');
  const body = document.body;
  
  themeToggle.addEventListener('click', () => {
    body.classList.toggle('dark');
    const theme = body.classList.contains('dark') ? 'dark' : 'light';
    localStorage.setItem('theme', theme);
    themeToggle.textContent = theme === 'dark' ? '☀️' : '🌙';
  });
  
  if (localStorage.getItem('theme') === 'dark') {
    body.classList.add('dark');
    themeToggle.textContent = '☀️';
  } else {
    themeToggle.textContent = '🌙';
  }
</script>

</body>
</html> 