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
        $_SESSION['signup_data'] = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];
        header('Location: signup_step2b_er.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Members Signup | Founders Hub</title>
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
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', Arial, sans-serif;
      background: var(--bg-color);
      color: var(--white);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }
    .signup-container {
      background: var(--bg-color);
      border-radius: 1.5rem;
      box-shadow: 0 8px 32px rgba(191,164,111,0.10);
      max-width: 950px;
      width: 100%;
      min-height: 600px;
      overflow: hidden;
      border: 2px solid var(--accent-gold);
      display: flex;
      flex-direction: column;
    }
    .signup-header {
      padding: 2rem;
      text-align: center;
      border-bottom: 2px solid var(--accent-gold);
    }
    .signup-logo {
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--accent-gold);
      margin-bottom: 1rem;
      letter-spacing: 1px;
    }
    .signup-title {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      color: var(--accent-gold);
    }
    .signup-desc {
      color: var(--white);
      opacity: 0.85;
      max-width: 500px;
      margin: 0 auto;
    }
    .signup-content {
      display: flex;
      flex: 1;
    }
    .signup-form-container {
      flex: 1;
      padding: 2rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .signup-form {
      max-width: 400px;
      margin: 0 auto;
      width: 100%;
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
      font-size: 0.85rem;
      color: var(--white);
      margin-bottom: 0.5rem;
      margin-top: -1rem;
      opacity: 0.85;
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
    }
    .password-conditions span {
      margin-right: 1rem;
      font-size: 0.85rem;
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
      font-size: 0.9rem;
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
    @media (min-width: 768px) {
      .signup-content {
        flex-direction: row;
      }
      .signup-form-container {
        padding: 3rem;
      }
      .signup-header {
        padding: 2.5rem;
      }
    }
    @media (max-width: 767px) {
      body {
        padding: 0.5rem;
      }
      .signup-container {
        min-height: auto;
      }
      .signup-header {
        padding: 1.5rem 1rem;
      }
      .signup-logo {
        font-size: 1.5rem;
      }
      .signup-title {
        font-size: 1.5rem;
      }
      .signup-desc {
        font-size: 0.9rem;
      }
      .signup-form-container {
        padding: 1.5rem;
      }
      .signup-form input[type="text"],
      .signup-form input[type="email"],
      .signup-form input[type="password"] {
        padding: 0.7rem 0.9rem;
        font-size: 0.95rem;
        margin-bottom: 1rem;
      }
      .btn {
        padding: 0.8rem 0;
        font-size: 1rem;
      }
      .password-conditions span {
        font-size: 0.8rem;
        margin-right: 0.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="signup-container">
    <div class="signup-header">
      <div class="signup-logo">Founders Hub</div>
      <div class="signup-title">Members Signup</div>
      <div class="signup-desc">Submit your business for review and join our network of founders and investors.</div>
    </div>
    
    <div class="signup-content">
      <div class="signup-form-container">
        <button type="button" class="btn" style="background:#DB4437;color:#fff;margin-bottom:1.5rem;" onclick="googleSignup()">
          <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google logo" style="height:1.2em;vertical-align:middle;margin-right:0.5em;"> Sign up with Google
        </button>
        <script>
        function googleSignup() {
          // Placeholder: will trigger Google OAuth flow
          window.location.href = 'google_oauth_start.php';
        }
        </script>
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
          
          <div class="password-strength-bar">
            <div class="password-strength-bar-inner" id="password-strength-bar-inner"></div>
          </div>
          
          <div class="password-conditions" id="password-conditions">
            <span id="cond-length" class="not-met">8+ chars</span>
            <span id="cond-upper" class="not-met">Uppercase</span>
            <span id="cond-lower" class="not-met">Lowercase</span>
            <span id="cond-num" class="not-met">Number</span>
            <span id="cond-special" class="not-met">Special</span>
          </div>
          
          <label for="confirm_password">Confirm Password</label>
          <input type="password" id="confirm_password" name="confirm_password" required />
          
          <button type="submit" class="btn">Next</button>
        </form>
      </div>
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