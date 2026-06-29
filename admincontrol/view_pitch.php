<?php
session_start();
require_once '../founders-hub-club/includes/db.php';
if (!isset($_SESSION['admin_id']) || !in_array($_SESSION['admin_role'] ?? '', ['admin', 'super_admin'])) {
    header('Location: login_admin.php');
    exit();
}
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid pitch ID.');
}
$pitch_id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT s.*, u.name as entrepreneur_name, u.email FROM startups s JOIN users u ON s.user_id = u.id WHERE s.id = ?");
$stmt->execute([$pitch_id]);
$pitch = $stmt->fetch();
if (!$pitch) die('Pitch not found.');
// Handle approve/reject
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve_pitch'])) {
        $pdo->prepare("UPDATE startups SET status='approved' WHERE id=?")->execute([$pitch_id]);
        header("Location: view_pitch.php?id=$pitch_id");
        exit();
    } elseif (isset($_POST['reject_pitch'])) {
        $pdo->prepare("UPDATE startups SET status='rejected' WHERE id=?")->execute([$pitch_id]);
        header("Location: view_pitch.php?id=$pitch_id");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>View Pitch | Founders Hub</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <style>
    body { background: #f5f7fa; color: #212529; font-family: 'Poppins', Arial, sans-serif; margin: 0; }
    .container { max-width: 700px; margin: 3rem auto; background: #fff; border-radius: 1.2rem; box-shadow: 0 8px 32px rgba(191,164,111,0.10); padding: 2.5rem 2rem; }
    h1 { color: #2e7d32; font-size: 2rem; margin-bottom: 1.5rem; }
    .info-row { margin-bottom: 1.2rem; }
    .info-label { color: #8bc34a; font-weight: 600; margin-right: 1rem; min-width: 120px; display: inline-block; }
    .file-link { color: #2e7d32; text-decoration: underline; margin-right: 1.5rem; }
    .status-badge { display: inline-block; background: #BFA46F; color: #232324; border-radius: 0.5rem; padding: 0.2rem 0.8rem; font-size: 0.95rem; font-weight: 700; margin-left: 0.5rem; }
    .back-link { display: inline-block; margin-bottom: 2rem; color: #2e7d32; text-decoration: none; font-weight: 600; }
    .bio-box { background: #f8f9fa; border-radius: 0.7rem; padding: 1.2rem; margin-bottom: 1.5rem; color: #333; }
    .action-btn { background: #8bc34a; color: #232324; border: none; border-radius: 0.5rem; padding: 0.7rem 1.5rem; font-weight: 700; cursor: pointer; margin-right: 1rem; transition: background 0.2s; text-align: center; text-decoration: none; display: inline-block; }
    .action-btn.reject { background: #e74c3c; color: #fff; }
    .action-btn.approve { background: #27ae60; color: #fff; }
    .action-btn:hover { background: #388e3c; color: #fff; }
    @media (max-width: 700px) { .container { padding: 1.2rem 0.5rem; } }
  </style>
</head>
<body>
  <div class="container">
    <h1>Pitch Details
      <span class="status-badge <?= htmlspecialchars($pitch['status']) ?>"> <?= ucfirst($pitch['status']) ?> </span>
    </h1>
    <div class="pitch-details">
      <h2>Business Name</h2>
      <p><?= htmlspecialchars($pitch['business_name']) ?></p>
      <h2>Entrepreneur</h2>
      <p><?= htmlspecialchars($pitch['entrepreneur_name']) ?> (<?= htmlspecialchars($pitch['email']) ?>)</p>
      <h2>Description</h2>
      <p><?= nl2br(htmlspecialchars($pitch['description'])) ?></p>
      <h2>Industry</h2>
      <p><?= htmlspecialchars($pitch['industry']) ?></p>
      <h2>Website</h2>
      <p><?= htmlspecialchars($pitch['website']) ?></p>
      <h2>Reason for Investment</h2>
      <p><?= htmlspecialchars($pitch['reason_investment']) ?></p>
      <h2>Pitch Deck</h2>
      <?php if (!empty($pitch['pitch_deck_file'])): ?>
        <a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['pitch_deck_file']) ?>" target="_blank">View Pitch Deck</a>
      <?php else: ?>
        <span style="color:#aaa;">No pitch deck uploaded.</span>
      <?php endif; ?>
      <h2>PowerPoint</h2>
      <?php if (!empty($pitch['powerpoint_file'])): ?>
        <a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['powerpoint_file']) ?>" target="_blank">Download PowerPoint</a>
      <?php else: ?>
        <span style="color:#aaa;">No PowerPoint uploaded.</span>
      <?php endif; ?>
      <h2>Proof of Income</h2>
      <?php if (!empty($pitch['income_proof_file'])): ?>
        <?php $ext = strtolower(pathinfo($pitch['income_proof_file'], PATHINFO_EXTENSION)); ?>
        <?php if (in_array($ext, ['jpg','jpeg','png'])): ?>
          <a href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['income_proof_file']) ?>" target="_blank"><img src="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['income_proof_file']) ?>" alt="Proof" style="max-width:120px;max-height:120px;border-radius:6px;vertical-align:middle;"></a>
        <?php else: ?>
          <a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['income_proof_file']) ?>" target="_blank">View</a>
        <?php endif; ?>
      <?php else: ?>
        <span style="color:#aaa;">No file</span>
      <?php endif; ?>
    </div>
    <?php if ($pitch['status'] === 'pending'): ?>
    <form method="POST" style="margin-top:2rem;display:flex;gap:1rem;">
      <button type="submit" name="approve_pitch" class="action-btn approve">Approve</button>
      <button type="submit" name="reject_pitch" class="action-btn reject">Reject</button>
    </form>
    <?php endif; ?>
    <a href="javascript:history.back()" class="back-link"><i class="fas fa-arrow-left"></i> Back</a>
  </div>
</body>
</html> 