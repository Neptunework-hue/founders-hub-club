<?php
session_start();
require_once '../founders-hub-club/includes/db.php';
$success = $error = '';

// Token validation
$token = $_GET['token'] ?? '';
if (!$token) {
    $error = 'Access denied. No token provided.';
} else {
    $stmt = $pdo->prepare('SELECT * FROM admin_invite_tokens WHERE token = ? AND is_used = 0 AND expires_at > NOW()');
    $stmt->execute([$token]);
    $invite = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$invite) {
        $error = 'Invalid, expired, or already used invite link.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$name || !$email || !$password) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = $invite['role'] ?? 'admin';
        $stmt = $pdo->prepare('INSERT INTO admin (name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())');
        try {
            $stmt->execute([$name, $email, $hash, $role]);
            // Mark token as used
            $pdo->prepare('UPDATE admin_invite_tokens SET is_used = 1 WHERE token = ?')->execute([$token]);
            $success = 'Admin account created successfully!';
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $error = 'An account with this email already exists.';
            } else {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Signup</title>
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-color: #09121b;
      --accent-gold: #9f865f;
      --accent-hover: #D6BC7A;
      --white: #fff;
      --danger: #e74c3c;
      --success: #27ae60;
    }
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', Arial, sans-serif;
      background: var(--bg-color);
      color: var(--white);
      min-height: 100vh;
    }
    .container {
      max-width: 400px;
      margin: 3rem auto;
      background: #2d2d2d;
      border-radius: 1.2rem;
      box-shadow: 0 8px 32px rgba(191,164,111,0.10);
      padding: 2.5rem 2rem;
    }
    h1 {
      color: var(--accent-gold);
      font-size: 2rem;
      margin-bottom: 1.5rem;
      text-align: center;
    }
    .msg {
      padding: 1rem;
      border-radius: 0.7rem;
      margin-bottom: 1.5rem;
      text-align: center;
      font-weight: 600;
    }
    .msg.success { background: #233524; color: var(--success); }
    .msg.error { background: #3a2323; color: var(--danger); }
    form label { display: block; margin-bottom: 0.5rem; color: var(--accent-gold); font-weight: 600; }
    form input[type="text"], form input[type="email"], form input[type="password"] {
      width: 100%; padding: 0.8rem 1rem; border-radius: 0.5rem; border: 1.5px solid var(--accent-gold); margin-bottom: 1.2rem; font-size: 1rem; background: #09121b; color: var(--white); transition: border 0.2s; }
    form input:focus { border: 2px solid var(--accent-hover); outline: none; }
    button[type="submit"] { width: 100%; background: var(--accent-gold); color: var(--bg-color); border: none; border-radius: 0.5rem; padding: 0.9rem 0; font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; cursor: pointer; transition: background 0.2s, color 0.2s; box-shadow: 0 4px 10px rgba(191,164,111,0.15); }
    button[type="submit"]:hover { background: var(--accent-hover); color: var(--bg-color); }
  </style>
</head>
<body>
  <div class="container">
    <h1>Admin Signup</h1>
    <?php if ($success): ?>
      <div class="msg success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
      <div class="msg error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (empty($error) && !$success): ?>
    <form method="post">
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" required />
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required />
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required />
      <button type="submit">Create Admin</button>
    </form>
    <?php endif; ?>
  </div>
</body>
</html> 