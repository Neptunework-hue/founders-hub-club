<?php
session_start();
require_once '../founders-hub-club/includes/db.php';
if (!isset($_SESSION['admin_id']) || ($_SESSION['admin_role'] ?? '') !== 'super_admin') {
    header('Location: admin_dashboard.php');
    exit();
}
$adminId = $_SESSION['admin_id'];
$success = '';
$error = '';

// Handle delete admin
if (isset($_POST['delete_admin']) && isset($_POST['admin_id'])) {
    $deleteId = (int)$_POST['admin_id'];
    if ($deleteId !== $adminId) {
        $stmt = $pdo->prepare('DELETE FROM admin WHERE id = ? AND role != "super_admin"');
        if ($stmt->execute([$deleteId])) {
            $success = 'Admin deleted.';
        } else {
            $error = 'Failed to delete admin.';
        }
    } else {
        $error = 'You cannot delete yourself.';
    }
}
// Handle promote to super admin
if (isset($_POST['promote_admin']) && isset($_POST['admin_id'])) {
    $promoteId = (int)$_POST['admin_id'];
    if ($promoteId !== $adminId) {
        $stmt = $pdo->prepare('UPDATE admin SET role = "super_admin" WHERE id = ?');
        if ($stmt->execute([$promoteId])) {
            $success = 'Admin promoted to Super Admin.';
        } else {
            $error = 'Failed to promote admin.';
        }
    } else {
        $error = 'You are already a super admin.';
    }
}
// Handle invite link generation
if (isset($_POST['generate_invite'])) {
    $inviteRole = $_POST['invite_role'] === 'super_admin' ? 'super_admin' : 'admin';
    $expiresIn = max(1, (int)$_POST['expires_in']);
    $expiresAt = date('Y-m-d H:i:s', time() + $expiresIn * 3600);
    $token = bin2hex(random_bytes(32));
    $stmt = $pdo->prepare('INSERT INTO admin_invite_tokens (token, role, created_by, expires_at) VALUES (?, ?, ?, ?)');
    if ($stmt->execute([$token, $inviteRole, $adminId, $expiresAt])) {
        $success = 'Invite link generated!';
    } else {
        $error = 'Failed to generate invite link.';
    }
}
// Fetch all admins
$admins = $pdo->query('SELECT * FROM admin ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
// Fetch active invite links
$now = date('Y-m-d H:i:s');
$stmt = $pdo->prepare('SELECT * FROM admin_invite_tokens WHERE is_used = 0 AND expires_at > ? ORDER BY created_at DESC');
$stmt->execute([$now]);
$invites = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Super Admin Panel | Founders Hub</title>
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
      color: var(--white);
      min-height: 100vh;
    }
    .container {
      max-width: 900px;
      margin: 3rem auto;
      background: #2d2d2d;
      border-radius: 1.2rem;
      box-shadow: 0 8px 32px rgba(191,164,111,0.10);
      padding: 2.5rem 2rem;
    }
    h1 {
      color: var(--accent-gold);
      font-size: 2.2rem;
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
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 2.5rem;
      background: #232324;
      border-radius: 0.7rem;
      overflow: hidden;
    }
    th, td {
      padding: 0.9rem 0.7rem;
      text-align: left;
    }
    th {
      background: var(--accent-gold);
      color: var(--bg-color);
      font-weight: 700;
    }
    tr:nth-child(even) { background: #282828; }
    tr:nth-child(odd) { background: #232324; }
    .admin-actions form { display: inline; }
    .btn {
      background: var(--accent-gold);
      color: var(--bg-color);
      border: none;
      border-radius: 0.4rem;
      padding: 0.4rem 1.1rem;
      font-weight: 700;
      cursor: pointer;
      margin-right: 0.5rem;
      transition: background 0.2s, color 0.2s;
    }
    .btn:hover { background: var(--accent-hover); }
    .btn.danger { background: var(--danger); color: var(--white); }
    .btn.danger:hover { background: #c0392b; }
    .btn.promote { background: var(--success); color: var(--white); }
    .btn.promote:hover { background: #218c3a; }
    .invite-form {
      margin-bottom: 2.5rem;
      background: #232324;
      border-radius: 0.7rem;
      padding: 1.5rem 1.2rem;
    }
    .invite-list {
      margin-top: 2.5rem;
      background: #232324;
      border-radius: 0.7rem;
      padding: 1.5rem 1.2rem;
    }
    .invite-link {
      word-break: break-all;
      color: var(--accent-gold);
      font-size: 1rem;
      margin-bottom: 0.5rem;
      display: block;
    }
    .role-badge {
      display: inline-block;
      background: var(--accent-gold);
      color: var(--bg-color);
      font-weight: 700;
      border-radius: 0.5rem;
      padding: 0.2rem 0.8rem;
      font-size: 0.95rem;
      margin-left: 0.5rem;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Super Admin Panel</h1>
    <?php if ($success): ?><div class="msg success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <h2>All Admins</h2>
    <table>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Created</th>
        <th>Actions</th>
      </tr>
      <?php foreach ($admins as $admin): ?>
        <tr>
          <td><?= htmlspecialchars($admin['name']) ?></td>
          <td><?= htmlspecialchars($admin['email']) ?></td>
          <td><?= htmlspecialchars($admin['role']) ?><?php if ($admin['id'] == $adminId): ?><span class="role-badge">You</span><?php endif; ?></td>
          <td><?= htmlspecialchars($admin['created_at']) ?></td>
          <td class="admin-actions">
            <?php if ($admin['id'] != $adminId): ?>
              <form method="post" style="display:inline;">
                <input type="hidden" name="admin_id" value="<?= $admin['id'] ?>">
                <button type="submit" name="delete_admin" class="btn danger" onclick="return confirm('Delete this admin?')">Delete</button>
              </form>
              <?php if ($admin['role'] !== 'super_admin'): ?>
                <form method="post" style="display:inline;">
                  <input type="hidden" name="admin_id" value="<?= $admin['id'] ?>">
                  <button type="submit" name="promote_admin" class="btn promote">Promote to Super Admin</button>
                </form>
              <?php endif; ?>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
    <div class="invite-form">
      <h2>Generate One-Time Invite Link</h2>
      <form method="post">
        <label for="invite_role">Role:</label>
        <select name="invite_role" id="invite_role" required>
          <option value="admin">Admin</option>
          <option value="super_admin">Super Admin</option>
        </select>
        <label for="expires_in" style="margin-left:1.5rem;">Expires in (hours):</label>
        <input type="number" name="expires_in" id="expires_in" value="1" min="1" max="48" style="width:60px;">
        <button type="submit" name="generate_invite" class="btn">Generate Link</button>
      </form>
    </div>
    <div class="invite-list">
      <h2>Active Invite Links</h2>
      <?php if (count($invites) === 0): ?>
        <p style="color:#aaa;">No active invite links.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($invites as $invite): ?>
            <li>
              <span class="invite-link">
                <?= htmlspecialchars('https://foundershub.us/founders-hub-club/admin_signup.php?token=' . $invite['token']) ?>
              </span>
              <span class="role-badge">Role: <?= htmlspecialchars($invite['role']) ?></span>
              <span style="color:#aaa;">Expires: <?= htmlspecialchars($invite['expires_at']) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</body>
</html> 