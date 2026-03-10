<?php
require_once '../assets/includes/config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$feedback = '';
$errors = [];

try {
    $pdo = getDBConnection();

    // Gegevens ophalen bij een POST-verzoek (formulier is verzonden)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);

        // Validatie
        if (empty($username)) $errors[] = "Gebruikersnaam is verplicht.";
        if (empty($email)) $errors[] = "E-mail is verplicht.";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Ongeldig e-mailformaat.";
        if (empty($first_name)) $errors[] = "Voornaam is verplicht.";
        if (empty($last_name)) $errors[] = "Achternaam is verplicht.";

        // Controleren of de gebruikersnaam of e-mail al in gebruik is door een ANDERE gebruiker
        $stmt_check = $pdo->prepare("SELECT id FROM users WHERE (username = :username OR email = :email) AND id != :user_id");
        $stmt_check->execute([':username' => $username, ':email' => $email, ':user_id' => $user_id]);
        if ($stmt_check->fetch()) {
            $errors[] = "Gebruikersnaam of e-mail is al in gebruik door een ander account.";
        }

        // Handle profile photo upload
        $profile_photo_path = null;
        if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['profile_photo'];
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024; // 5MB

            // Validate file type
            if (!in_array($file['type'], $allowed_types)) {
                $errors[] = "Alleen JPG, PNG en GIF bestanden zijn toegestaan.";
            }

            // Validate file size
            if ($file['size'] > $max_size) {
                $errors[] = "Bestand is te groot. Maximum grootte is 5MB.";
            }

            if (empty($errors)) {
                $uploads_dir = __DIR__ . '/../uploads/profile_photos';
                if (!file_exists($uploads_dir)) {
                    mkdir($uploads_dir, 0755, true);
                }

                $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'profile_' . $user_id . '_' . time() . '.' . $file_extension;
                $filepath = $uploads_dir . '/' . $filename;

                if (move_uploaded_file($file['tmp_name'], $filepath)) {
                    $profile_photo_path = 'uploads/profile_photos/' . $filename;
                } else {
                    $errors[] = "Er is een fout opgetreden bij het uploaden van de foto.";
                }
            }
        }

        if (empty($errors)) {
            // Update query
            if ($profile_photo_path) {
                $update_stmt = $pdo->prepare(
                    "UPDATE users SET username = ?, email = ?, first_name = ?, last_name = ?, naam = ?, profile_photo = ? WHERE id = ?"
                );
                $naam = $first_name . ' ' . $last_name;
                $update_stmt->execute([$username, $email, $first_name, $last_name, $naam, $profile_photo_path, $user_id]);
            } else {
                $update_stmt = $pdo->prepare(
                    "UPDATE users SET username = ?, email = ?, first_name = ?, last_name = ?, naam = ? WHERE id = ?"
                );
                $naam = $first_name . ' ' . $last_name;
                $update_stmt->execute([$username, $email, $first_name, $last_name, $naam, $user_id]);
            }

            // Update sessievariabelen
            $_SESSION['username'] = $username;
            $_SESSION['first_name'] = $first_name;
            $_SESSION['last_name'] = $last_name;
            $_SESSION['naam'] = $naam;
            if ($profile_photo_path) {
                $_SESSION['profile_photo'] = $profile_photo_path;
            }
            $feedback = "Profiel succesvol bijgewerkt!";
        }
    }

    // Haal de meest recente gebruikersgegevens op om in het formulier te tonen
    $stmt = $pdo->prepare("SELECT username, email, first_name, last_name, profile_photo FROM users WHERE id = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        // Dit zou niet moeten gebeuren als de gebruiker is ingelogd
        die("Kon gebruikersgegevens niet vinden.");
    }

} catch (PDOException $e) {
    die("Databasefout: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profiel Bewerken - The Vault</title>
    <link href="https://fonts.googleapis.com/css2?family=Didot&family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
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
            --card-bg: var(--card-bg-light); --card-border: var(--border-light);
        }
        body.dark {
            --bg-color: var(--bg-dark); --text-color: var(--text-dark); --accent-color: var(--accent-dark);
            --accent-hover: var(--accent-hover-dark); --header-bg: var(--header-bg-dark); --header-border: var(--header-border-dark);
            --card-bg: var(--card-bg-dark); --card-border: var(--border-dark);
        }
        main { flex-grow: 1; padding: 3rem 1rem; }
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
            transition: color 0.3s ease;
        }
        nav a::after {
            content: '';
            position: absolute;
            width: 0%;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: var(--accent-color);
            transition: width 0.3s ease;
        }
        nav a:hover::after {
            width: 100%;
        }
        nav a:hover {
            color: var(--accent-color);
        }
        #theme-toggle {
            background: none; border: 1px solid currentColor; color: inherit; padding: 0.5rem 0.8rem;
            margin-left: 3rem; font-size: 1rem; cursor: pointer; border-radius: 5px;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
        #theme-toggle:hover {
            background-color: var(--accent-color);
            color: var(--bg-color);
            border-color: var(--accent-color);
        }
        .form-container {
            background: linear-gradient(135deg, var(--card-bg) 0%, rgba(191, 161, 74, 0.05) 100%);
            border: 1px solid var(--card-border);
            border-radius: 15px;
            padding: 3rem;
            max-width: 700px;
            margin: 2rem auto;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), 
                        box-shadow 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease forwards 0.4s;
        }
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .form-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15), 0 8px 16px rgba(191, 161, 74, 0.1);
        }
        .form-title {
            font-family: 'Didot', serif;
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 2rem;
            color: var(--accent-color);
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease forwards 0.6s;
        }
        .form-label {
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.9rem;
            color: var(--accent-color);
        }
        .form-control {
            background-color: var(--bg-color);
            color: var(--text-color);
            border: 1px solid var(--card-border);
            border-radius: 8px;
            padding: 0.8rem 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(191, 161, 74, 0.1);
            transform: translateY(-2px);
        }
        .btn-submit {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
            border: none;
            color: #fff;
            padding: 1rem 2.5rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        .btn-submit:hover::before {
            left: 100%;
        }
        body.dark .btn-submit { color: #121212; }
        .btn-submit:hover { 
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(191, 161, 74, 0.3);
        }

        /* Breadcrumb Styling */
        .breadcrumb-container {
            max-width: 700px;
            margin: 0 auto 2rem auto;
            padding: 0 1rem;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            opacity: 0;
            transform: translateY(-20px);
            animation: fadeInDown 0.6s ease forwards 0.2s;
        }

        @keyframes fadeInDown {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .breadcrumb-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .breadcrumb-link {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .breadcrumb-link::after {
            content: '';
            position: absolute;
            width: 0%;
            height: 1px;
            bottom: -2px;
            left: 0;
            background-color: var(--accent-color);
            transition: width 0.3s ease;
        }

        .breadcrumb-link:hover::after {
            width: 100%;
        }

        .breadcrumb-link:hover {
            color: var(--accent-hover);
            transform: translateX(2px);
        }

        .breadcrumb-separator {
            color: var(--text-color);
            opacity: 0.5;
            font-size: 0.8rem;
        }

        .breadcrumb-current {
            color: var(--text-color);
            opacity: 0.7;
            font-weight: 500;
        }

        /* Profile Photo Styling */
        .profile-photo-section {
            text-align: center;
            margin-bottom: 2rem;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(191, 161, 74, 0.05) 0%, var(--card-bg) 100%);
            border-radius: 15px;
            border: 2px dashed var(--accent-color);
            transition: all 0.3s ease;
        }

        .profile-photo-section:hover {
            border-color: var(--accent-hover);
            transform: translateY(-2px);
        }

        .current-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--accent-color);
            margin-bottom: 1rem;
            box-shadow: 0 8px 20px rgba(191, 161, 74, 0.2);
            transition: transform 0.3s ease;
        }

        .current-photo:hover {
            transform: scale(1.05);
        }

        .photo-upload-label {
            display: block;
            font-weight: 600;
            color: var(--accent-color);
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-input-button {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-hover) 100%);
            color: #fff;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .file-input-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(191, 161, 74, 0.3);
        }

        .file-info {
            font-size: 0.85rem;
            color: var(--text-color);
            opacity: 0.7;
            margin-top: 0.5rem;
        }

        .photo-preview {
            margin-top: 1rem;
            display: none;
        }

        .photo-preview img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--accent-color);
        }

        footer { background-color: #111; color: #ccc; text-align: center; padding: 2rem 1rem; margin-top: auto; }
    </style>
</head>
<body>

<header>
    <a href="../Rest/index.php" class="logo">THE VAULT</a>
    <nav>
        <a href="../Rest/index.php">Home</a>
        <a href="../Rest/categorieen.php">Categorieën</a>
        <a href="../over-ons/over-ons.php">Over ons</a>
        <?php if (isLoggedIn()): ?>
            <a href="dashboard.php">Account</a>
        <?php endif; ?>
        <a href="mijn_biedingen.php">Mijn Biedingen</a>
        <a href="logout.php">Logout</a>
        <button id="theme-toggle" aria-label="Toggle dark mode">🌙</button>
    </nav>
</header>

<main>
    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb-container">
            <nav class="breadcrumb" aria-label="breadcrumb">
                <div class="breadcrumb-item">
                    <a href="../Rest/index.php" class="breadcrumb-link">Home</a>
                    <span class="breadcrumb-separator">›</span>
                </div>
                <div class="breadcrumb-item">
                    <a href="dashboard.php" class="breadcrumb-link">Account</a>
                    <span class="breadcrumb-separator">›</span>
                </div>
                <div class="breadcrumb-item">
                    <span class="breadcrumb-current">Profiel Bewerken</span>
                </div>
            </nav>
        </div>

        <div class="form-container">
            <h1 class="form-title">Profiel Bewerken</h1>

            <?php if ($feedback): ?>
                <div class="alert alert-success"><?php echo $feedback; ?></div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <p class="mb-0"><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="profiel_bewerken.php" method="post" enctype="multipart/form-data">
                <!-- Profile Photo Section -->
                <div class="profile-photo-section">
                    <label class="photo-upload-label">Profielfoto</label>
                    
                    <div class="d-flex align-items-center justify-content-center gap-4 mb-3">
                        <?php if (!empty($user['profile_photo'])): ?>
                            <div class="text-center">
                                <img src="../<?php echo htmlspecialchars($user['profile_photo']); ?>" alt="Huidige profielfoto" class="current-photo">
                                <p class="file-info">Huidige profielfoto</p>
                            </div>
                        <?php else: ?>
                            <div class="text-center">
                                <img src="../images/user.png" alt="Standaard profielfoto" class="current-photo">
                                <p class="file-info">Nog geen profielfoto</p>
                            </div>
                        <?php endif; ?>

                        <div class="text-center">
                            <div class="file-input-wrapper">
                                <input type="file" class="file-input" id="profile_photo" name="profile_photo" accept="image/*" onchange="previewPhoto(this)">
                                <button type="button" class="file-input-button">📷 Nieuwe Foto Kiezen</button>
                            </div>
                            <p class="file-info">Maximaal 5MB • JPG, PNG of GIF</p>
                        </div>
                    </div>
                    
                    <div class="photo-preview" id="photo-preview">
                        <img id="preview-img" src="" alt="Preview">
                        <p class="file-info">Nieuwe foto preview</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label for="first_name" class="form-label">Voornaam</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="last_name" class="form-label">Achternaam</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Gebruikersnaam</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-submit">Profiel Bijwerken</button>
                </div>
            </form>
        </div>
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

    // Profile photo preview functionality
    function previewPhoto(input) {
        const preview = document.getElementById('photo-preview');
        const previewImg = document.getElementById('preview-img');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.style.display = 'block';
                
                // Add fade-in animation
                preview.style.opacity = '0';
                preview.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    preview.style.transition = 'all 0.3s ease';
                    preview.style.opacity = '1';
                    preview.style.transform = 'translateY(0)';
                }, 10);
            };
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
        }
    }

    // File input button click handler
    document.querySelector('.file-input-button').addEventListener('click', function() {
        document.getElementById('profile_photo').click();
    });
</script>

</body>
</html> 