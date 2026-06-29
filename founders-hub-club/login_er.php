<?php
session_start();
require_once 'includes/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    if ($role === 'entrepreneur') {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND role = ?');
        $stmt->execute([$email, 'entrepreneur']);
        $user = $stmt->fetch();
        if ($user) {
            if (empty($user['password_hash'])) {
                $error = 'This account was created with Google. Please use the Google sign-in button.';
            } elseif (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['status'] = $user['status'];
                header('Location: dashboard/entrepreneur.php');
                exit();
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Invalid login portal.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | Founders Hub</title>
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-color: #09121b;
      --accent-gold: #9f865f;
      --accent-gold-dark: #8C7842;
      --accent-hover: #D6BC7A;
      --text-color: #fff;
      --white: #fff;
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
    .login-container {
      background: var(--bg-color);
      border-radius: 1.5rem;
      box-shadow: 0 8px 32px rgba(191,164,111,0.10);
      display: flex;
      max-width: 900px;
      width: 100%;
      min-height: 540px;
      overflow: hidden;
      border: 2px solid var(--accent-gold);
    }
    .login-left {
      flex: 1;
      padding: 3rem 2.5rem 2.5rem 2.5rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: var(--bg-color);
    }
    .login-logo {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--accent-gold);
      margin-bottom: 2.5rem;
      letter-spacing: 1px;
    }
    .login-title {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      color: var(--accent-gold);
    }
    .login-desc {
      color: var(--white);
      margin-bottom: 2rem;
      opacity: 0.85;
    }
    .login-form label {
      font-weight: 600;
      color: var(--accent-gold);
      margin-bottom: 0.3rem;
      display: block;
    }
    .login-form input[type="email"],
    .login-form input[type="password"] {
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
    .login-form input:focus {
      border: 2px solid var(--accent-hover);
      outline: none;
    }
    .login-form .form-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.2rem;
    }
    .login-form .remember {
      display: flex;
      align-items: center;
      font-size: 0.97rem;
      color: var(--white);
      opacity: 0.8;
    }
    .login-form .remember input {
      margin-right: 0.5rem;
    }
    .login-form .forgot {
      color: var(--accent-gold);
      text-decoration: none;
      font-size: 0.97rem;
      transition: color 0.2s;
    }
    .login-form .forgot:hover {
      color: var(--accent-hover);
    }
    .login-form button[type="submit"] {
      width: 100%;
      background: var(--accent-gold);
      color: var(--bg-color);
      border: none;
      border-radius: 0.5rem;
      padding: 0.9rem 0;
      font-size: 1.1rem;
      font-weight: 700;
      margin-bottom: 1rem;
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
      box-shadow: 0 4px 10px rgba(191,164,111,0.15);
    }
    .login-form button[type="submit"]:hover {
      background: var(--accent-hover);
      color: var(--bg-color);
    }
    .google-btn {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--bg-color);
      border: 1.5px solid var(--accent-gold);
      border-radius: 0.5rem;
      padding: 0.7rem 0;
      font-size: 1rem;
      font-weight: 600;
      color: var(--white);
      cursor: pointer;
      margin-bottom: 1.2rem;
      transition: border 0.2s, background 0.2s, color 0.2s;
    }
    .google-btn img {
      width: 22px;
      height: 22px;
      margin-right: 0.7rem;
      background: var(--white);
      border-radius: 50%;
    }
    .google-btn:hover {
      background: var(--accent-gold);
      color: var(--bg-color);
      border-color: var(--accent-hover);
    }
    .login-form .signup-link {
      text-align: center;
      margin-top: 0.5rem;
      color: var(--white);
      font-size: 0.97rem;
      opacity: 0.8;
    }
    .login-form .signup-link a {
      color: var(--accent-gold);
      text-decoration: none;
      font-weight: 600;
      margin-left: 0.2rem;
      transition: color 0.2s;
    }
    .login-form .signup-link a:hover {
      color: var(--accent-hover);
    }
    .login-right {
      flex: 1;
      background: var(--bg-color);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      border-left: 2px solid var(--accent-gold);
    }
    .login-image {
      max-width: 340px;
      width: 80%;
      border-radius: 1.2rem;
      box-shadow: 0 8px 32px rgba(191,164,111,0.10);
      object-fit: cover;
      background: var(--bg-color);
      border: 2px solid var(--accent-gold);
    }
    @media (max-width: 900px) {
      .login-container {
        flex-direction: column;
        min-height: 0;
        max-width: 95vw;
      }
      .login-right {
        order: -1; /* Move logo to the top on mobile */
        min-height: 220px;
        padding: 2rem 0;
        border-left: none;
        border-top: 2px solid var(--accent-gold);
      }
      .login-left {
        padding: 2rem 1rem 1.5rem 1rem;
      }
    }
    @media (max-width: 600px) {
      .login-left {
        padding: 2rem 1rem 1.5rem 1rem;
      }
      .login-right {
        padding: 1rem 0;
      }
      .login-image {
        max-width: 200px;
      }
    }
    .role-btn.active {
      background: var(--accent-gold) !important;
      color: var(--bg-color) !important;
      border: none !important;
    }
    .role-btn {
      background: transparent;
      color: var(--accent-gold);
      border: 1.5px solid var(--accent-gold);
      padding: 0.5rem 1.2rem;
      border-radius: 0.5rem;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
    }
    .role-btn:not(.active):hover {
      background: var(--accent-hover);
      color: var(--bg-color);
    }
  </style>
