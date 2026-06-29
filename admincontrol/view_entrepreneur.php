<?php
require_once '../founders-hub-club/includes/db.php';
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid request.');
}
$user_id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT u.name, u.email, u.status, u.date_of_birth, u.country, u.city, u.phone, s.business_name, s.description, s.idea_explanation, s.pitch_deck_file, s.income_proof_file, s.marketing_budget_file FROM users u LEFT JOIN startups s ON u.id = s.user_id WHERE u.id = ? AND u.role = 'entrepreneur'");
$stmt->execute([$user_id]);
$row = $stmt->fetch();
if (!$row) { die('Entrepreneur not found.'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Entrepreneur Detail | Founders Hub</title>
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
  </style>
</head>
<body>
  <div class="container">
    <a href="javascript:history.back()" class="back-link"><i class="fas fa-arrow-left"></i> Back</a>
    <h1><i class="fas fa-briefcase"></i> Entrepreneur Detail</h1>
    <div class="info-row"><span class="info-label">Name:</span> <?= htmlspecialchars($row['name']) ?></div>
    <div class="info-row"><span class="info-label">Email:</span> <?= htmlspecialchars($row['email']) ?></div>
    <div class="info-row"><span class="info-label">Business Name:</span> <?= htmlspecialchars($row['business_name'] ?? 'N/A') ?></div>
    <div class="info-row"><span class="info-label">Status:</span> <span class="status-badge"><?= htmlspecialchars(ucfirst($row['status'])) ?></span></div>
    <div class="info-row"><span class="info-label">Date of Birth:</span> <?= htmlspecialchars($row['date_of_birth']) ?></div>
    <div class="info-row"><span class="info-label">Country:</span> <?= htmlspecialchars($row['country']) ?></div>
    <div class="info-row"><span class="info-label">City:</span> <?= htmlspecialchars($row['city']) ?></div>
    <div class="info-row"><span class="info-label">Phone:</span> <?= htmlspecialchars($row['phone']) ?></div>
    <div class="info-row"><span class="info-label">Reason for Investment:</span></div>
    <div class="bio-box"><?= nl2br(htmlspecialchars($row['description'] ?? 'N/A')) ?></div>
    <div class="info-row"><span class="info-label">Simple Idea Explanation:</span></div>
    <div class="bio-box"><?= nl2br(htmlspecialchars($row['idea_explanation'] ?? 'N/A')) ?></div>
    <div class="info-row">
      <span class="info-label">Pitch Deck:</span>
      <?php if (!empty($row['pitch_deck_file'])): ?>
        <a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($row['pitch_deck_file']) ?>" target="_blank">View</a>
      <?php else: ?>N/A<?php endif; ?>
    </div>
    <div class="info-row">
      <span class="info-label">Income Proof:</span>
      <?php if (!empty($row['income_proof_file'])): ?>
        <a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($row['income_proof_file']) ?>" target="_blank">View</a>
      <?php else: ?>N/A<?php endif; ?>
    </div>
    <div class="info-row">
      <span class="info-label">Marketing Budget:</span>
      <?php if (!empty($row['marketing_budget_file'])): ?>
        <a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($row['marketing_budget_file']) ?>" target="_blank">View</a>
      <?php else: ?>N/A<?php endif; ?>
    </div>
  </div>
</body>
</html> 