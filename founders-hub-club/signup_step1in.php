<?php
session_start();
$errors = [];
$first_name = $last_name = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    if (empty($first_name)) $errors[] = 'First name is required';
    if (empty($last_name)) $errors[] = 'Last name is required';
    if (empty($email)) $errors[] = 'Email is required';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format';
    if (empty($password)) $errors[] = 'Password is required';
    elseif (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters';
    elseif (!preg_match('/[A-Z]/', $password)) $errors[] = 'Password must contain at least one uppercase letter';
    elseif (!preg_match('/[a-z]/', $password)) $errors[] = 'Password must contain at least one lowercase letter';
    elseif (!preg_match('/[0-9]/', $password)) $errors[] = 'Password must contain at least one number';
    elseif (!preg_match('/[^A-Za-z0-9]/', $password)) $errors[] = 'Password must contain at least one special character';
    if ($password !== $confirm_password) $errors[] = 'Passwords do not match';
    if (empty($errors)) {
        $_SESSION['investor_signup_data'] = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];
        header('Location: signup_step2in.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Investor Signup | Founders Hub</title>
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-color: #09121b;
      --accent-gold: #9f865f;
      --accent-hover: #b19a7a;
      --white: #fff;
      --danger: #e74c3c;
      --success: #27ae60;
    }
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', Arial, sans-serif;
      background: var(--bg-color);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .signup-container {
      background: var(--bg-color);
      border-radius: 1.5rem;
      box-shadow: 0 8px 32px rgba(191,164,111,0.10);
      display: flex;
      max-width: 950px;
      width: 100%;
      min-height: 600px;
      overflow: hidden;
      border: 2px solid var(--accent-gold);
    }
    .signup-left {
      flex: 1.2;
      padding: 3rem 2.5rem 2.5rem 2.5rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: var(--bg-color);
    }
    .signup-logo {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--accent-gold);
      margin-bottom: 2.5rem;
      letter-spacing: 1px;
    }
    .signup-title {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      color: var(--accent-gold);
    }
    .signup-desc {
      color: var(--white);
      margin-bottom: 2rem;
      opacity: 0.85;
    }
    .signup-form label {
      font-weight: 600;
      color: var(--accent-gold);
      margin-bottom: 0.3rem;
      display: block;
    }
    .signup-form input[type="text"],
    .signup-form input[type="email"],
    .signup-form input[type="password"] {
      width: 100%;
      padding: 0.8rem 1rem;
      border-radius: 0.5rem;
      border: 1.5px solid var(--accent-gold);
      margin-bottom: 1.2rem;
      font-size: 1rem;
      background: var(--bg-color);
      color: var(--white);
      transition: border 0.2s;
    }
    .signup-form input:focus {
      border: 2px solid var(--accent-hover);
      outline: none;
    }
    .password-conditions {
      font-size: 0.95rem;
      color: var(--white);
      margin-bottom: 0.5rem;
      margin-top: -1rem;
      opacity: 0.85;
    }
    .password-conditions span {
      margin-right: 1.2rem;
      font-size: 0.95rem;
    }
    .password-conditions .met {
      color: var(--success);
      font-weight: 600;
    }
    .password-conditions .not-met {
      color: var(--danger);
      font-weight: 600;
    }
    .password-strength-bar {
      width: 100%;
      height: 8px;
      border-radius: 5px;
      background: #444;
      margin-bottom: 1rem;
      overflow: hidden;
    }
    .password-strength-bar-inner {
      height: 100%;
      border-radius: 5px;
      width: 0%;
      background: var(--danger);
      transition: width 0.3s, background 0.3s;
    }
    .error-list, .error-message {
      color: var(--danger);
      font-size: 1rem;
      margin-bottom: 1rem;
      margin-top: -0.5rem;
      background: #3a2323;
      border-radius: 0.5rem;
      padding: 1rem;
      display: block;
    }
    .btn {
      width: 100%;
      background: var(--accent-gold);
      color: var(--bg-color);
      border: none;
      border-radius: 0.5rem;
      padding: 0.9rem 0;
      font-size: 1.1rem;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
      box-shadow: 0 4px 10px rgba(191,164,111,0.15);
    }
    .btn:hover {
      background: var(--accent-hover);
      color: var(--bg-color);
    }
    .signup-right {
      flex: 1;
      background: var(--bg-color);
      display: flex;
      align-items: center;
      justify-content: center;
      border-left: 2px solid var(--accent-gold);
    }
    .signup-image {
      max-width: 340px;
      width: 80%;
      border-radius: 1.2rem;
      box-shadow: 0 8px 32px rgba(191,164,111,0.10);
      object-fit: cover;
      background: var(--bg-color);
      border: 2px solid var(--accent-gold);
    }
    @media (max-width: 900px) {
      .signup-container {
        flex-direction: column;
        min-height: 0;
        max-width: 95vw;
      }
      .signup-right {
        min-height: 220px;
        padding: 2rem 0;
        border-left: none;
        border-top: 2px solid var(--accent-gold);
      }
    }
    @media (max-width: 600px) {
      .signup-left {
        padding: 2rem 1rem 1.5rem 1rem;
      }
      .signup-right {
        padding: 1rem 0;
      }
      .signup-image {
        max-width: 200px;
      }
    }
  </style>