</head>
<body>
  <div class="login-container">
    <!-- Logo Section -->
    <div class="login-right">
      <a href="index.php" style="text-decoration: none; display: block;">
        <img src="assets/images/Founderhub profile pic.jpg" alt="Founders Hub" class="login-image" />
      </a>
    </div>
    
    <!-- Login Form -->
    <div class="login-left">
      <a href="index.php" style="text-decoration: none;">
        <div class="login-logo">Founders Hub</div>
      </a>
      <div style="display:flex;justify-content:center;margin-bottom:2rem;">
        <div id="role-toggle" style="display:flex;gap:1.2rem;align-items:center;">
          <button type="button" id="entrepreneur-btn" class="role-btn active" disabled>Members</button>
          <button type="button" id="investor-btn" class="role-btn">Investor</button>
        </div>
      </div>
      <form class="login-form" action="#" method="post">
        <?php if (!empty($error)): ?>
          <div style="color:#e74c3c;background:#3a2323;padding:0.7rem 1rem;border-radius:0.5rem;margin-bottom:1rem;text-align:center;">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>
        <input type="hidden" name="role" id="role-input" value="entrepreneur" />
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required />
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required />
        <div class="form-row">
          <div class="remember">
            <input type="checkbox" id="remember" name="remember" />
            <label for="remember" style="margin-bottom:0; color:var(--white); font-weight:400; opacity:0.8;">Remember for 30 days</label>
          </div>
          <a href="#" class="forgot">Forgot password</a>
        </div>
        <button type="submit">Sign in</button>
        <button type="button" class="google-btn" onclick="window.location.href='google_oauth_start.php'">
          <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google icon" />
          Sign in with Google
        </button>
        <div class="signup-link">
          Don't have an account?
          <a href="#" id="open-signup-modal">Sign up</a>
        </div>
            <!-- Signup Modal -->
    <div id="signup-modal" class="signup-modal">
      <div class="signup-modal-content">
        <span class="signup-modal-close" id="close-signup-modal">&times;</span>
        <h2 style="color:var(--accent-gold);margin-bottom:1.5rem;">Sign up as</h2>
        <div style="display:flex;gap:1.5rem;justify-content:center;">
          <a href="signup_step1er.php" class="modal-btn">Member</a>
          <a href="signup_step1in.php" class="modal-btn">Investor</a>
        </div>
      </div>
    </div>
  </div
      </form>
    </div>
  </div>
  <style>
    .signup-modal {
      display: none;
      position: fixed;
      z-index: 2000;
      left: 0; top: 0; width: 100vw; height: 100vh;
      background: rgba(35,35,36,0.75);
      align-items: center;
      justify-content: center;
    }
    .signup-modal-content {
      background: var(--bg-color);
      border: 2px solid var(--accent-gold);
      border-radius: 1rem;
      padding: 2.5rem 2rem 2rem 2rem;
      box-shadow: 0 8px 32px rgba(191,164,111,0.15);
      min-width: 320px;
      max-width: 90vw;
      text-align: center;
      position: relative;
    }
    .signup-modal-close {
      position: absolute;
      top: 1rem;
      right: 1.2rem;
      font-size: 2rem;
      color: var(--accent-gold);
      cursor: pointer;
      transition: color 0.2s;
    }
    .signup-modal-close:hover {
      color: var(--accent-hover);
    }
    .modal-btn {
      display: inline-block;
      padding: 0.9rem 2rem;
      font-size: 1.1rem;
      font-weight: 700;
      border-radius: 0.5rem;
      background: var(--accent-gold);
      color: var(--bg-color);
      text-decoration: none;
      border: none;
      transition: background 0.2s, color 0.2s, transform 0.2s;
      box-shadow: 0 4px 10px rgba(191,164,111,0.15);
    }
    .modal-btn:hover {
      background: var(--accent-hover);
      color: var(--bg-color);
      transform: translateY(-2px);
    }
  </style>
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    var openSignup = document.getElementById('open-signup-modal');
    var closeSignup = document.getElementById('close-signup-modal');
    var entrepreneurBtn = document.getElementById('entrepreneur-btn');
    var investorBtn = document.getElementById('investor-btn');
    var roleInput = document.getElementById('role-input');
    var signupModal = document.getElementById('signup-modal');

    if (openSignup && signupModal) {
      openSignup.onclick = function(e) {
        e.preventDefault();
        signupModal.style.display = 'flex';
      };
    }
    if (closeSignup && signupModal) {
      closeSignup.onclick = function() {
        signupModal.style.display = 'none';
      };
    }
    window.onclick = function(event) {
      if (signupModal && event.target === signupModal) {
        signupModal.style.display = 'none';
      }
    };
    // Role toggle logic
    if (entrepreneurBtn) {
      entrepreneurBtn.classList.add('active');
      entrepreneurBtn.disabled = true;
    }
    if (investorBtn) {
      investorBtn.classList.remove('active');
      investorBtn.onclick = function() {
        window.location.href = 'https://foundershub.us/founders-hub-club/login_investor.php';
      };
    }
    if (roleInput) {
      roleInput.value = 'entrepreneur';
    }
  });
  </script>
</body>
</html>