<?php
require_once '../includes/auth.php';
requireAdmin();
require_once '../includes/db.php';
$section = $_GET['section'] ?? 'dashboard';
$adminName = $_SESSION['admin_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Panel | Founders Hub</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #2e7d32;
      --primary-light: #4caf50;
      --secondary: #1b5e20;
      --accent: #8bc34a;
      --light: #f8f9fa;
      --dark: #212529;
      --success: #4cc9f0;
      --warning: #f8961e;
      --danger: #ef233c;
      --gray: #adb5bd;
      --white: #ffffff;
      --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
      --hover-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
      --border-radius: 12px;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', Arial, sans-serif; }
    body { background-color: #f5f7fa; color: var(--dark); display: flex; min-height: 100vh; }
    .sidebar { width: 260px; background: var(--white); color: var(--dark); padding: 2rem 0; position: fixed; height: 100vh; box-shadow: var(--card-shadow); border-right: 1px solid #e9ecef; transition: all 0.3s ease; }
    .sidebar-header { padding: 0 2rem 2rem; border-bottom: 1px solid rgba(0, 0, 0, 0.05); }
    .sidebar-header h2 { color: var(--primary); margin-bottom: 0.5rem; font-size: 1.5rem; font-weight: 700; }
    .sidebar-header p { color: var(--gray); font-size: 0.9rem; }
    .nav-item { padding: 1rem 2rem; display: flex; align-items: center; cursor: pointer; transition: all 0.3s; color: var(--dark); text-decoration: none; border-left: 4px solid transparent; font-size: 0.95rem; }
    .nav-item:hover { background: rgba(46, 125, 50, 0.05); border-left: 4px solid var(--primary-light); color: var(--primary); }
    .nav-item.active { background: rgba(46, 125, 50, 0.1); border-left: 4px solid var(--primary); color: var(--primary); font-weight: 600; }
    .nav-item i { margin-right: 1rem; font-size: 1.1rem; width: 24px; text-align: center; }
    .main-content { flex: 1; margin-left: 260px; padding: 2rem 3rem; background-color: #f8fafc; transition: all 0.3s ease; }
    .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(0, 0, 0, 0.05); }
    .header h1 { color: var(--dark); font-weight: 700; display: flex; align-items: center; gap: 0.75rem; font-size: 1.75rem; }
    .header h1 i { color: var(--primary); }
    .btn { padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none; font-size: 0.95rem; }
    .btn-primary { background: var(--primary); color: var(--white); box-shadow: 0 2px 4px rgba(46, 125, 50, 0.2); }
    .btn-primary:hover { background: var(--secondary); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(46, 125, 50, 0.3); }
    .btn-outline { background: transparent; border: 1px solid var(--primary); color: var(--primary); }
    .btn-outline:hover { background: rgba(46, 125, 50, 0.1); box-shadow: 0 2px 4px rgba(46, 125, 50, 0.1); }
    .action-btn { background: var(--primary); color: var(--white); border: none; border-radius: 0.5rem; padding: 0.5rem 1.2rem; font-weight: 600; cursor: pointer; margin-right: 0.5rem; transition: background 0.2s; }
    .action-btn.reject { background: #e74c3c; color: #fff; }
    .action-btn.delete { background: #b71c1c; color: #fff; }
    .action-btn:hover { background: #388e3c; }
    .action-btn.reject:hover, .action-btn.delete:hover { background: #c0392b; }
    table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 1rem; overflow: hidden; margin-bottom: 2rem; }
    th, td { padding: 1rem; text-align: left; }
    th { background: #181818; color: #BFA46F; }
    tr:nth-child(even) { background: #f8f9fa; }
    a.file-link { color: #2e7d32; text-decoration: underline; }
    .msg.success { background: #233a23; color: #38b000; margin-bottom: 1rem; padding: 0.8rem 1rem; border-radius: 0.5rem; text-align: center; }
    .msg.error { background: #3a2323; color: #e74c3c; margin-bottom: 1rem; padding: 0.8rem 1rem; border-radius: 0.5rem; text-align: center; }
    @media (max-width: 1200px) { .main-content { padding: 1.5rem; } }
    @media (max-width: 992px) { .sidebar { width: 200px; } .main-content { margin-left: 200px; } }
    @media (max-width: 768px) { .sidebar { width: 100%; height: auto; position: relative; padding: 1rem; } .main-content { margin-left: 0; padding: 1.5rem; } .header { flex-direction: column; align-items: flex-start; gap: 1rem; } }
  </style>
</head>
<body>
  <div class="sidebar">
    <div class="sidebar-header">
      <h2>Founders Hub</h2>
      <p>Admin Portal</p>
    </div>
    <a href="admin.php" class="nav-item<?= $section === 'dashboard' ? ' active' : '' ?>">
      <i class="fas fa-tachometer-alt"></i>
      <span>Dashboard</span>
    </a>
    <a href="admin.php?section=entrepreneur_mgmt" class="nav-item<?= $section === 'entrepreneur_mgmt' ? ' active' : '' ?>">
      <i class="fas fa-briefcase"></i>
      <span>Entrepreneur Management</span>
    </a>
    <a href="admin.php?section=investor_mgmt" class="nav-item<?= $section === 'investor_mgmt' ? ' active' : '' ?>">
      <i class="fas fa-user-tie"></i>
      <span>Investors Management</span>
    </a>
    <a href="../logout.php" class="nav-item">
      <i class="fas fa-sign-out-alt"></i>
      <span>Logout</span>
    </a>
  </div>
  <div class="main-content">
    <div class="header">
      <h1><i class="fas fa-cog"></i> Admin Dashboard</h1>
      <span class="btn btn-outline"><i class="fas fa-user-cog"></i> Admin: <?= htmlspecialchars($adminName) ?></span>
    </div>
    <?php if (isset($_GET['success'])): ?>
      <div class="msg success">Success: <?= htmlspecialchars($_GET['success']) ?></div>
    <?php elseif (isset($_GET['error'])): ?>
      <div class="msg error">Error: <?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>
    <?php
    if ($section === 'entrepreneur_mgmt' || $section === 'dashboard') {
      $allEntrepreneurs = $pdo->query("SELECT u.id, u.name, u.email, s.business_name, s.pitch_deck_file, s.income_proof_file, s.marketing_budget_file, u.status FROM users u JOIN startups s ON u.id = s.user_id WHERE u.role = 'entrepreneur'")->fetchAll();
    ?>
    <h2>Entrepreneur Management</h2>
    <table>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Business Name</th>
        <th>Pitch Deck</th>
        <th>Income Proof</th>
        <th>Marketing Budget</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
      <?php foreach ($allEntrepreneurs as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['business_name']) ?></td>
        <td><a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($row['pitch_deck_file']) ?>" target="_blank">View</a></td>
        <td><a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($row['income_proof_file']) ?>" target="_blank">View</a></td>
        <td><a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($row['marketing_budget_file']) ?>" target="_blank">View</a></td>
        <td><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
        <td>
          <a href="../view_entrepreneur.php?id=<?= (int)$row['id'] ?>" class="action-btn" style="background:#8bc34a;color:#232324;margin-bottom:4px;">View</a>
          <?php if ($row['status'] === 'pending'): ?>
          <form method="post" action="../includes/admin-action.php" style="display:inline">
            <input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>">
            <input type="hidden" name="role" value="entrepreneur">
            <input type="hidden" name="action" value="approve">
            <button type="submit" class="action-btn">Approve</button>
          </form>
          <form method="post" action="../includes/admin-action.php" style="display:inline">
            <input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>">
            <input type="hidden" name="role" value="entrepreneur">
            <input type="hidden" name="action" value="reject">
            <button type="submit" class="action-btn reject">Reject</button>
          </form>
          <?php endif; ?>
          <form method="post" action="../includes/admin-action.php" style="display:inline">
            <input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>">
            <input type="hidden" name="role" value="entrepreneur">
            <input type="hidden" name="action" value="delete">
            <button type="submit" class="action-btn delete" onclick="return confirm('Delete this entrepreneur?')">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
    <?php }
    if ($section === 'investor_mgmt' || $section === 'dashboard') {
      $allInvestors = $pdo->query("SELECT u.id, u.name, u.email, i.proof_funds_file, i.declaration_file, u.status FROM users u JOIN investors i ON u.id = i.user_id WHERE u.role = 'investor'")->fetchAll();
    ?>
    <h2>Investors Management</h2>
    <table>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Proof of Funds</th>
        <th>Declaration</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
      <?php foreach ($allInvestors as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td>
          <?php if (!empty($row['proof_funds_file'])): ?>
          <a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/investors/<?= urlencode($row['proof_funds_file']) ?>" target="_blank">View</a>
          <?php else: ?>N/A<?php endif; ?>
        </td>
        <td>
          <?php if (!empty($row['declaration_file'])): ?>
          <a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/investors/<?= urlencode($row['declaration_file']) ?>" target="_blank">View</a>
          <?php else: ?>N/A<?php endif; ?>
        </td>
        <td><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
        <td>
          <a href="../view_investor.php?id=<?= (int)$row['id'] ?>" class="action-btn" style="background:#8bc34a;color:#232324;margin-bottom:4px;">View</a>
          <?php if ($row['status'] === 'pending'): ?>
          <form method="post" action="../includes/admin-action.php" style="display:inline">
            <input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>">
            <input type="hidden" name="role" value="investor">
            <input type="hidden" name="action" value="approve">
            <button type="submit" class="action-btn">Approve</button>
          </form>
          <form method="post" action="../includes/admin-action.php" style="display:inline">
            <input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>">
            <input type="hidden" name="role" value="investor">
            <input type="hidden" name="action" value="reject">
            <button type="submit" class="action-btn reject">Reject</button>
          </form>
          <?php endif; ?>
          <form method="post" action="../includes/admin-action.php" style="display:inline">
            <input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>">
            <input type="hidden" name="role" value="investor">
            <input type="hidden" name="action" value="delete">
            <button type="submit" class="action-btn delete" onclick="return confirm('Delete this investor?')">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
    <?php } ?>
  </div>
</body>
</html>
