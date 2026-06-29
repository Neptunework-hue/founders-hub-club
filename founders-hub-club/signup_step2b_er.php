<?php
session_start();
require_once 'includes/db.php';
$errors = [];
$date_of_birth = $country = $city = $phone = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_of_birth = trim($_POST['date_of_birth'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if (empty($date_of_birth)) $errors[] = 'Date of birth is required';
    if (empty($country)) $errors[] = 'Country is required';
    if (empty($city)) $errors[] = 'City is required';
    if (empty($errors)) {
        $_SESSION['signup_data']['date_of_birth'] = $date_of_birth;
        $_SESSION['signup_data']['country'] = $country;
        $_SESSION['signup_data']['city'] = $city;
        $_SESSION['signup_data']['phone'] = $phone;
        // Only create user/startup if not already done
        if (empty($_SESSION['user_id']) || empty($_SESSION['startup_id'])) {
            $data = $_SESSION['signup_data'];
            $first_name = $data['first_name'] ?? '';
            $last_name = $data['last_name'] ?? '';
            $full_name = trim($first_name . ' ' . $last_name);
            $email = $data['email'] ?? '';
            $passwordHash = $data['password'] ?? '';
            $business_name = $data['business_name'] ?? '';
            $business_desc = $data['business_desc'] ?? '';
            $idea_explanation = $data['idea_explanation'] ?? '';
            $website = $data['website'] ?? '';
            $industry = $data['industry'] ?? '';
            // Check for duplicate email
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $errors[] = 'An account with this email already exists. Please use a different email or log in.';
            } else {
                try {
                    $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, status, date_of_birth, country, city, phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
                    $stmt->execute([
                        $full_name,
                        $email,
                        $passwordHash,
                        'entrepreneur',
                        'approved',
                        $date_of_birth,
                        $country,
                        $city,
                        $phone
                    ]);
                    $userId = $pdo->lastInsertId();
                    $stmt = $pdo->prepare('INSERT INTO startups (user_id, business_name, description, idea_explanation, industry, website, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
                    $stmt->execute([
                        $userId,
                        $business_name,
                        $business_desc,
                        $idea_explanation,
                        $industry,
                        $website,
                        'approved'
                    ]);
                    $startupId = $pdo->lastInsertId();
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['startup_id'] = $startupId;
                    // Optionally clear signup_data here if you want
                } catch (Exception $e) {
                    $errors[] = 'Signup failed: ' . $e->getMessage();
                }
            }
        }
        if (empty($errors)) {
            header('Location: thank-you.php');
            exit();
        }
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
    .signup-form input[type="date"] {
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
      <div class="signup-desc">Tell us more about yourself.</div>
      <?php if (!empty($errors)): ?>
        <div class="error-list">
          <ul>
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <form class="signup-form" method="post" autocomplete="off">
        <label for="date_of_birth">Date of Birth</label>
        <input type="date" id="date_of_birth" name="date_of_birth" value="<?= htmlspecialchars($date_of_birth) ?>" required />
        <label for="country">Country</label>
        <input type="text" id="country" name="country" value="<?= htmlspecialchars($country) ?>" required />
        <label for="city">City</label>
        <input type="text" id="city" name="city" value="<?= htmlspecialchars($city) ?>" required />
        <label for="phone">Phone Number (optional)</label>
        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>" />
        <button class="btn" type="submit">Next</button>
      </form>
    </div>
  </div>
</body>
</html> 