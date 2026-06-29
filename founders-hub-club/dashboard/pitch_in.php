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
// Fetch all approved pitches with entrepreneur info
$stmt = $pdo->prepare("SELECT s.*, u.email as entrepreneur_email, u.name as entrepreneur_name FROM startups s JOIN users u ON s.user_id = u.id WHERE s.status = 'approved' ORDER BY s.id DESC");
$stmt->execute();
$pitches = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Browse Pitches | Founders Hub</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    body { font-family: 'Poppins', Arial, sans-serif; background: #09121b; color: #fff; margin: 0; }
    .container { max-width: 900px; margin: 2.5rem auto; background: #09121b; border-radius: 1.2rem; box-shadow: 0 8px 32px rgba(159,134,95,0.10); padding: 2.5rem 2rem; }
    h1 { color: #9f865f; font-size: 2rem; margin-bottom: 1.2rem; }
    .note { background: #09121b; color: #9f865f; border-left: 4px solid #9f865f; padding: 1rem 1.2rem; border-radius: 0.7rem; margin-bottom: 2rem; font-size: 1rem; }
    .pitch-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2.5rem; }
    @media (max-width: 900px) { .container { padding: 1.2rem 0.5rem; } .pitch-grid { grid-template-columns: 1fr; gap: 1.2rem; } }
    .pitch-card { background: #09121b; border: 1.5px solid #9f865f; border-radius: 1rem; box-shadow: 0 4px 16px rgba(159,134,95,0.07); padding: 1.5rem 1.2rem; position: relative; }
    .pitch-card h2 { color: #9f865f; font-size: 1.2rem; margin-bottom: 0.7rem; }
    .pitch-card p { margin: 0.2rem 0 0.7rem 0; color: #fff; }
    .pitch-card .file-link { color: #9f865f; text-decoration: underline; }
    .pitch-card .contact-btn { background: #8bc34a; color: #09121b; border: none; border-radius: 0.5rem; padding: 0.5rem 1.2rem; font-weight: 700; cursor: pointer; margin-top: 0.7rem; transition: background 0.2s; text-decoration: none; display: inline-block; }
    .pitch-card .contact-btn:hover { background: #9f865f; color: #09121b; }
    .pitch-card .entrepreneur-info { color: #9f865f; font-size: 0.98rem; margin-bottom: 0.7rem; }
  </style>
</head>
<body>
  <div class="container">
    <a href="IN_home.php" class="btn-primary arrow-btn" style="margin-bottom:2rem;display:inline-block;width:48px;height:48px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;"><i class="fas fa-arrow-left"></i></a>
    <h1>Browse Approved Pitches</h1>
    <div class="note">Contact entrepreneurs directly to discuss investment opportunities. Only approved pitches are shown.</div>
    <div class="pitch-grid">
      <?php foreach ($pitches as $pitch): ?>
        <div class="pitch-card">
          <div class="entrepreneur-info"><b>Entrepreneur:</b> <?= htmlspecialchars($pitch['entrepreneur_name']) ?> (<?= htmlspecialchars($pitch['entrepreneur_email']) ?>)</div>
          <h2><?= htmlspecialchars($pitch['business_name']) ?></h2>
          <p><b>Description:</b> <?= nl2br(htmlspecialchars($pitch['description'])) ?></p>
          <p><b>Industry:</b> <?= htmlspecialchars($pitch['industry']) ?></p>
          <p><b>Website:</b> <?= htmlspecialchars($pitch['website']) ?></p>
          <p><b>Reason for Investment:</b> <?= htmlspecialchars($pitch['reason_investment']) ?></p>
          <p><b>Pitch Deck:</b> <?php if (!empty($pitch['pitch_deck_file'])): ?><a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['pitch_deck_file']) ?>" target="_blank">View</a><?php else: ?><span style="color:#aaa;">No file</span><?php endif; ?></p>
          <p><b>Proof of Income:</b> <?php if (!empty($pitch['income_proof_file'])): ?>
            <?php $ext = strtolower(pathinfo($pitch['income_proof_file'], PATHINFO_EXTENSION)); ?>
            <?php if (in_array($ext, ['jpg','jpeg','png'])): ?>
              <a href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['income_proof_file']) ?>" target="_blank"><img src="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['income_proof_file']) ?>" alt="Proof" style="max-width:60px;max-height:60px;border-radius:6px;vertical-align:middle;"></a>
            <?php else: ?>
              <a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['income_proof_file']) ?>" target="_blank">View</a>
            <?php endif; ?>
          <?php else: ?><span style="color:#aaa;">No file</span><?php endif; ?></p>
          <a href="mailto:<?= htmlspecialchars($pitch['entrepreneur_email']) ?>?subject=Interest%20in%20your%20startup%20pitch%20on%20Founders%20Hub" class="contact-btn"><i class="fas fa-envelope"></i> Contact</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>
