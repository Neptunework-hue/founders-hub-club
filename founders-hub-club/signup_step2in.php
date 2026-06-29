<?php
session_start();
$errors = [];
$industry = $investment_range = $bio = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $industry = $_POST['industry'] ?? '';
    $investment_range = trim($_POST['investment_range'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    if (empty($industry)) $errors[] = 'Industry focus is required';
    if (empty($investment_range)) $errors[] = 'Investment range is required';
    if (empty($bio)) $errors[] = 'Short bio is required';
    if (empty($errors)) {
        $_SESSION['investor_signup_data']['industry'] = $industry;
        $_SESSION['investor_signup_data']['investment_range'] = $investment_range;
        $_SESSION['investor_signup_data']['bio'] = $bio;
        header('Location: signup_step2b_in.php');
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
    .signup-form select,
    .signup-form textarea {
      width: 100%;
      padding: 0.8rem 1rem;
      border-radius: 0.5rem;
      border: 1.5px solid var(--accent-gold);
      margin-bottom: 1.2rem;
      font-size: 1rem;
      background: var(--bg-color);
      color: var(--white);
      transition: border 0.2s;
      resize: vertical;
    }
    .signup-form input:focus,
    .signup-form select:focus,
    .signup-form textarea:focus {
      border: 2px solid var(--accent-hover);
      outline: none;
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
      <div class="signup-desc">Tell us about your investment focus and background.</div>
      <?php if (!empty($errors)): ?>
        <div class="error-list">
          <ul>
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <form class="signup-form" method="post" autocomplete="off">
        <label for="industry">Industry Focus</label>
        <select id="industry" name="industry" required>
          <option value="">Select industry...</option>
          <option value="SaaS" <?= $industry==='SaaS'?'selected':'' ?>>SaaS</option>
          <option value="HealthTech" <?= $industry==='HealthTech'?'selected':'' ?>>HealthTech</option>
          <option value="FinTech" <?= $industry==='FinTech'?'selected':'' ?>>FinTech</option>
          <option value="EdTech" <?= $industry==='EdTech'?'selected':'' ?>>EdTech</option>
          <option value="E-Commerce" <?= $industry==='E-Commerce'?'selected':'' ?>>E-Commerce</option>
          <option value="AI/ML" <?= $industry==='AI/ML'?'selected':'' ?>>AI/ML</option>
          <option value="Other" <?= $industry==='Other'?'selected':'' ?>>Other</option>
        </select>
        <label for="investment_range">Investment Range (e.g. $10,000 - $100,000)</label>
        <input type="text" id="investment_range" name="investment_range" value="<?= htmlspecialchars($investment_range) ?>" required />
        <label for="bio">Short Bio</label>
        <textarea id="bio" name="bio" required><?= htmlspecialchars($bio) ?></textarea>
        <button type="submit" class="btn">Next</button>
      </form>
    </div>
   
  </div>
</body>
</html> 