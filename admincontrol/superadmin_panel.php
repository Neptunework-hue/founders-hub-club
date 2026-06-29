<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once '../founders-hub-club/includes/db.php';
if (!isset($_SESSION['admin_id']) || ($_SESSION['admin_role'] ?? '') !== 'super_admin') {
    header('Location: admin_panel.php');
    exit();
}
// Routing for management sections (must be set before using $section)
$section = $_GET['section'] ?? 'dashboard';
// Token generation (dummy for now, you can implement your own logic)
function generateAdminToken($pdo, $adminId) {
    $token = bin2hex(random_bytes(16));
    $role = 'admin'; // You can allow selection if you want to invite super_admins
    $expiresAt = date('Y-m-d H:i:s', time() + 3600); // 1 hour expiry
    $stmt = $pdo->prepare('INSERT INTO admin_invite_tokens (token, role, created_by, expires_at) VALUES (?, ?, ?, ?)');
    $stmt->execute([$token, $role, $adminId, $expiresAt]);
    return 'https://admincontrol.foundershub.us/admin_signup.php?token=' . $token;
}
// Example stats (replace with your own queries)
$stats = [
    'total_admins' => $pdo->query("SELECT COUNT(*) FROM admin")->fetchColumn(),
    'total_superadmins' => $pdo->query("SELECT COUNT(*) FROM admin WHERE role = 'super_admin'")->fetchColumn(),
    'total_investors' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'investor'")->fetchColumn(),
    'total_entrepreneurs' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'entrepreneur'")->fetchColumn(),
];
$success = $error = '';
$tokenLink = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_token'])) {
    $tokenLink = generateAdminToken($pdo, $_SESSION['admin_id']);
}
$eventSuccess = $eventError = '';
// Handle event creation
if ($section === 'event_mgmt' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title']) && (empty($_POST['event_id']) || !isset($_POST['event_id']))) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    $event_time = $_POST['event_time'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $max_attendees = $_POST['max_attendees'] !== '' ? (int)$_POST['max_attendees'] : null;
    $audience = isset($_POST['audience']) ? implode(',', $_POST['audience']) : null;
    $attachment = null;
    // Handle attachment image upload
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg','jpeg','png'];
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        $ext = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $_FILES['attachment']['tmp_name']);
        finfo_close($finfo);
        if (!in_array($ext, $allowed) || !in_array($mimeType, $allowedMimeTypes)) {
            $eventError = 'Invalid file type for attachment. Only JPG and PNG are allowed.';
        } elseif ($_FILES['attachment']['size'] > 2 * 1024 * 1024) {
            $eventError = 'Attachment must be less than 2MB.';
        } else {
            $uploadDir = __DIR__ . '/uploads/events/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $fileName = 'attachment_' . time() . '_' . uniqid() . '.' . $ext;
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $targetPath)) {
                $attachment = $fileName;
            } else {
                $eventError = 'Failed to upload attachment.';
            }
        }
    }
    if (!$eventError) {
        try {
            $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, event_time, location, attachment, audience, max_attendees, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'upcoming')");
            $stmt->execute([$title, $description, $event_date, $event_time, $location, $attachment, $audience, $max_attendees]);
            header('Location: superadmin_panel.php?section=event_mgmt&success=1');
            exit();
        } catch (Exception $e) {
            $eventError = 'Failed to create event: ' . $e->getMessage();
        }
    }
}
// Show success message if redirected
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $eventSuccess = 'Event created successfully!';
}
// Handle event deletion
if ($section === 'event_mgmt' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_event_id'])) {
    $event_id = (int)$_POST['delete_event_id'];
    $stmt = $pdo->prepare('SELECT attachment FROM events WHERE id = ?');
    $stmt->execute([$event_id]);
    $file = $stmt->fetchColumn();
    if ($file && file_exists(__DIR__ . '/uploads/events/' . $file)) {
        @unlink(__DIR__ . '/uploads/events/' . $file);
    }
    $pdo->prepare('DELETE FROM events WHERE id = ?')->execute([$event_id]);
    $eventSuccess = 'Event deleted.';
}
// Handle event edit (update)
if ($section === 'event_mgmt' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['event_id']) && !empty($_POST['event_id']) && !isset($_POST['delete_event_id'])) {
    $event_id = (int)$_POST['event_id'];
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    $event_time = $_POST['event_time'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $max_attendees = isset($_POST['max_attendees']) && $_POST['max_attendees'] !== '' ? (int)$_POST['max_attendees'] : null;
    $audience = isset($_POST['audience']) ? implode(',', $_POST['audience']) : null;
    $attachment = null;
    // Get old attachment
    $stmt = $pdo->prepare('SELECT attachment FROM events WHERE id = ?');
    $stmt->execute([$event_id]);
    $oldAttachment = $stmt->fetchColumn();
    // Handle attachment image upload
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg','jpeg','png'];
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        $ext = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $_FILES['attachment']['tmp_name']);
        finfo_close($finfo);
        if (!in_array($ext, $allowed) || !in_array($mimeType, $allowedMimeTypes)) {
            $eventError = 'Invalid file type for attachment. Only JPG and PNG are allowed.';
        } elseif ($_FILES['attachment']['size'] > 2 * 1024 * 1024) {
            $eventError = 'Attachment must be less than 2MB.';
        } else {
            $uploadDir = __DIR__ . '/uploads/events/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $fileName = 'attachment_' . time() . '_' . uniqid() . '.' . $ext;
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $targetPath)) {
                $attachment = $fileName;
                if ($oldAttachment && file_exists($uploadDir . $oldAttachment)) @unlink($uploadDir . $oldAttachment);
            } else {
                $eventError = 'Failed to upload attachment.';
            }
        }
    } else {
        $attachment = $oldAttachment;
    }
    if (!$eventError) {
        try {
            $stmt = $pdo->prepare("UPDATE events SET title=?, description=?, event_date=?, event_time=?, location=?, attachment=?, audience=?, max_attendees=? WHERE id=?");
            $stmt->execute([$title, $description, $event_date, $event_time, $location, $attachment, $audience, $max_attendees, $event_id]);
            $eventSuccess = 'Event updated successfully!';
        } catch (Exception $e) {
            $eventError = 'Failed to update event: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Panel | Founders Hub</title>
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
        .sidebar { width: 280px; background: var(--white); color: var(--dark); padding: 2rem 0; position: fixed; height: 100vh; box-shadow: var(--card-shadow); border-right: 1px solid #e9ecef; transition: all 0.3s ease; }
        .sidebar-header { padding: 0 2rem 2rem; border-bottom: 1px solid rgba(0, 0, 0, 0.05); }
        .sidebar-header h2 { color: var(--primary); margin-bottom: 0.5rem; font-size: 1.5rem; font-weight: 700; }
        .sidebar-header p { color: var(--gray); font-size: 0.9rem; }
        .nav-item { padding: 1rem 2rem; display: flex; align-items: center; cursor: pointer; transition: all 0.3s; color: var(--dark); text-decoration: none; border-left: 4px solid transparent; font-size: 0.95rem; }
        .nav-item:hover { background: rgba(46, 125, 50, 0.05); border-left: 4px solid var(--primary-light); color: var(--primary); }
        .nav-item.active { background: rgba(46, 125, 50, 0.1); border-left: 4px solid var(--primary); color: var(--primary); font-weight: 600; }
        .nav-item i { margin-right: 1rem; font-size: 1.1rem; width: 24px; text-align: center; }
        .main-content { flex: 1; margin-left: 280px; padding: 2rem 3rem; background-color: #f8fafc; transition: all 0.3s ease; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(0, 0, 0, 0.05); }
        .header h1 { color: var(--dark); font-weight: 700; display: flex; align-items: center; gap: 0.75rem; font-size: 1.75rem; }
        .header h1 i { color: var(--primary); }
        .btn { padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none; font-size: 0.95rem; }
        .btn-primary { background: var(--primary); color: var(--white); box-shadow: 0 2px 4px rgba(46, 125, 50, 0.2); }
        .btn-primary:hover { background: var(--secondary); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(46, 125, 50, 0.3); }
        .btn-outline { background: transparent; border: 1px solid var(--primary); color: var(--primary); }
        .btn-outline:hover { background: rgba(46, 125, 50, 0.1); box-shadow: 0 2px 4px rgba(46, 125, 50, 0.1); }
        .stats-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: var(--white); border-radius: var(--border-radius); box-shadow: var(--card-shadow); padding: 1.5rem; border-top: 4px solid var(--primary); transition: all 0.3s ease; height: inherit; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: var(--hover-shadow); }
        .stat-title { font-size: 0.9rem; color: var(--gray); margin-bottom: 0.5rem; font-weight: 500; }
        .stat-value { font-size: 1.75rem; font-weight: 700; color: var(--primary); margin-bottom: 0.25rem; }
        .stat-description { font-size: 0.85rem; color: var(--gray); line-height: 1.4; }
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
        .dashboard-card { background: var(--white); border-radius: var(--border-radius); box-shadow: var(--card-shadow); padding: 1.5rem; border-top: 4px solid var(--primary); transition: all 0.3s ease; text-decoration: none; }
        .dashboard-card:hover { transform: translateY(-3px); box-shadow: var(--hover-shadow); }
        .dashboard-card h3 { color: var(--primary); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; }
        .dashboard-card p { color: var(--gray); line-height: 1.5; }
        .dashboard-card h3 i.fas.fa-user-shield { color: var(--primary); }
        @media (max-width: 1200px) { .main-content { padding: 1.5rem; } }
        @media (max-width: 992px) { .sidebar { width: 240px; } .main-content { margin-left: 240px; } }
        @media (max-width: 768px) { .sidebar { width: 100%; height: auto; position: relative; padding: 1rem; } .main-content { margin-left: 0; padding: 1.5rem; } .header { flex-direction: column; align-items: flex-start; gap: 1rem; } .stats-container { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 576px) { .stats-container { grid-template-columns: 1fr; } .dashboard-grid { grid-template-columns: 1fr; } }
        /* Management Table and Action Styles (global for all sections) */
        .ent-table.pitch-mgmt { width: 100%; border-collapse: separate; border-spacing: 0 18px; background: #fff; border-radius: 1.2rem; overflow: hidden; margin-bottom: 2rem; }
        .ent-table.pitch-mgmt th, .ent-table.pitch-mgmt td { padding: 1rem; text-align: left; }
        .ent-table.pitch-mgmt th { background: #2e7d32; color: #fff; font-weight: bold; border-top: 4px solid #2e7d32; border-bottom: 2.5px solid #2e7d32; }
        .ent-table.pitch-mgmt thead tr th:first-child { border-top-left-radius: 1.2rem; }
        .ent-table.pitch-mgmt thead tr th:last-child { border-top-right-radius: 1.2rem; }
        .ent-table.pitch-mgmt tbody tr { background: #fff; border-radius: 1rem; box-shadow: 0 2px 8px rgba(46,125,50,0.04); border: 1.5px solid #e0e0e0; margin-bottom: 18px; }
        .ent-table.pitch-mgmt tbody tr:hover { background: #f8f9fa; }
        .file-link { color: #2e7d32; text-decoration: underline; }
        .status-badge { display: inline-block; background: #BFA46F; color: #232324; border-radius: 0.5rem; padding: 0.2rem 0.8rem; font-size: 0.95rem; font-weight: 700; margin-left: 0.5rem; }
        .action-btn-group { display: flex; flex-direction: column; gap: 0.3rem; align-items: flex-start; }
        .action-btn { background: #8bc34a; color: #232324; border: none; border-radius: 0.5rem; padding: 0.5rem 1.2rem; font-weight: 700; cursor: pointer; transition: background 0.2s; text-align: center; text-decoration: none; min-width: 80px; }
        .action-btn.view { background: #BFA46F; color: #232324; }
        .action-btn.delete { background: #2e7d32; color: #fff; }
        .action-btn.view:hover { background: #d6bc7a; color: #232324; }
        .action-btn.delete:hover { background: #388e3c; color: #fff; }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Founders Hub</h2>
            <p>Super Admin Portal</p>
        </div>
        <a href="superadmin_panel.php" class="nav-item<?= $section === 'dashboard' ? ' active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="superadmin_panel.php?section=admin_mgmt" class="nav-item<?= $section === 'admin_mgmt' ? ' active' : '' ?>">
            <i class="fas fa-user-cog"></i>
            <span>Admin Management</span>
        </a>
        <a href="superadmin_panel.php?section=investor_mgmt" class="nav-item<?= $section === 'investor_mgmt' ? ' active' : '' ?>">
            <i class="fas fa-user-tie"></i>
            <span>Investors Management</span>
        </a>
        <a href="superadmin_panel.php?section=entrepreneur_mgmt" class="nav-item<?= $section === 'entrepreneur_mgmt' ? ' active' : '' ?>">
            <i class="fas fa-briefcase"></i>
            <span>Entrepreneur Management</span>
        </a>
        <a href="superadmin_panel.php?section=pitch_mgmt" class="nav-item<?= $section === 'pitch_mgmt' ? ' active' : '' ?>">
            <i class="fas fa-lightbulb"></i>
            <span>Pitch Management</span>
        </a>
        <a href="superadmin_panel.php?section=event_mgmt" class="nav-item<?= $section === 'event_mgmt' ? ' active' : '' ?>">
            <i class="fas fa-calendar-alt"></i>
            <span>Event Management</span>
        </a>
        <a href="index.php" class="nav-item">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
    <!-- Main Content -->
    <div class="main-content">
        <?php if ($section === 'dashboard'): ?>
            <div class="header">
                <h1><i class="fas fa-cog"></i> Super Admin Dashboard</h1>
                <div style="display: flex; gap: 1rem;">
                    <span class="btn btn-outline">
                        <i class="fas fa-user-shield"></i> Super Admin: <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Super Admin') ?>
                    </span>
                </div>
            </div>
            <!-- Stats Cards -->
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-title">Total Admins</div>
                    <div class="stat-value"><?= $stats['total_admins'] ?></div>
                    <div class="stat-description">Admins registered on the platform</div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Total Super Admins</div>
                    <div class="stat-value"><?= $stats['total_superadmins'] ?></div>
                    <div class="stat-description">Super admins registered on the platform</div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Total Investors</div>
                    <div class="stat-value"><?= $stats['total_investors'] ?></div>
                    <div class="stat-description">Investors registered on the platform</div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Total Entrepreneurs</div>
                    <div class="stat-value"><?= $stats['total_entrepreneurs'] ?></div>
                    <div class="stat-description">Entrepreneurs registered on the platform</div>
                </div>
                <div class="dashboard-card" style="grid-column: span 2;">
                    <h3><i class="fas fa-user-shield"></i> Generate Admin Token</h3>
                    <p>Create a secure, time-limited link to invite new admins.</p>
                    <form method="POST" style="margin-top: 1rem;">
                        <button type="submit" name="generate_token" class="btn btn-primary">
                            <i class="fas fa-key"></i> Generate Token
                        </button>
                    </form>
                    <?php if ($tokenLink): ?>
                        <div style="margin-top: 1.5rem;">
                            <label for="token-link" style="display: block; margin-bottom: 0.5rem;">Generated Link:</label>
                            <input type="text" id="token-link" value="<?= htmlspecialchars($tokenLink) ?>" readonly style="width: 100%; padding: 0.5rem; font-size: 0.9rem; margin-bottom: 0.5rem;">
                            <button onclick="copyToken()" class="btn btn-outline" style="width: 100%;">
                                <i class="fas fa-copy"></i> Copy to Clipboard
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <!-- Quick Links -->
            <div class="dashboard-grid">
                <a href="https://foundershub.us/founders-hub-club/admin_panel.php" class="dashboard-card">
                    <h3><i class="fas fa-user-cog"></i> Go to Admin Panel</h3>
                    <p>Access admin tools and dashboards.</p>
                </a>
                <a href="https://foundershub.us/founders-hub-club/logout.php" class="dashboard-card">
                    <h3><i class="fas fa-sign-out-alt"></i> Logout</h3>
                    <p>Sign out of your super admin account.</p>
                </a>
            </div>
        <?php elseif ($section === 'admin_mgmt'): ?>
            <h1><i class="fas fa-user-cog"></i> Admin Management</h1>
            <?php
            $adminId = $_SESSION['admin_id'];
            $search = isset($_GET['search']) ? trim($_GET['search']) : '';
            $where = '';
            $params = [];
            if ($search !== '') {
                $where = "WHERE (name LIKE ? OR email LIKE ?)";
                $params = ["%$search%", "%$search%"];
            } else {
                $where = '';
            }
            $sql = 'SELECT * FROM admin ' . ($where ? $where . ' ' : '') . 'ORDER BY created_at DESC';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
            // Handle delete admin action
            if ($section === 'admin_mgmt' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_admin'])) {
                $targetId = (int)$_POST['delete_admin'];
                
                // Check if trying to delete self
                if ($targetId === $adminId) {
                    $adminMgmtMsg = 'You cannot delete your own account.';
                } else {
                    // Check if target is a super admin
                    $checkStmt = $pdo->prepare('SELECT role FROM admin WHERE id = ?');
                    $checkStmt->execute([$targetId]);
                    $targetRole = $checkStmt->fetchColumn();
                    
                    if ($targetRole === 'super_admin') {
                        $adminMgmtMsg = 'Super admins cannot delete other super admins.';
                    } else {
                        // Delete the admin
                        $deleteStmt = $pdo->prepare('DELETE FROM admin WHERE id = ?');
                        $deleteStmt->execute([$targetId]);
                        $deleted = $deleteStmt->rowCount();
                        
                        if ($deleted) {
                            $adminMgmtMsg = 'Admin deleted successfully!';
                        } else {
                            $adminMgmtMsg = 'Admin could not be deleted (not found or DB error).';
                        }
                    }
                }
                // Refresh list
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            
            // Handle promote action
            if ($section === 'admin_mgmt' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['promote_admin'])) {
                $targetId = (int)$_POST['promote_admin'];
                
                if ($targetId === $adminId) {
                    $adminMgmtMsg = 'You cannot promote your own account.';
                } else {
                    $stmt = $pdo->prepare('UPDATE admin SET role = "super_admin" WHERE id = ?');
                    if ($stmt->execute([$targetId])) {
                        $adminMgmtMsg = 'Admin promoted to Super Admin successfully!';
                    } else {
                        $adminMgmtMsg = 'Failed to promote admin.';
                    }
                }
                // Refresh list
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            ?>
            <form method="get" action="superadmin_panel.php" style="margin-bottom:1.5rem;display:flex;gap:0.5rem;align-items:center;">
                <input type="hidden" name="section" value="admin_mgmt">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name or email..." style="padding:0.7rem 1rem;border-radius:8px;border:1px solid #ccc;width:260px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
                <?php if ($search !== ''): ?>
                    <a href="superadmin_panel.php?section=admin_mgmt" class="btn btn-outline">Clear</a>
                <?php endif; ?>
            </form>
            <style>
            .msg.success { background: #233a23; color: #38b000; margin-bottom: 1rem; padding: 0.8rem 1rem; border-radius: 0.5rem; text-align: center; }
            .msg.error { background: #3a2323; color: #e74c3c; margin-bottom: 1rem; padding: 0.8rem 1rem; border-radius: 0.5rem; text-align: center; }
            .admin-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 1rem; overflow: hidden; margin-bottom: 2rem; }
            .admin-table th, .admin-table td { padding: 1rem; text-align: left; }
            .admin-table th { background: #2e7d32; color: #fff; }
            .admin-table tr:nth-child(even) { background: #f8f9fa; }
            .role-badge { background: #BFA46F; color: #232324; border-radius: 0.5rem; padding: 0.2rem 0.8rem; font-size: 0.95rem; font-weight: 700; margin-left: 0.5rem; }
            .admin-actions form { display: inline; }
            .btn { background: #2e7d32; color: #fff; border: none; border-radius: 0.5rem; padding: 0.5rem 1.2rem; font-weight: 700; cursor: pointer; margin-right: 0.5rem; transition: background 0.2s; }
            .btn:hover { background: #388e3c; }
            .btn.danger { background: #e74c3c; color: #fff; }
            .btn.danger:hover { background: #b71c1c; }
            .btn.promote { background: #BFA46F; color: #232324; }
            .btn.promote:hover { background: #D6BC7A; }
            </style>
            <table class="admin-table">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($admins as $admin): ?>
                <tr>
                    <td><?= htmlspecialchars($admin['name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($admin['email'] ?? '') ?></td>
                    <td><?= htmlspecialchars($admin['role'] ?? '') ?><?php if ($admin['id'] == $adminId): ?><span class="role-badge">You</span><?php endif; ?></td>
                    <td><?= htmlspecialchars($admin['created_at'] ?? '') ?></td>
                    <td class="admin-actions">
                        <?php if ($admin['id'] != $adminId): ?>
                            <?php if ($admin['role'] !== 'super_admin'): ?>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="delete_admin" value="<?= $admin['id'] ?>">
                                <button type="submit" class="btn danger" onclick="return confirm('Delete this admin?')">Delete</button>
                            </form>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="promote_admin" value="<?= $admin['id'] ?>">
                                <button type="submit" class="btn promote">Promote to Super Admin</button>
                            </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($admins)): ?>
                <tr><td colspan="5" style="text-align:center;">No admins found.</td></tr>
                <?php endif; ?>
            </table>
            <?php if (!empty($adminMgmtMsg)): ?>
                <div class="msg <?= strpos($adminMgmtMsg, 'successfully') !== false ? 'success' : 'error' ?>"><?= htmlspecialchars($adminMgmtMsg) ?></div>
            <?php endif; ?>
        <?php elseif ($section === 'investor_mgmt'): ?>
            <h1><i class="fas fa-user-tie"></i> Investors Management</h1>
            <?php
            $search = isset($_GET['search']) ? trim($_GET['search']) : '';
            $where = '';
            $params = [];
            if ($search !== '') {
                $where = "WHERE (u.name LIKE ? OR u.email LIKE ?) AND u.role = 'investor'";
                $params = ["%$search%", "%$search%"];
            } else {
                $where = "WHERE u.role = 'investor'";
            }
            $sql = "SELECT u.id, u.name, u.email, i.proof_funds_file, i.declaration_file, u.status FROM users u JOIN investors i ON u.id = i.user_id $where";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $allInvestors = $stmt->fetchAll();
            // Handle approve/reject actions
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inv_action'], $_POST['user_id']) && in_array($_POST['inv_action'], ['approve', 'reject'])) {
                $user_id = (int)$_POST['user_id'];
                if ($_POST['inv_action'] === 'approve') {
                    $pdo->prepare("UPDATE users SET status = 'approved' WHERE id = ? AND role = 'investor'")->execute([$user_id]);
                    $invMgmtMsg = 'Investor approved and granted access.';
                } else {
                    // Delete user (and any files if you have them)
                    $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'investor'")->execute([$user_id]);
                    $invMgmtMsg = 'Investor rejected and account deleted.';
                }
                // Refresh list
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $allInvestors = $stmt->fetchAll();
            }
            // Handle delete investor action
            if ($section === 'investor_mgmt' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_investor'])) {
                $user_id = (int)$_POST['delete_investor'];
                // Delete investor files
                $files = $pdo->prepare("SELECT proof_funds_file, declaration_file FROM investors WHERE user_id = ?");
                $files->execute([$user_id]);
                $fileRow = $files->fetch();
                $uploadDir = __DIR__ . '/uploads/investors/';
                foreach (['proof_funds_file', 'declaration_file'] as $fileKey) {
                    if (!empty($fileRow[$fileKey])) {
                        $filePath = $uploadDir . $fileRow[$fileKey];
                        if (file_exists($filePath)) @unlink($filePath);
                    }
                }
                $deleteInvestors = $pdo->prepare("DELETE FROM investors WHERE user_id = ?");
                $deleteInvestors->execute([$user_id]);
                $deleteUsers = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'investor'");
                $deleteUsers->execute([$user_id]);
                $deleted = $deleteUsers->rowCount();
                if ($deleted) {
                    $invMgmtMsg = 'Investor deleted successfully!';
                } else {
                    $invMgmtMsg = 'Investor could not be deleted (not found or DB error).';
                }
                // Refresh list
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $allInvestors = $stmt->fetchAll();
            }
            ?>
            <form method="get" action="superadmin_panel.php" style="margin-bottom:1.5rem;display:flex;gap:0.5rem;align-items:center;">
                <input type="hidden" name="section" value="investor_mgmt">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name or email..." style="padding:0.7rem 1rem;border-radius:8px;border:1px solid #ccc;width:260px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
                <?php if ($search !== ''): ?>
                    <a href="superadmin_panel.php?section=investor_mgmt" class="btn btn-outline">Clear</a>
                <?php endif; ?>
            </form>
            <style>
            .msg.success { background: #233a23; color: #38b000; margin-bottom: 1rem; padding: 0.8rem 1rem; border-radius: 0.5rem; text-align: center; }
            .msg.error { background: #3a2323; color: #e74c3c; margin-bottom: 1rem; padding: 0.8rem 1rem; border-radius: 0.5rem; text-align: center; }
            .inv-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 1rem; overflow: hidden; margin-bottom: 2rem; }
            .inv-table th, .inv-table td { padding: 1rem; text-align: left; }
            .inv-table th { background: #2e7d32; color: #fff; }
            .inv-table tr:nth-child(even) { background: #f8f9fa; }
            .file-link { color: #2e7d32; text-decoration: underline; }
            .action-btn { background: #2e7d32; color: #fff; border: none; border-radius: 0.5rem; padding: 0.5rem 1.2rem; font-weight: 600; cursor: pointer; margin-right: 0.5rem; transition: background 0.2s; }
            .action-btn.reject { background: #e74c3c; color: #fff; }
            .action-btn:hover { background: #388e3c; }
            .action-btn.reject:hover { background: #c0392b; }
            </style>
            <?php if (empty($allInvestors)): ?>
                <tr><td colspan="6" style="text-align:center;">No investors found.</td></tr>
            <?php else: ?>
            <table class="inv-table">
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
                    <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                    <td>
                        <?php if (!empty($row['proof_funds_file'])): ?>
                        <a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/investors/<?= urlencode($row['proof_funds_file'] ?? '') ?>" target="_blank">View</a>
                        <?php else: ?>N/A<?php endif; ?>
                    </td>
                    <td>
                        <?php if (!empty($row['declaration_file'])): ?>
                        <a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/investors/<?= urlencode($row['declaration_file'] ?? '') ?>" target="_blank">View</a>
                        <?php else: ?>N/A<?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars(ucfirst($row['status'] ?? '')) ?></td>
                    <td>
                        <a href="view_investor.php?id=<?= (int)$row['id'] ?>" class="action-btn" style="background:#8bc34a;color:#232324;margin-bottom:4px;">View</a>
                        <?php if ($row['status'] === 'pending'): ?>
                        <form method="post" style="display:inline">
                            <input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>">
                            <input type="hidden" name="inv_action" value="approve">
                            <button type="submit" class="action-btn">Approve</button>
                        </form>
                        <form method="post" style="display:inline">
                            <input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>">
                            <input type="hidden" name="inv_action" value="reject">
                            <button type="submit" class="action-btn reject">Reject</button>
                        </form>
                        <?php endif; ?>
                        <form method="post" style="display:inline">
                            <input type="hidden" name="delete_investor" value="<?= (int)$row['id'] ?>">
                            <button type="submit" class="action-btn danger" onclick="return confirm('Delete this investor?')">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php endif; ?>
            <?php if (!empty($invMgmtMsg)): ?>
                <div class="msg success"><?= htmlspecialchars($invMgmtMsg) ?></div>
            <?php endif; ?>
        <?php elseif ($section === 'entrepreneur_mgmt'): ?>
            <h1><i class="fas fa-briefcase"></i> Entrepreneur Management</h1>
            <?php
            $search = isset($_GET['search']) ? trim($_GET['search']) : '';
            $where = '';
            $params = [];
            if ($search !== '') {
                $where = "WHERE (u.name LIKE ? OR u.email LIKE ? OR s.business_name LIKE ?) AND u.role = 'entrepreneur'";
                $params = ["%$search%", "%$search%", "%$search%"];
            } else {
                $where = "WHERE u.role = 'entrepreneur'";
            }
            $sql = "SELECT u.id, u.name, u.email, s.business_name, s.pitch_deck_file, s.income_proof_file, s.marketing_budget_file, u.status FROM users u LEFT JOIN startups s ON u.id = s.user_id $where";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $allEntrepreneurs = $stmt->fetchAll();
            // Handle approve/reject actions
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ent_action'], $_POST['user_id']) && in_array($_POST['ent_action'], ['approve', 'reject'])) {
                $user_id = (int)$_POST['user_id'];
                if ($_POST['ent_action'] === 'approve') {
                    $pdo->prepare("UPDATE users SET status = 'approved' WHERE id = ? AND role = 'entrepreneur'")->execute([$user_id]);
                    $pdo->prepare("UPDATE startups SET status = 'approved' WHERE user_id = ?")->execute([$user_id]);
                    $entMgmtMsg = 'Entrepreneur approved and granted access.';
                } else {
                    // Delete files
                    $files = $pdo->prepare("SELECT s.pitch_deck_file, s.income_proof_file, s.marketing_budget_file FROM startups s WHERE s.user_id = ?");
                    $files->execute([$user_id]);
                    $fileRow = $files->fetch();
                    $uploadDir = __DIR__ . '/uploads/entrepreneurs/';
                    foreach (['pitch_deck_file', 'income_proof_file', 'marketing_budget_file'] as $fileKey) {
                        if (!empty($fileRow[$fileKey])) {
                            $filePath = $uploadDir . $fileRow[$fileKey];
                            if (file_exists($filePath)) @unlink($filePath);
                        }
                    }
                    $pdo->prepare("DELETE FROM startups WHERE user_id = ?")->execute([$user_id]);
                    $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'entrepreneur'")->execute([$user_id]);
                    $entMgmtMsg = 'Entrepreneur rejected and account deleted.';
                }
                // Refresh list
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $allEntrepreneurs = $stmt->fetchAll();
            }
            // Handle delete entrepreneur action
            if ($section === 'entrepreneur_mgmt' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_entrepreneur'])) {
                $user_id = (int)$_POST['delete_entrepreneur'];
                // Delete entrepreneur files
                $files = $pdo->prepare("SELECT pitch_deck_file, income_proof_file, marketing_budget_file FROM startups WHERE user_id = ?");
                $files->execute([$user_id]);
                $fileRow = $files->fetch();
                $uploadDir = __DIR__ . '/uploads/entrepreneurs/';
                foreach (['pitch_deck_file', 'income_proof_file', 'marketing_budget_file'] as $fileKey) {
                    if (!empty($fileRow[$fileKey])) {
                        $filePath = $uploadDir . $fileRow[$fileKey];
                        if (file_exists($filePath)) @unlink($filePath);
                    }
                }
                $deleteStartups = $pdo->prepare("DELETE FROM startups WHERE user_id = ?");
                $deleteStartups->execute([$user_id]);
                $deleteUsers = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'entrepreneur'");
                $deleteUsers->execute([$user_id]);
                $deleted = $deleteUsers->rowCount();
                if ($deleted) {
                    $entMgmtMsg = 'Entrepreneur deleted successfully!';
                } else {
                    $entMgmtMsg = 'Entrepreneur could not be deleted (not found or DB error).';
                }
                // Refresh list
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $allEntrepreneurs = $stmt->fetchAll();
            }
            ?>
            <form method="get" action="superadmin_panel.php" style="margin-bottom:1.5rem;display:flex;gap:0.5rem;align-items:center;">
                <input type="hidden" name="section" value="entrepreneur_mgmt">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name, email, or business..." style="padding:0.7rem 1rem;border-radius:8px;border:1px solid #ccc;width:260px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
                <?php if ($search !== ''): ?>
                    <a href="superadmin_panel.php?section=entrepreneur_mgmt" class="btn btn-outline">Clear</a>
                <?php endif; ?>
            </form>
            <style>
            .msg.success { background: #233a23; color: #38b000; margin-bottom: 1rem; padding: 0.8rem 1rem; border-radius: 0.5rem; text-align: center; }
            .msg.error { background: #3a2323; color: #e74c3c; margin-bottom: 1rem; padding: 0.8rem 1rem; border-radius: 0.5rem; text-align: center; }
            .ent-table { width: 100%; border-collapse: separate; border-spacing: 0; background: #fff; border-radius: 1.2rem; overflow: hidden; margin-bottom: 2rem; }
            .ent-table th, .ent-table td { padding: 1rem; text-align: left; }
            .ent-table th { background: #2e7d32; color: #fff; font-weight: bold; }
            .ent-table thead tr th:first-child { border-top-left-radius: 1.2rem; }
            .ent-table thead tr th:last-child { border-top-right-radius: 1.2rem; }
            .ent-table tbody tr { background: #fff; border-radius: 1rem; box-shadow: 0 2px 8px rgba(46,125,50,0.04); border: 1.5px solid #e0e0e0; }
            .ent-table tbody tr:hover { background: #f8f9fa; }
            .ent-table tr:nth-child(even) { background: #f8f9fa; }
            .file-link { color: #2e7d32; text-decoration: underline; }
            .status-badge { display: inline-block; background: #BFA46F; color: #232324; border-radius: 0.5rem; padding: 0.2rem 0.8rem; font-size: 0.95rem; font-weight: 700; margin-left: 0.5rem; }
            .action-btn-group { display: flex; flex-direction: column; gap: 0.3rem; align-items: flex-start; }
            .action-btn { background: #8bc34a; color: #232324; border: none; border-radius: 0.5rem; padding: 0.5rem 1.2rem; font-weight: 700; cursor: pointer; transition: background 0.2s; text-align: center; text-decoration: none; min-width: 80px; }
            .action-btn.view { background: #BFA46F; color: #232324; }
            .action-btn.delete { background: #2e7d32; color: #fff; }
            .action-btn.view:hover { background: #d6bc7a; color: #232324; }
            .action-btn.delete:hover { background: #388e3c; color: #fff; }
            </style>
            <?php if (empty($allEntrepreneurs)): ?>
                <tr><td colspan="8" style="text-align:center;">No entrepreneurs found.</td></tr>
            <?php else: ?>
            <table class="ent-table">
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
                    <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['business_name'] ?? 'N/A') ?></td>
                    <td><?php if (!empty($row['pitch_deck_file'])): ?><a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($row['pitch_deck_file'] ?? '') ?>" target="_blank">View</a><?php else: ?>N/A<?php endif; ?></td>
                    <td><?php if (!empty($row['income_proof_file'])): ?><a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($row['income_proof_file'] ?? '') ?>" target="_blank">View</a><?php else: ?>N/A<?php endif; ?></td>
                    <td><?php if (!empty($row['marketing_budget_file'])): ?><a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($row['marketing_budget_file'] ?? '') ?>" target="_blank">View</a><?php else: ?>N/A<?php endif; ?></td>
                    <td><?= htmlspecialchars(ucfirst($row['status'] ?? '')) ?></td>
                    <td>
                        <a href="view_entrepreneur.php?id=<?= (int)$row['id'] ?>" class="action-btn" style="background:#8bc34a;color:#232324;margin-bottom:4px;">View</a>
                        <?php if ($row['status'] === 'pending'): ?>
                        <form method="post" style="display:inline">
                            <input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>">
                            <input type="hidden" name="ent_action" value="approve">
                            <button type="submit" class="action-btn">Approve</button>
                        </form>
                        <form method="post" style="display:inline">
                            <input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>">
                            <input type="hidden" name="ent_action" value="reject">
                            <button type="submit" class="action-btn reject">Reject</button>
                        </form>
                        <?php endif; ?>
                        <form method="post" style="display:inline">
                            <input type="hidden" name="delete_entrepreneur" value="<?= (int)$row['id'] ?>">
                            <button type="submit" class="action-btn danger" onclick="return confirm('Delete this entrepreneur?')">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php endif; ?>
            <?php if (!empty($entMgmtMsg)): ?>
                <div class="msg success"><?= htmlspecialchars($entMgmtMsg) ?></div>
            <?php endif; ?>
        <?php elseif ($section === 'pitch_mgmt'): ?>
<h1><i class="fas fa-lightbulb"></i> Pitch Management</h1>
<?php
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = '';
$params = [];
if ($search !== '') {
    $where = "WHERE (s.business_name LIKE ? OR u.name LIKE ? OR u.email LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%"];
} else {
    $where = '';
}
// Handle delete
if ($section === 'pitch_mgmt' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_pitch'])) {
    $pitch_id = (int)$_POST['delete_pitch'];
    // Get all files for this pitch
    $stmt = $pdo->prepare('SELECT pitch_deck_file, powerpoint_file, income_proof_file, marketing_budget_file FROM startups WHERE id = ?');
    $stmt->execute([$pitch_id]);
    $files = $stmt->fetch();
    $uploadDir = __DIR__ . '/uploads/entrepreneurs/';
    foreach (['pitch_deck_file', 'powerpoint_file', 'income_proof_file', 'marketing_budget_file'] as $fileKey) {
        if (!empty($files[$fileKey])) {
            $filePath = $uploadDir . $files[$fileKey];
            if (file_exists($filePath)) @unlink($filePath);
        }
    }
    $deleteStmt = $pdo->prepare('DELETE FROM startups WHERE id = ?');
    $deleteStmt->execute([$pitch_id]);
    $deleted = $deleteStmt->rowCount();
    if ($deleted) {
        $pitchMgmtMsg = 'Pitch deleted successfully!';
    } else {
        $pitchMgmtMsg = 'Pitch could not be deleted (not found or DB error).';
    }
}
// Now fetch the updated list
$sql = "SELECT s.*, u.name as entrepreneur_name, u.email FROM startups s JOIN users u ON s.user_id = u.id $where ORDER BY s.status DESC, s.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pitches = $stmt->fetchAll();
?>
<form method="get" action="superadmin_panel.php" style="margin-bottom:1.5rem;display:flex;gap:0.5rem;align-items:center;">
  <input type="hidden" name="section" value="pitch_mgmt">
  <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by business, entrepreneur, or email..." style="padding:0.7rem 1rem;border-radius:8px;border:1px solid #ccc;width:260px;">
  <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
  <?php if ($search !== ''): ?>
    <a href="superadmin_panel.php?section=pitch_mgmt" class="btn btn-outline">Clear</a>
  <?php endif; ?>
</form>
<?php if (!empty($pitchMgmtMsg)): ?>
    <div class="msg success"><?= htmlspecialchars($pitchMgmtMsg) ?></div>
<?php endif; ?>
<table class="ent-table pitch-mgmt">
  <thead>
    <tr>
      <th>Business Name</th>
      <th>Entrepreneur</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
  <?php if (empty($pitches)): ?>
    <tr><td colspan="4" style="text-align:center;">No pitches found.</td></tr>
  <?php else: foreach ($pitches as $pitch): ?>
    <tr>
      <td><?= htmlspecialchars($pitch['business_name'] ?? '') ?></td>
      <td><?= htmlspecialchars($pitch['entrepreneur_name'] ?? '') ?> (<?= htmlspecialchars($pitch['email'] ?? '') ?>)</td>
      <td><span class="status-badge <?= htmlspecialchars($pitch['status'] ?? '') ?>" style="padding:0.3rem 1rem;border-radius:0.7rem;font-weight:700;font-size:1rem;<?= $pitch['status']==='approved'?'background:#27ae60;color:#fff;':($pitch['status']==='rejected'?'background:#e74c3c;color:#fff;':'background:#f8961e;color:#232324;') ?>"><?= ucfirst($pitch['status'] ?? '') ?></span></td>
      <td><div class="action-btn-group"><a href="view_pitch.php?id=<?= (int)$pitch['id'] ?>" class="action-btn view">View</a><form method="post" style="display:inline;"><input type="hidden" name="delete_pitch" value="<?= (int)$pitch['id'] ?>"><button type="submit" class="action-btn delete" onclick="return confirm('Delete this pitch?')">Delete</button></form></div></td>
    </tr>
  <?php endforeach; endif; ?>
  </tbody>
</table>
<?php endif; ?>
<?php if ($section === 'event_mgmt'): ?>
<h1><i class="fas fa-calendar-alt"></i> Event Management</h1>
<?php
$events = $pdo->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date DESC")->fetchAll();
// Get save counts for all events
$eventIds = array_column($events, 'id');
$saveCounts = [];
if ($eventIds) {
    $in = str_repeat('?,', count($eventIds) - 1) . '?';
    $stmt = $pdo->prepare("SELECT event_id, COUNT(*) as cnt FROM saved_events WHERE event_id IN ($in) GROUP BY event_id");
    $stmt->execute($eventIds);
    foreach ($stmt->fetchAll() as $row) {
        $saveCounts[$row['event_id']] = $row['cnt'];
    }
}
?>
<?php if ($eventSuccess): ?><div class="msg success"><?= htmlspecialchars($eventSuccess) ?></div><?php endif; ?>
<?php if ($eventError): ?><div class="msg error"><?= htmlspecialchars($eventError) ?></div><?php endif; ?>
<!-- FAB for adding event -->
<button class="fab" onclick="openCreateEventModal()"><i class="fas fa-plus"></i></button>
<style>
.fab {
  position: fixed;
  bottom: 2.5rem;
  right: 2.5rem;
  background: #2e7d32;
  color: #fff;
  border: none;
  border-radius: 50%;
  width: 60px;
  height: 60px;
  font-size: 2.5rem;
  box-shadow: 0 4px 16px rgba(46,125,50,0.15);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  z-index: 2001;
  transition: background 0.2s;
}
.fab:hover { background: #388e3c; }
</style>
<table class="ent-table pitch-mgmt" style="margin-top:1.5rem;">
  <thead>
    <tr>
      <th>Title</th>
      <th>Date</th>
      <th>Time</th>
      <th>Location</th>
      <th>Banner</th>
      <th>Audience</th>
      <th>Max Attendees</th>
      <th>Status</th>
      <th>Saves</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($events as $event): ?>
    <tr>
      <td><?= htmlspecialchars($event['title'] ?? '') ?></td>
      <td><?= htmlspecialchars($event['event_date'] ?? '') ?></td>
      <td><?= htmlspecialchars($event['event_time'] ?? '') ?></td>
      <td><?= htmlspecialchars($event['location'] ?? '') ?></td>
      <td><?php if (!empty($event['banner'])): ?><img src="https://foundershub.us/admincontrol/uploads/events/<?= urlencode($event['banner']) ?>" alt="Banner" style="max-width:120px;max-height:60px;border-radius:8px;" /><?php elseif (!empty($event['attachment'])): ?><img src="https://foundershub.us/admincontrol/uploads/events/<?= urlencode($event['attachment']) ?>" alt="Banner" style="max-width:120px;max-height:60px;border-radius:8px;" /><?php else: ?>N/A<?php endif; ?></td>
      <td><?= htmlspecialchars($event['audience'] ?? '') ?></td>
      <td><?= htmlspecialchars($event['max_attendees'] ?? '') ?></td>
      <td><span class="status-badge <?= htmlspecialchars($event['status'] ?? '') ?>" style="padding:0.3rem 1rem;border-radius:0.7rem;font-weight:700;font-size:1rem;<?= $event['status']==='upcoming'?'background:#27ae60;color:#fff;':($event['status']==='completed'?'background:#8bc34a;color:#232324;':'background:#f8961e;color:#232324;') ?>"><?= ucfirst($event['status'] ?? '') ?></span></td>
      <td><?= isset($saveCounts[$event['id']]) ? $saveCounts[$event['id']] : 0 ?></td>
      <td>
        <div class="action-btn-group">
          <button type="button" class="action-btn view" onclick="editEvent(<?= (int)$event['id'] ?>)">Edit</button>
        <form method="post" style="display:inline;" onsubmit="return confirm('Delete this event?');">
          <input type="hidden" name="delete_event_id" value="<?= (int)$event['id'] ?>">
            <button type="submit" class="action-btn delete">Delete</button>
        </form>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($events)): ?><tr><td colspan="10" style="text-align:center;">No events found.</td></tr><?php endif; ?>
  </tbody>
</table>
<!-- Modal for add/edit event -->
<div class="modal-bg" id="eventModalBg" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.5);z-index:2000;align-items:center;justify-content:center;">
  <div class="modal" style="background:#fff;color:#232324;border-radius:1.2rem;padding:0;max-width:500px;width:95vw;box-shadow:0 8px 32px rgba(191,164,111,0.10);position:relative;overflow:hidden;max-height:80vh;display:flex;flex-direction:column;">
    <div class="modal-header" style="background:#2e7d32;color:#fff;padding:1.2rem 2rem 1rem 2rem;font-size:1.3rem;font-weight:700;letter-spacing:0.5px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
      <span id="modalTitle">Create Event</span>
      <button class="modal-close" onclick="document.getElementById('eventModalBg').style.display='none'" style="background:none;border:none;color:#fff;font-size:1.5rem;cursor:pointer;">&times;</button>
    </div>
    <div style="overflow-y:auto;flex:1;">
      <form method="post" id="eventForm" enctype="multipart/form-data" style="padding:2rem 1.5rem 1.5rem 1.5rem;">
        <input type="hidden" name="event_id" id="event_id">
        <div style="margin-bottom:1.2rem;">
          <label for="title" style="font-weight:600;">Event Title</label>
          <input type="text" id="title" name="title" required style="width:100%;margin-top:0.3rem;margin-bottom:0.7rem;">
          <label for="description" style="font-weight:600;">Description</label>
          <textarea id="description" name="description" rows="4" placeholder="Event details, Markdown supported" required style="width:100%;margin-top:0.3rem;"></textarea>
        </div>
        <hr style="margin:1.2rem 0;">
        <div style="margin-bottom:1.2rem;">
          <label for="event_date" style="font-weight:600;">Date</label>
          <input type="date" id="event_date" name="event_date" required style="width:100%;margin-top:0.3rem;margin-bottom:0.7rem;">
          <label for="event_time" style="font-weight:600;">Time</label>
          <input type="time" id="event_time" name="event_time" required style="width:100%;margin-top:0.3rem;">
        </div>
        <hr style="margin:1.2rem 0;">
        <div style="margin-bottom:1.2rem;">
          <label for="location" style="font-weight:600;">Location (physical or link)</label>
          <input type="text" id="location" name="location" required style="width:100%;margin-top:0.3rem;">
        </div>
        <hr style="margin:1.2rem 0;">
        <div style="margin-bottom:1.2rem;">
          <label style="font-weight:600;">Target Audience</label>
          <div style="margin-bottom:0.7rem;margin-top:0.3rem;">
            <label style="margin-right:1rem;"><input type="checkbox" name="audience[]" value="entrepreneurs"> Entrepreneurs</label>
            <label style="margin-right:1rem;"><input type="checkbox" name="audience[]" value="investors"> Investors</label>
            <label><input type="checkbox" name="audience[]" value="both"> Both</label>
          </div>
        </div>
        <hr style="margin:1.2rem 0;">
        <div style="margin-bottom:1.2rem;">
          <label for="max_attendees" style="font-weight:600;">Max Attendees (optional)</label>
          <input type="number" id="max_attendees" name="max_attendees" min="1" style="width:100%;margin-top:0.3rem;">
        </div>
        <hr style="margin:1.2rem 0;">
        <div style="margin-bottom:1.2rem;">
          <label for="attachment" style="font-weight:600;">Banner Image (optional)</label>
          <input type="file" id="attachment" name="attachment" accept="image/jpeg,image/png" style="margin-top:0.3rem;">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:1.2rem;">Save Event</button>
      </form>
    </div>
  </div>
</div>
<script>
function editEvent(id) {
  const event = eventsData.find(e => e.id == id);
  if (!event) return;
  document.getElementById('event_id').value = event.id;
  document.getElementById('title').value = event.title;
  document.getElementById('description').value = event.description;
  document.getElementById('event_date').value = event.event_date;
  document.getElementById('event_time').value = event.event_time;
  document.getElementById('location').value = event.location;
  document.getElementById('max_attendees').value = event.max_attendees || '';
  // Set checkboxes
  const aud = (event.audience||'').split(',');
  document.querySelectorAll('input[name="audience[]"]').forEach(cb => { cb.checked = aud.includes(cb.value); });
  document.getElementById('modalTitle').textContent = 'Edit Event';
  document.getElementById('eventModalBg').style.display = 'flex';
}
function openCreateEventModal() {
  document.getElementById('event_id').value = '';
  document.getElementById('title').value = '';
  document.getElementById('description').value = '';
  document.getElementById('event_date').value = '';
  document.getElementById('event_time').value = '';
  document.getElementById('location').value = '';
  document.getElementById('max_attendees').value = '';
  document.querySelectorAll('input[name="audience[]"]').forEach(cb => { cb.checked = false; });
  document.getElementById('modalTitle').textContent = 'Create Event';
  document.getElementById('eventModalBg').style.display = 'flex';
}
document.getElementById('eventModalBg').addEventListener('click', function(e) {
  if (e.target === this) {
    this.style.display = 'none';
    document.getElementById('modalTitle').textContent = 'Create Event';
  }
});
// Pass events data to JS
const eventsData = <?php echo json_encode($events); ?>;
</script>
<?php endif; ?>
    </div>
    <script>
    function copyToken() {
        const tokenInput = document.getElementById('token-link');
        tokenInput.select();
        tokenInput.setSelectionRange(0, 99999); // For mobile devices
        try {
            document.execCommand('copy');
            alert('Token copied to clipboard!');
        } catch (err) {
            alert('Failed to copy token. Please manually copy it.');
        }
    }
    </script>
</body>
</html> 