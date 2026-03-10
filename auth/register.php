<?php
require_once '../assets/includes/config.php';
redirectIfLoggedIn();

$errors = [];
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $naam = $first_name . ' ' . $last_name;

    if (empty($username)) $errors[] = "Username is required.";
    if (empty($email)) $errors[] = "Email is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
    if (empty($password)) $errors[] = "Password is required.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters long.";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match.";
    if (empty($first_name)) $errors[] = "First name is required.";
    if (empty($last_name)) $errors[] = "Last name is required.";

    if (empty($errors)) {
        try {
            $pdo = getDBConnection();

            // Check if username or email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $errors[] = "Username or email already taken.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insert_stmt = $pdo->prepare("INSERT INTO users (username, email, password, first_name, last_name, naam) VALUES (?, ?, ?, ?, ?, ?)");
                if ($insert_stmt->execute([$username, $email, $hashed_password, $first_name, $last_name, $naam])) {
                    $success_message = "Registratie succesvol! U kunt nu <a href='login.php'>inloggen</a>.";
                } else {
                    $errors[] = "Registration failed. Please try again.";
                }
            }
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register - The Vault</title>
    <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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
            --card-border: var(--border-light);
        }
        body.dark {
            --bg-color: var(--bg-dark); --text-color: var(--text-dark); --accent-color: var(--accent-dark);
            --accent-hover: var(--accent-hover-dark); --header-bg: var(--header-bg-dark); --header-border: var(--header-border-dark);
            --card-bg: var(--card-bg-dark);
            --card-border: var(--border-dark);
        }
        main { flex-grow: 1; display: flex; align-items: center; justify-content: center; padding: 2rem 0; }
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
        .register-card {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: 10px; padding: 3rem; width: 100%; max-width: 550px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: background-color 0.5s ease, border-color 0.5s ease;
        }
        .auth-title {
            font-family: 'Didot', serif; font-size: 2.5rem; font-weight: 700;
            text-align: center; margin-bottom: 2rem; color: var(--text-color);
            text-transform: uppercase; letter-spacing: 0.1em;
        }
        .form-group { margin-bottom: 1rem; }
        .form-label {
            display: block; margin-bottom: 0.5rem; font-weight: 500;
            text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.9rem;
            color: var(--text-color);
        }
        .form-control {
            width: 100%; padding: 0.8rem 1rem; border: 1px solid var(--card-border);
            border-radius: 5px; font-size: 1rem; background-color: var(--bg-color);
            color: var(--text-color);
            transition: border-color 0.3s ease, background-color 0.5s ease;
        }
        .form-control:focus {
            outline: none; border-color: var(--accent-color); box-shadow: none;
        }
        .btn-primary {
            width: 100%; background-color: var(--accent-color); color: #fff;
            border: none; padding: 0.8rem 2rem; font-size: 1rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.1em; border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
            margin-top: 1rem;
        }
        .btn-primary:hover {
            background-color: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        body.dark .btn-primary { color: #121212; }
        .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 5px; font-weight: 500; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-success { background-color: #d4edda; color: #155724; border-color: #c3e6cb; }
        body.dark .alert-danger { background-color: #2c1618; color: #f5c6cb; border-color: #721c24; }
        body.dark .alert-success { background-color: #1c2b22; color: #c3e6cb; border-color: #285734; }
        .auth-link { text-align: center; margin-top: 1.5rem; }
        .auth-link a { color: var(--accent-color); text-decoration: none; font-weight: 500; transition: color 0.3s ease; }
        .auth-link a:hover { color: var(--accent-hover); text-decoration: underline; }
        footer {
            background-color: var(--header-bg-dark); color: var(--text-dark); text-align: center;
            padding: 2rem 1rem; font-size: 0.9rem; letter-spacing: 0.05em;
            transition: background-color 0.5s ease; margin-top: auto;
        }
        body:not(.dark) footer {
            background-color: var(--bg-light); color: var(--text-light);
            border-top: 1px solid var(--border-light);
        }
        @media (max-width: 768px) {
            header { padding: 1rem 2rem; }
            .logo { font-size: 2rem; }
            nav a { margin-left: 1.5rem; font-size: 0.9rem; }
            #theme-toggle { margin-left: 1.5rem; font-size: 0.9rem; padding: 0.4rem 0.6rem; }
            .register-card { padding: 2rem; margin: 1rem; }
            .auth-title { font-size: 2rem; }
        }
    </style>
</head>
<body>

<header>
    <a href="../Rest/index.php" class="logo">THE VAULT</a>
    <nav>
        <a href="../Rest/index.php">Home</a>
        <a href="../Rest/categorieen.php">Categorieën</a>
        <a href="../over-ons/over-ons.php">Over ons</a>
        <a href="login.php">Login</a>
        <button id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
    </nav>
</header>

<main>
    <div class="register-card">
        <h1 class="auth-title">Registreren</h1>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p class="mb-0"><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php else: ?>
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="first_name" class="form-label">Voornaam</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="last_name" class="form-label">Achternaam</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="username" class="form-label">Gebruikersnaam</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password" class="form-label">Wachtwoord</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password" class="form-label">Bevestig Wachtwoord</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn-primary">Registreren</button>
            </form>
            <div class="auth-link">
                <p>Hebt u al een account? <a href="login.php">Log hier in</a>.</p>
            </div>
        <?php endif; ?>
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