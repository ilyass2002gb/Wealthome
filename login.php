<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
    session_start();
    header('Content-Type: application/json');

    $host = 'localhost';
    $dbname = 'projetw';
    $user = 'root';
    $pass = '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
        $input = json_decode(file_get_contents('php://input'), true);
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? AND password = ?");
        $stmt->execute([$username, $password]);
        $admin = $stmt->fetch();

        if ($admin) {
            $_SESSION['admin_id'] = $admin['id'];
            echo json_encode(['success' => true, 'redirect' => 'admin_dashboard.php']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid username or password']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => 'Database error']);
    }
    exit;
}

require_once __DIR__ . '/config/auth.php';
if (is_admin_logged_in()) {
    header('Location: admin_dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Wealthome</title>
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0..1,0">
    <link rel="stylesheet" href="./assets/css/style.css">
    <style>
        body { background-image: var(--gradient); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-card { background-color: var(--white); max-width: 400px; width: 100%; padding: 40px; border-radius: var(--radius-large); box-shadow: var(--shadow-4); text-align: center; }
        .login-logo { margin-inline: auto; margin-block-end: 32px; }
        .login-form { display: grid; gap: 20px; text-align: left; }
        #error-msg { color: #1e40af; background: #dbeafe; padding: 10px; border-radius: var(--radius-small); text-align: center; display: none; font-size: 13px; }
    </style>
</head>
<body>
    <div class="login-card">
        <a href="index.php" class="logo login-logo">
            <img src="./assets/images/wealthome-logo.svg" width="200" height="60" alt="Wealthome">
        </a>
        <h1 class="headline-small">Admin Login</h1>
        <p class="body-medium" style="margin-block-end: 24px;">Enter your credentials to access the dashboard.</p>

        <form id="loginForm" class="login-form" novalidate>
            <div id="error-msg" class="label-medium"></div>
            <div>
                <label class="label-medium form-label">Username</label>
                <input type="text" id="username" placeholder="admin" class="form-field" style="width:100%;" required autocomplete="username">
            </div>
            <div>
                <label class="label-medium form-label">Password</label>
                <input type="password" id="password" placeholder="••••••••" class="form-field" style="width:100%;" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-fill" style="width:100%;" id="loginBtn">
                <span class="label-medium">Login</span>
            </button>
        </form>

        <a href="index.php" class="label-medium" style="display:flex;align-items:center;justify-content:center;gap:4px;margin-top:16px;color:var(--neutral-40);">
            <span class="material-symbols-rounded" style="font-size:1.8rem;">arrow_back</span>
            <span>Back to Home</span>
        </a>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('loginBtn');
            const errDiv = document.getElementById('error-msg');
            
            errDiv.style.display = 'none';
            btn.disabled = true;
            btn.innerHTML = '<span class="label-medium">Logging in...</span>';

            try {
                const resp = await fetch('', { 
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        username: document.getElementById('username').value,
                        password: document.getElementById('password').value
                    })
                });
                const data = await resp.json();
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    errDiv.textContent = data.error;
                    errDiv.style.display = 'block';
                }
            } catch(err) {
                errDiv.textContent = 'Network error. Is XAMPP running?';
                errDiv.style.display = 'block';
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<span class="label-medium">Login</span>';
            }
        });
    </script>
</body>
</html>