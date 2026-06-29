<?php
session_start();
$errors = [];
$business_name = $business_desc = $idea_explanation = $website = $industry = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $business_name = trim($_POST['business_name'] ?? '');
    $business_desc = trim($_POST['business_desc'] ?? '');
    $idea_explanation = trim($_POST['idea_explanation'] ?? '');
    $website = trim($_POST['website'] ?? '');
    $industry = $_POST['industry'] ?? '';
    if (empty($business_name)) $errors[] = 'Business name is required';
    if (empty($business_desc)) $errors[] = 'Reason for investment is required';
    if (empty($idea_explanation)) $errors[] = 'Simple idea explanation is required';
    if (empty($website)) $errors[] = 'Website or social link is required';
    if (empty($industry)) $errors[] = 'Industry is required';
    if (empty($errors)) {
        $_SESSION['signup_data']['business_name'] = $business_name;
        $_SESSION['signup_data']['business_desc'] = $business_desc;
        $_SESSION['signup_data']['idea_explanation'] = $idea_explanation;
        $_SESSION['signup_data']['website'] = $website;
        $_SESSION['signup_data']['industry'] = $industry;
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
      --bg-color: #232324;
      --accent-gold: #BFA46F;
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
    .signup-form input[type="url"],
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
      <div class="signup-title">Members Signup</div>
      <div class="signup-desc">Submit your business for review and join our network of founders and investors.</div>
    <?php if (!empty($errors)): ?>
      <div class="error-list">
        <ul>
          <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
      <form class="signup-form" method="post" autocomplete="off">
      <label for="business_name">Business Name</label>
      <input type="text" id="business_name" name="business_name" value="<?= htmlspecialchars($business_name) ?>" required />
      <label for="business_desc">Reason for Investment</label>
      <textarea id="business_desc" name="business_desc" required><?= htmlspecialchars($business_desc) ?></textarea>
      <label for="idea_explanation">Simple Idea Explanation</label>
      <textarea id="idea_explanation" name="idea_explanation" required><?= htmlspecialchars($idea_explanation) ?></textarea>
      <label for="website">Website or Social Link</label>
      <input type="url" id="website" name="website" value="<?= htmlspecialchars($website) ?>" required />
      <label for="industry">Industry</label>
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
      <button type="submit" class="btn">Next</button>
    </form>

  </div>
</body>
</html> 