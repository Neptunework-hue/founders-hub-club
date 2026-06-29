<?php
require_once '../includes/auth.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'investor') {
    header('Location: /founders-hub-club/login.html');
    exit();
}
require_once '../includes/db.php';
$user_id = $_SESSION['user_id'];
// Fetch user and investor data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
$stmt = $pdo->prepare("SELECT * FROM investors WHERE user_id = ?");
$stmt->execute([$user_id]);
$investor = $stmt->fetch();
$status = $user['status'];
$success = $error = '';
$industry_list = [];
if (!empty($investor['industry'])) {
    $industry_list = array_map('trim', explode(',', $investor['industry']));
}
// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $date_of_birth = trim($_POST['date_of_birth'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $industry = isset($_POST['industry']) ? $_POST['industry'] : [];
    if (is_array($industry)) {
        $industry = implode(', ', array_map('trim', $industry));
    }
    $investment_range = trim($_POST['investment_range'] ?? '');
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, date_of_birth = ?, country = ?, city = ?, phone = ? WHERE id = ?");
        $stmt->execute([$name, $email, $date_of_birth, $country, $city, $phone, $user_id]);
        $stmt = $pdo->prepare("UPDATE investors SET bio = ?, industry = ?, investment_range = ? WHERE user_id = ?");
        $stmt->execute([$bio, $industry, $investment_range, $user_id]);
        $pdo->commit();
        $success = "Profile updated successfully!";
        // Refresh data
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        $stmt = $pdo->prepare("SELECT * FROM investors WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $investor = $stmt->fetch();
        $industry_list = array_map('trim', explode(',', $investor['industry']));
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Error updating profile: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Investor Profile | Founders Hub</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-color: #09121b;
      --text-color: #fff;
      --accent-gold: #9f865f;
      --accent-gold-dark: #7a6b4a;
      --accent-hover: #b19a7a;
      --gray-light: #9f865f;
      --gray-dark: #09121b;
      --danger: #e74c3c;
      --success: #27ae60;
      --sidebar-width: 240px;
    }
    body {
      font-family: 'Poppins', Arial, sans-serif;
      margin: 0;
      background-color: var(--bg-color);
      color: var(--text-color);
      overflow-x: hidden;
    }
    header {
      background-color: var(--bg-color);
      padding: 0.7rem 0 0.7rem 0;
      border-bottom: 1px solid var(--accent-gold);
      min-height: unset;
    }
    .header-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      min-height: 40px;
    }
    .logo {
      font-size: 1.1rem;
      font-weight: bold;
      color: var(--accent-gold);
    }
    .user-name {
      font-size: 1rem;
      color: var(--accent-gold);
      font-weight: 600;
      margin-left: 1.2rem;
    }
    .profile-section {
      padding: 3rem 1rem 1rem 1rem;
      background: radial-gradient(circle at center, rgba(159,134,95,0.05), var(--bg-color));
      min-height: 80vh;
    }
    .profile-card {
      background: var(--gray-dark);
      border-radius: 1.2rem;
      box-shadow: 0 8px 32px rgba(159,134,95,0.10);
      padding: 2.5rem 2rem;
      margin-bottom: 2rem;
      color: var(--text-color);
      border: 1.5px solid var(--accent-gold);
    }
    .profile-card h2 {
      color: var(--accent-gold);
      margin-bottom: 1.2rem;
      font-size: 2rem;
    }
    .profile-card .section-title {
      color: var(--accent-gold);
      font-size: 1.3rem;
      margin-bottom: 1rem;
      margin-top: 2rem;
    }
    .profile-card .info-group {
      margin-bottom: 1.5rem;
    }
    .profile-card label {
      color: var(--gray-light);
      font-size: 0.95rem;
      font-weight: 500;
      margin-bottom: 0.3rem;
      display: block;
    }
    .profile-card p {
      font-size: 1rem;
      color: var(--text-color);
      padding: 0.75rem 1rem;
      background: #09121b;
      border-radius: 8px;
      border-left: 3px solid var(--accent-gold);
      line-height: 1.5;
    }
    .edit-form input,
    .edit-form textarea {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid #e9ecef;
      border-radius: 8px;
      font-size: 1rem;
      transition: all 0.3s;
      background: #f8f9fa;
      color: #232324;
    }
    .edit-form textarea {
      min-height: 80px;
      resize: vertical;
      line-height: 1.5;
    }
    .edit-form input:focus,
    .edit-form textarea:focus {
      border-color: var(--accent-gold);
      box-shadow: 0 0 0 3px rgba(159,134,95,0.1);
      outline: none;
      background: var(--white);
    }
    .profile-actions {
      display: flex;
      gap: 1rem;
      margin-top: 1.5rem;
    }
    .btn {
      background: var(--accent-gold);
      color: #09121b;
      border: none;
      border-radius: 0.5rem;
      padding: 0.8rem 1.5rem;
      font-size: 1.1rem;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s;
      margin-top: 0.5rem;
    }
    .btn:hover {
      background: var(--accent-hover);
    }
    .btn-outline {
      background: transparent;
      border: 1.5px solid var(--accent-gold);
      color: var(--accent-gold);
    }
    .btn-outline:hover {
      background: var(--accent-gold);
      color: #09121b;
    }
    .alert {
      padding: 1rem 1.25rem;
      border-radius: 8px;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      box-shadow: 0 4px 6px rgba(159,134,95,0.07);
    }
    .alert-success {
      background: rgba(39, 174, 96, 0.1);
      border-left: 4px solid var(--success);
      color: var(--text-color);
    }
    .alert-danger {
      background: rgba(231, 76, 60, 0.1);
      border-left: 4px solid var(--danger);
      color: var(--text-color);
    }
    .header-btn {
      background: var(--accent-gold);
      color: var(--bg-color);
      border: none;
      border-radius: 8px;
      padding: 0.5rem 1.2rem;
      font-weight: 700;
      font-size: 1rem;
      text-decoration: none;
      margin-left: 0.5rem;
      transition: background 0.2s, color 0.2s;
      box-shadow: 0 2px 8px rgba(159,134,95,0.10);
      display: inline-block;
    }
    .header-btn:hover {
      background: var(--accent-hover);
      color: var(--bg-color);
    }
    @media (max-width: 700px) {
      .container { padding: 0 0.5rem; }
      .profile-card { padding: 1.2rem 0.7rem; }
      .profile-section { padding: 1.5rem 0.2rem 0.5rem 0.2rem; }
      .header-content { flex-direction: column; align-items: flex-start; gap: 1rem; }
      .user-name { margin-left: 0; margin-top: 0.5rem; }
      .profile-card .info-group, .profile-card .edit-form > div, .profile-card .profile-actions {
        flex-direction: column;
        gap: 0.7rem;
      }
      .profile-card .edit-form input, .profile-card .edit-form textarea {
        width: 100%;
      }
      .profile-card .edit-form > div {
        grid-template-columns: 1fr !important;
      }
      .profile-card .edit-form {
        gap: 1rem;
      }
      .profile-card .profile-actions {
        flex-direction: column;
        gap: 0.7rem;
        width: 100%;
      }
      .btn, .btn-outline {
        width: 100%;
        box-sizing: border-box;
      }
      /* Make Personal Info and Address cards stack fields vertically */
      .profile-card .personal-info-grid,
      .profile-card .address-grid,
      .profile-card .edit-form > div {
        display: flex !important;
        flex-direction: column !important;
        gap: 1rem !important;
      }
      .profile-card .personal-info-grid > div,
      .profile-card .address-grid > div {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <!-- Remove sidebar and use only main content -->
  <div style="min-height:100vh;">
    <header>
      <div class="container header-content">
        <div style="display:flex;align-items:center;gap:1.2rem;flex:1;">
          <div class="logo">Founders Hub</div>
          <a href="IN_home.php" class="header-btn">Home</a>
          <a href="../logout.php" class="header-btn" style="background:#e74c3c;color:#fff;margin-left:0.5rem;" onclick="event.preventDefault(); logoutAndRedirect();">Logout</a>
        </div>
        <div class="user-name" style="margin-right:1rem;">Welcome, <?= htmlspecialchars($user['name']) ?></div>
      </div>
    </header>
    <section class="profile-section">
      <div class="container">
          <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
          <?php endif; ?>
          <?php if ($error): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
          <?php endif; ?>
          <!-- My Profile Card -->
          <div class="profile-card" style="margin-bottom:2.5rem;">
            <div style="display:flex;flex-direction:column;gap:0.5rem;">
              <div style="font-size:1.3rem;font-weight:700;color:var(--accent-gold);">My Profile</div>
              <div style="font-size:1.1rem;font-weight:600;"> <?= htmlspecialchars($user['name']) ?> </div>
              <div style="color:var(--gray-light);font-size:1rem;">Investor</div>
              <div style="color:var(--gray-light);font-size:1rem;"> <?= htmlspecialchars($user['city']) ?><?= $user['city'] && $user['country'] ? ', ' : '' ?><?= htmlspecialchars($user['country']) ?> </div>
            </div>
          </div>
          <!-- Personal Information Card -->
          <div class="profile-card" style="margin-bottom:2.5rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.2rem;">
              <div style="font-size:1.15rem;font-weight:700;color:var(--accent-gold);">Personal Information</div>
              <button onclick="toggleEdit()" class="btn" style="background:#f8961e;color:#fff;"><i class="fas fa-edit"></i> Edit</button>
            </div>
            <div class="personal-info-grid">
              <div><div style="color:var(--gray-light);font-size:0.95rem;">Name</div><div style="font-weight:600;"> <?= htmlspecialchars($user['name']) ?> </div></div>
              <div><div style="color:var(--gray-light);font-size:0.95rem;">Email Address</div><div style="font-weight:600;"> <?= htmlspecialchars($user['email']) ?> </div></div>
              <div><div style="color:var(--gray-light);font-size:0.95rem;">Date of Birth</div><div style="font-weight:600;"> <?= htmlspecialchars($user['date_of_birth']) ?> </div></div>
              <div><div style="color:var(--gray-light);font-size:0.95rem;">Phone Number</div><div style="font-weight:600;"> <?= htmlspecialchars($user['phone']) ?> </div></div>
              <div><div style="color:var(--gray-light);font-size:0.95rem;">User Role</div><div style="font-weight:600;">Investor</div></div>
            </div>
          </div>
          <!-- Address Card -->
          <div class="profile-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.2rem;">
              <div style="font-size:1.15rem;font-weight:700;color:var(--accent-gold);">Address</div>
            </div>
            <div class="address-grid">
              <div><div style="color:var(--gray-light);font-size:0.95rem;">Country</div><div style="font-weight:600;"> <?= htmlspecialchars($user['country']) ?> </div></div>
              <div><div style="color:var(--gray-light);font-size:0.95rem;">City</div><div style="font-weight:600;"> <?= htmlspecialchars($user['city']) ?> </div></div>
            </div>
          </div>
          <!-- Investor Info Card -->
          <div class="profile-card">
            <div style="font-size:1.15rem;font-weight:700;color:var(--accent-gold);margin-bottom:1.2rem;">Investor Information</div>
            <div class="personal-info-grid">
              <div><div style="color:var(--gray-light);font-size:0.95rem;">Industry Focus</div><div style="font-weight:600;"> <?= htmlspecialchars($investor['industry'] ?? '') ?> </div></div>
              <div><div style="color:var(--gray-light);font-size:0.95rem;">Investment Range</div><div style="font-weight:600;"> <?= htmlspecialchars($investor['investment_range'] ?? '') ?> </div></div>
              <div><div style="color:var(--gray-light);font-size:0.95rem;">Bio</div><div style="font-weight:600;"> <?= nl2br(htmlspecialchars($investor['bio'] ?? '')) ?> </div></div>
            </div>
          </div>
          <!-- Edit Form (hidden by default) -->
          <div class="profile-card" id="profileEdit" style="display:none;margin-top:2.5rem;">
            <form method="POST" class="edit-form">
              <h2 style="color:var(--accent-gold);margin-bottom:1.2rem;">Edit Profile</h2>
              <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.2rem 2.5rem;">
                <div><label for="editName">Name</label><input type="text" id="editName" name="name" value="<?= htmlspecialchars($user['name']) ?>" required></div>
                <div><label for="editEmail">Email</label><input type="email" id="editEmail" name="email" value="<?= htmlspecialchars($user['email']) ?>" required></div>
                <div><label for="editPhone">Phone</label><input type="text" id="editPhone" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>"></div>
                <div><label for="editCountry">Country</label><input type="text" id="editCountry" name="country" value="<?= htmlspecialchars($user['country'] ?? '') ?>"></div>
                <div><label for="editCity">City</label><input type="text" id="editCity" name="city" value="<?= htmlspecialchars($user['city'] ?? '') ?>"></div>
                <div><label for="editDOB">Date of Birth</label><input type="date" id="editDOB" name="date_of_birth" value="<?= htmlspecialchars($user['date_of_birth'] ?? '') ?>"></div>
                <div id="industry-fields">
<?php if (!empty($industry_list)): ?>
    <?php foreach ($industry_list as $i => $ind): ?>
        <div class="industry-group" style="display:flex;gap:0.5rem;margin-bottom:0.5rem;">
            <input type="text" name="industry[]" value="<?= htmlspecialchars($ind) ?>" required style="flex:1;">
            <button type="button" class="remove-industry btn btn-outline" onclick="removeIndustry(this)">Remove</button>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="industry-group" style="display:flex;gap:0.5rem;margin-bottom:0.5rem;">
        <input type="text" name="industry[]" value="" required style="flex:1;">
        <button type="button" class="remove-industry btn btn-outline" onclick="removeIndustry(this)">Remove</button>
    </div>
<?php endif; ?>
</div>
<button type="button" class="btn btn-outline" onclick="addIndustry()" style="margin-bottom:1rem;">+ Add Industry</button>
                <div><label for="editInvestmentRange">Investment Range</label><input type="text" id="editInvestmentRange" name="investment_range" value="<?= htmlspecialchars($investor['investment_range'] ?? '') ?>" ></div>
                <div><label for="editBio">Bio</label><textarea id="editBio" name="bio"><?= htmlspecialchars($investor['bio'] ?? '') ?></textarea></div>
              </div>
              <div class="profile-actions" style="margin-top:2rem;">
                <button type="button" onclick="toggleEdit()" class="btn btn-outline"><i class="fas fa-times"></i> Cancel</button>
                <button type="submit" class="btn"><i class="fas fa-save"></i> Save Changes</button>
              </div>
            </form>
          </div>
        </div>
      </section>
    </div>
  </div>
  <script>
    function toggleEdit() {
      const edit = document.getElementById('profileEdit');
      if (edit.style.display === 'none' || edit.style.display === '') {
        edit.style.display = 'block';
        window.scrollTo({ top: edit.offsetTop - 80, behavior: 'smooth' });
      } else {
        edit.style.display = 'none';
      }
    }
  </script>
  <script>
function addIndustry() {
    const container = document.getElementById('industry-fields');
    const div = document.createElement('div');
    div.className = 'industry-group';
    div.style.display = 'flex';
    div.style.gap = '0.5rem';
    div.style.marginBottom = '0.5rem';
    div.innerHTML = `<input type="text" name="industry[]" value="" required style="flex:1;">
        <button type="button" class="remove-industry btn btn-outline" onclick="removeIndustry(this)">Remove</button>`;
    container.appendChild(div);
}
function removeIndustry(btn) {
    const group = btn.parentNode;
    group.parentNode.removeChild(group);
}
</script>
<script>
function logoutAndRedirect() {
  fetch('../logout.php')
    .then(() => { window.location.href = '../login_investor.php'; });
}
</script>
</body>
</html>