</head>
<body>
  <div class="signup-container">
    <div class="signup-left">
      <div class="signup-logo">Founders Hub</div>
      <div class="signup-title">Investor Signup</div>
      <div class="signup-desc">Join our network to discover and invest in the most promising startups.</div>
      <?php if (!empty($errors)): ?>
        <div class="error-list">
          <ul>
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <form class="signup-form" method="post" autocomplete="off">
        <label for="first_name">First Name</label>
        <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($first_name) ?>" required />
        <label for="last_name">Last Name</label>
        <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($last_name) ?>" required />
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required />
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="new-password" />
        <div class="password-strength-bar"><div class="password-strength-bar-inner" id="password-strength-bar-inner"></div></div>
        <div class="password-conditions" id="password-conditions">
          <span id="cond-length" class="not-met">8+ chars</span>
          <span id="cond-upper" class="not-met">Uppercase</span>
          <span id="cond-lower" class="not-met">Lowercase</span>
          <span id="cond-num" class="not-met">Number</span>
          <span id="cond-special" class="not-met">Special character</span>
        </div>
        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required />
        <button type="submit" class="btn">Next</button>
      </form>
    </div>
  </div>
  <script>
    // Password strength and requirements
    const passwordInput = document.getElementById('password');
    const barInner = document.getElementById('password-strength-bar-inner');
    const condLength = document.getElementById('cond-length');
    const condUpper = document.getElementById('cond-upper');
    const condLower = document.getElementById('cond-lower');
    const condNum = document.getElementById('cond-num');
    const condSpecial = document.getElementById('cond-special');
    function checkPasswordStrength(pw) {
      let score = 0;
      if (pw.length >= 8) score++;
      if (/[A-Z]/.test(pw)) score++;
      if (/[a-z]/.test(pw)) score++;
      if (/[0-9]/.test(pw)) score++;
      if (/[^A-Za-z0-9]/.test(pw)) score++;
      return score;
    }
    function updatePasswordStrength() {
      const pw = passwordInput.value;
      const score = checkPasswordStrength(pw);
      // Update bar
      barInner.style.width = (score * 20) + '%';
      if (score <= 2) barInner.style.background = 'var(--danger)';
      else if (score === 3) barInner.style.background = '#f1c40f';
      else if (score >= 4) barInner.style.background = 'var(--success)';
      // Update conditions
      condLength.className = pw.length >= 8 ? 'met' : 'not-met';
      condUpper.className = /[A-Z]/.test(pw) ? 'met' : 'not-met';
      condLower.className = /[a-z]/.test(pw) ? 'met' : 'not-met';
      condNum.className = /[0-9]/.test(pw) ? 'met' : 'not-met';
      condSpecial.className = /[^A-Za-z0-9]/.test(pw) ? 'met' : 'not-met';
    }
    passwordInput.addEventListener('input', updatePasswordStrength);
    updatePasswordStrength();
  </script>
</body>
</html> 