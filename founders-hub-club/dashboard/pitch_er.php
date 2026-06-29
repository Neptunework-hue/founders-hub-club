<?php
require_once '../includes/auth.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'entrepreneur') {
    header('Location: /founders-hub-club/login.html');
    exit();
}
require_once '../includes/db.php';
$user_id = $_SESSION['user_id'];
$success = $error = '';
// Show and clear session message
if (isset($_SESSION['pitch_success'])) {
    $success = $_SESSION['pitch_success'];
    unset($_SESSION['pitch_success']);
}
if (isset($_SESSION['pitch_error'])) {
    $error = $_SESSION['pitch_error'];
    unset($_SESSION['pitch_error']);
}
// Handle create/edit/delete pitch
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_pitch']) && isset($_POST['pitch_id'])) {
        // Delete pitch
        $stmt = $pdo->prepare("SELECT pitch_deck_file FROM startups WHERE id = ? AND user_id = ?");
        $stmt->execute([$_POST['pitch_id'], $user_id]);
        $file = $stmt->fetchColumn();
        if ($file && file_exists('../uploads/entrepreneurs/' . $file)) {
            @unlink('../uploads/entrepreneurs/' . $file);
        }
        $stmt = $pdo->prepare("SELECT income_proof_file FROM startups WHERE id = ? AND user_id = ?");
        $stmt->execute([$_POST['pitch_id'], $user_id]);
        $incomeFile = $stmt->fetchColumn();
        if ($incomeFile && file_exists('../uploads/entrepreneurs/' . $incomeFile)) {
            @unlink('../uploads/entrepreneurs/' . $incomeFile);
        }
        $stmt = $pdo->prepare("DELETE FROM startups WHERE id = ? AND user_id = ?");
        $stmt->execute([$_POST['pitch_id'], $user_id]);
        $_SESSION['pitch_success'] = 'Pitch deleted.';
        header('Location: pitch_er.php');
        exit();
    } else {
        $isEdit = isset($_POST['pitch_id']) && $_POST['pitch_id'] !== '';
        $business_name = trim($_POST['business_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $industry = trim($_POST['industry'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $reason_investment = trim($_POST['reason_investment'] ?? '');
        $pitch_deck_file = '';
        $powerpoint_file = '';
        $income_proof_file = '';
        if ($isEdit) {
            // Get existing file if not uploading new
            $stmt = $pdo->prepare("SELECT pitch_deck_file FROM startups WHERE id = ? AND user_id = ?");
            $stmt->execute([$_POST['pitch_id'], $user_id]);
            $pitch_deck_file = $stmt->fetchColumn();
            $stmt = $pdo->prepare("SELECT powerpoint_file FROM startups WHERE id = ? AND user_id = ?");
            $stmt->execute([$_POST['pitch_id'], $user_id]);
            $powerpoint_file = $stmt->fetchColumn();
            $stmt = $pdo->prepare("SELECT income_proof_file FROM startups WHERE id = ? AND user_id = ?");
            $stmt->execute([$_POST['pitch_id'], $user_id]);
            $income_proof_file = $stmt->fetchColumn();
        }
        // Handle pitch deck upload
        if (isset($_FILES['pitch_deck']) && $_FILES['pitch_deck']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/entrepreneurs/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $ext = pathinfo($_FILES['pitch_deck']['name'], PATHINFO_EXTENSION);
            $fileName = 'pitch_' . $user_id . '_' . time() . '.' . $ext;
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['pitch_deck']['tmp_name'], $targetPath)) {
                $pitch_deck_file = $fileName;
            } else {
                $_SESSION['pitch_error'] = 'Failed to upload pitch deck.';
                header('Location: pitch_er.php');
                exit();
            }
        }
        // Handle PowerPoint upload
        if (isset($_FILES['powerpoint']) && $_FILES['powerpoint']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/entrepreneurs/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $ext = pathinfo($_FILES['powerpoint']['name'], PATHINFO_EXTENSION);
            $fileName = 'powerpoint_' . $user_id . '_' . time() . '.' . $ext;
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['powerpoint']['tmp_name'], $targetPath)) {
                $powerpoint_file = $fileName;
            } else {
                $_SESSION['pitch_error'] = 'Failed to upload PowerPoint.';
                header('Location: pitch_er.php');
                exit();
            }
        }
        if (isset($_FILES['income_proof']) && $_FILES['income_proof']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/entrepreneurs/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $ext = strtolower(pathinfo($_FILES['income_proof']['name'], PATHINFO_EXTENSION));
            $fileName = 'income_' . $user_id . '_' . time() . '.' . $ext;
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['income_proof']['tmp_name'], $targetPath)) {
                $income_proof_file = $fileName;
            } else {
                $_SESSION['pitch_error'] = 'Failed to upload proof of income.';
                header('Location: pitch_er.php');
                exit();
            }
        }
        if (!$error) {
            if ($isEdit) {
                $stmt = $pdo->prepare("UPDATE startups SET business_name=?, description=?, industry=?, website=?, reason_investment=?, pitch_deck_file=?, powerpoint_file=?, income_proof_file=?, status='pending' WHERE id=? AND user_id=?");
                $stmt->execute([$business_name, $description, $industry, $website, $reason_investment, $pitch_deck_file, $powerpoint_file, $income_proof_file, $_POST['pitch_id'], $user_id]);
                $_SESSION['pitch_success'] = 'Pitch updated and sent for admin approval.';
            } else {
                $stmt = $pdo->prepare("INSERT INTO startups (user_id, business_name, description, industry, website, reason_investment, pitch_deck_file, powerpoint_file, income_proof_file, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
                $stmt->execute([$user_id, $business_name, $description, $industry, $website, $reason_investment, $pitch_deck_file, $powerpoint_file, $income_proof_file]);
                $_SESSION['pitch_success'] = 'Pitch created and sent for admin approval.';
            }
            header('Location: pitch_er.php');
            exit();
        }
    }
}
// Fetch all pitches
$stmt = $pdo->prepare("SELECT * FROM startups WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$pitches = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Pitches | Founders Hub</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    body { font-family: 'Poppins', Arial, sans-serif; background: #09121b; color: #fff; margin: 0; }
    .container { max-width: 900px; margin: 2.5rem auto; background: #09121b; border-radius: 1.2rem; box-shadow: 0 8px 32px rgba(159,134,95,0.10); padding: 2.5rem 2rem; }
    h1 { color: #9f865f; font-size: 2rem; margin-bottom: 1.2rem; }
    .status-badge { display: inline-block; padding: 0.3rem 1rem; border-radius: 0.7rem; font-weight: 700; font-size: 1rem; margin-left: 1rem; }
    .status-badge.pending { background: #f8961e; color: #09121b; }
    .status-badge.approved { background: #27ae60; color: #fff; }
    .status-badge.rejected { background: #e74c3c; color: #fff; }
    .msg { padding: 1rem; border-radius: 0.7rem; margin-bottom: 1.5rem; text-align: center; font-weight: 600; }
    .msg.success { background: #233524; color: #27ae60; }
    .msg.error { background: #3a2323; color: #e74c3c; }
    .note { background: #09121b; color: #9f865f; border-left: 4px solid #9f865f; padding: 1rem 1.2rem; border-radius: 0.7rem; margin-bottom: 2rem; font-size: 1rem; }
    .pitch-grid { display: flex; flex-direction: column; gap: 2rem; margin-bottom: 2.5rem; }
    @media (max-width: 900px) { .container { padding: 1.2rem 0.5rem; } .pitch-grid { grid-template-columns: 1fr; gap: 1.2rem; } }
    .pitch-card { background: #09121b; border: 2px solid #9f865f; border-radius: 1rem; box-shadow: 0 4px 16px rgba(159,134,95,0.07); padding: 1.5rem 1.2rem; position: relative; width: 100%; box-sizing: border-box; }
    .pitch-card h2 { color: #9f865f; font-size: 1.2rem; margin-bottom: 0.7rem; }
    .pitch-card p { margin: 0.2rem 0 0.7rem 0; color: #fff; }
    .pitch-card .file-link { color: #9f865f; text-decoration: underline; }
    .pitch-card .status-badge { margin-left: 0; margin-bottom: 0.7rem; }
    .pitch-card .edit-btn { background: #f8961e; color: #fff; border: none; border-radius: 0.5rem; padding: 0.5rem 1.2rem; font-weight: 700; cursor: pointer; margin-top: 0.7rem; transition: background 0.2s; }
    .pitch-card .edit-btn:hover { background: #b19a7a; color: #09121b; }
    /* FAB */
    .fab { position: fixed; bottom: 2.5rem; right: 2.5rem; background: #9f865f; color: #09121b; border: none; border-radius: 50%; width: 60px; height: 60px; font-size: 2.5rem; box-shadow: 0 4px 16px rgba(159,134,95,0.15); display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 1000; transition: background 0.2s; }
    .fab:hover { background: #b19a7a; }
    /* Modal */
    .modal-bg { display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center; }
    .modal-bg.active { display: flex; }
    .modal { background: #09121b; border-radius: 1.2rem; padding: 2rem 1.5rem; max-width: 500px; width: 95vw; box-shadow: 0 8px 32px rgba(159,134,95,0.10); position: relative; 
      max-height: 90vh; overflow-y: auto; /* Make modal scrollable if content overflows */
    }
    .modal-close { position: absolute; top: 1rem; right: 1rem; background: none; border: none; color: #9f865f; font-size: 1.5rem; cursor: pointer; }
    .pitch-form label { color: #9f865f; font-weight: 600; margin-bottom: 0.3rem; display: block; }
    .pitch-form input, .pitch-form textarea { width: 100%; padding: 0.5rem 0.2rem; border-radius: 0.5rem; border: 1.5px solid #9f865f; margin-bottom: 1.2rem; font-size: 1rem; background: #09121b; color: #fff; transition: border 0.2s; }
    .pitch-form input:focus, .pitch-form textarea:focus { border: 2px solid #b19a7a; outline: none; }
    .pitch-form button { width: 100%; background: #9f865f; color: #09121b; border: none; border-radius: 0.5rem; padding: 0.9rem 0; font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; cursor: pointer; transition: background 0.2s, color 0.2s; box-shadow: 0 4px 10px rgba(159,134,95,0.15); }
    .pitch-form button:hover { background: #b19a7a; color: #09121b; }
  </style>
  <style>
    .btn-primary.arrow-btn { color: #9f865f !important; }
    .btn-primary.arrow-btn i { color: #9f865f !important; }
    @media (max-width: 600px) {
      .modal {
        max-width: 98vw;
        padding: 1rem 0.5rem;
        border-radius: 0.7rem;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <a href="Er_home.php" class="btn-primary arrow-btn" style="margin-bottom:2rem;display:inline-block;width:48px;height:48px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;"><i class="fas fa-arrow-left"></i></a>
    <h1>My Pitches</h1>
    <div class="note">Your pitch must be approved by an admin before it is visible to investors.</div>
    <?php if ($success): ?><div class="msg success"> <?= $success ?> </div><?php endif; ?>
    <?php if ($error): ?><div class="msg error"> <?= $error ?> </div><?php endif; ?>
    <div class="pitch-grid">
      <!-- Pitch creation card -->
      <div class="pitch-card" id="createPitchCard" style="border: 2px solid #9f865f; border-radius: 1rem; box-shadow: 0 4px 16px rgba(159,134,95,0.07);">
        <div style="display:flex;align-items:center;justify-content:space-between;width:100%;">
          <h2 style="margin-bottom:0;">Create New Pitch</h2>
          <button type="button" id="toggleCreateForm" style="background:none;border:none;color:#9f865f;font-size:1.5rem;cursor:pointer;">&#9660;</button>
        </div>
        <form class="pitch-form" method="POST" enctype="multipart/form-data" id="createPitchForm" style="display:none;margin-top:1rem;width:100%;">
          <label for="business_name_new">Business Name</label>
          <input type="text" id="business_name_new" name="business_name" required>
          <label for="description_new">Description</label>
          <textarea id="description_new" name="description" rows="5" required></textarea>
          <label for="industry_new">Industry</label>
          <input type="text" id="industry_new" name="industry" required>
          <label for="website_new">Website</label>
          <input type="text" id="website_new" name="website">
          <label for="reason_investment_new">Reason for Investment</label>
          <textarea id="reason_investment_new" name="reason_investment" rows="3" required></textarea>
          <label for="pitch_deck_new">Pitch Deck (PDF, optional)</label>
          <input type="file" id="pitch_deck_new" name="pitch_deck" accept="application/pdf">
          <label for="powerpoint_new">PowerPoint (PPT, optional)</label>
          <input type="file" id="powerpoint_new" name="powerpoint" accept="application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation">
          <label for="income_proof_new">Proof of Earnings (PDF, JPG, PNG)</label>
          <input type="file" id="income_proof_new" name="income_proof" accept="application/pdf,image/jpeg,image/png">
          <button type="submit">Save Pitch</button>
        </form>
      </div>
      <!-- Existing pitches -->
      <?php foreach ($pitches as $pitch): ?>
        <div class="pitch-card" style="border: 2px solid #9f865f; border-radius: 1rem; box-shadow: 0 4px 16px rgba(159,134,95,0.07); margin-bottom:1rem;">
          <div style="display:flex;align-items:center;justify-content:space-between;width:100%;">
            <span class="status-badge <?= htmlspecialchars($pitch['status']) ?>"> <?= ucfirst($pitch['status']) ?> </span>
            <h2 style="margin-bottom:0;flex:1;text-align:center;"><?= htmlspecialchars($pitch['business_name']) ?></h2>
            <button type="button" class="togglePitchDetails" data-pitch-id="<?= (int)$pitch['id'] ?>" style="background:none;border:none;color:#9f865f;font-size:1.5rem;cursor:pointer;">&#9660;</button>
          </div>
          <div class="pitch-details" id="pitchDetails<?= (int)$pitch['id'] ?>" style="display:none;margin-top:1rem;width:100%;">
            <p><b>Description:</b> <?= nl2br(htmlspecialchars($pitch['description'])) ?></p>
            <p><b>Industry:</b> <?= htmlspecialchars($pitch['industry']) ?></p>
            <p><b>Website:</b> <?= htmlspecialchars($pitch['website']) ?></p>
            <p><b>Reason for Investment:</b> <?= htmlspecialchars($pitch['reason_investment']) ?></p>
            <p><b>Pitch Deck:</b> <?php if (!empty($pitch['pitch_deck_file'])): ?><a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['pitch_deck_file']) ?>" target="_blank">View</a><?php else: ?><span style="color:#aaa;">No file</span><?php endif; ?></p>
            <p><b>PowerPoint:</b> <?php if (!empty($pitch['powerpoint_file'])): ?><a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['powerpoint_file']) ?>" target="_blank">Download</a><?php else: ?><span style="color:#aaa;">No file</span><?php endif; ?></p>
            <p><b>Proof of Income:</b> <?php if (!empty($pitch['income_proof_file'])): ?>
              <?php $ext = strtolower(pathinfo($pitch['income_proof_file'], PATHINFO_EXTENSION)); ?>
              <?php if (in_array($ext, ['jpg','jpeg','png'])): ?>
                <a href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['income_proof_file']) ?>" target="_blank"><img src="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['income_proof_file']) ?>" alt="Proof" style="max-width:60px;max-height:60px;border-radius:6px;vertical-align:middle;"></a>
              <?php else: ?>
                <a class="file-link" href="https://foundershub.us/founders-hub-club/uploads/entrepreneurs/<?= urlencode($pitch['income_proof_file']) ?>" target="_blank">View</a>
              <?php endif; ?>
            <?php else: ?><span style="color:#aaa;">No file</span><?php endif; ?></p>
            <button class="edit-btn" onclick="openEditModal(<?= (int)$pitch['id'] ?>)">Edit</button>
            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this pitch?');">
              <input type="hidden" name="pitch_id" value="<?= (int)$pitch['id'] ?>">
              <button type="submit" name="delete_pitch" class="edit-btn" style="background:#e74c3c;margin-left:0.7rem;">Delete</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <!-- Remove FAB and modal -->
  </div>
  <script>
    // Modal logic removed
    // Dropdown for create pitch card
    const toggleBtn = document.getElementById('toggleCreateForm');
    const createForm = document.getElementById('createPitchForm');
    toggleBtn.addEventListener('click', function() {
      if (createForm.style.display === 'none' || createForm.style.display === '') {
        createForm.style.display = 'block';
        toggleBtn.innerHTML = '&#9650;';
      } else {
        createForm.style.display = 'none';
        toggleBtn.innerHTML = '&#9660;';
      }
    });
    // Collapse the form after successful submission
    createForm.addEventListener('submit', function() {
      setTimeout(function() {
        createForm.style.display = 'none';
        toggleBtn.innerHTML = '&#9660;';
      }, 100); // Short delay to allow form to submit
    });
    // Dropdown for each pitch card
    document.querySelectorAll('.togglePitchDetails').forEach(function(btn) {
      btn.addEventListener('click', function() {
        const pitchId = btn.getAttribute('data-pitch-id');
        const details = document.getElementById('pitchDetails' + pitchId);
        if (details.style.display === 'none' || details.style.display === '') {
          details.style.display = 'block';
          btn.innerHTML = '&#9650;';
        } else {
          details.style.display = 'none';
          btn.innerHTML = '&#9660;';
        }
      });
    });
  </script>
</body>
</html> 