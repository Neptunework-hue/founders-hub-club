<?php
session_start();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate files
    foreach (['pitch_deck', 'income_proof', 'marketing_budget'] as $file) {
        if (!isset($_FILES[$file]) || $_FILES[$file]['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Please upload all required files.';
            break;
        }
        if ($_FILES[$file]['size'] > 5*1024*1024) {
            $errors[] = 'Each file must be less than 5MB.';
            break;
        }
    }
    if (empty($errors)) {
        // Directly POST to handler
        // (No need to store files in session)
        // The form will handle this
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Entrepreneur Signup | Founders Hub</title>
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
    .signup-form input[type="file"] {
      display: none;
    }
    .drop-area {
      border: 2px dashed var(--accent-gold);
      border-radius: 0.7rem;
      padding: 1.2rem 1rem;
      text-align: center;
      color: var(--accent-gold);
      background: #232324;
      margin-bottom: 1.2rem;
      cursor: pointer;
      transition: border-color 0.2s, background 0.2s;
      position: relative;
      font-size: 1rem;
    }
    .drop-area.dragover {
      border-color: var(--accent-hover);
      background: #282828;
    }
    .drop-area span {
      pointer-events: none;
    }
    .file-tip {
      font-size: 0.93rem;
      color: var(--accent-gold);
      margin-top: -1rem;
      margin-bottom: 1rem;
      opacity: 0.8;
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
      <div class="signup-title">Entrepreneur Signup</div>
      <div class="signup-desc">Submit your business for review and join our network of founders and investors.</div>
    <?php if (!empty($errors)): ?>
      <div class="error-list">
        <ul>
          <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
      <form class="signup-form" method="post" enctype="multipart/form-data" autocomplete="off" action="includes/signup-handler.php">
      <label for="pitch_deck">Upload Pitch Deck</label>
      <div class="drop-area" id="drop-pitch_deck">
        <span id="pitch_deck-label">Drag & drop or click to select file</span>
        <input type="file" id="pitch_deck" name="pitch_deck" accept=".pdf,.ppt,.pptx" required />
      </div>
      <div class="file-tip">PDF, PPT, or PPTX. Max 5MB.</div>
      <label for="income_proof">Upload Proof of Income</label>
      <div class="drop-area" id="drop-income_proof">
        <span id="income_proof-label">Drag & drop or click to select file</span>
        <input type="file" id="income_proof" name="income_proof" accept=".pdf,.jpg,.jpeg,.png" required />
      </div>
      <div class="file-tip">PDF, JPG, or PNG. Max 5MB.</div>
      <label for="marketing_budget">Upload Marketing Budget</label>
      <div class="drop-area" id="drop-marketing_budget">
        <span id="marketing_budget-label">Drag & drop or click to select file</span>
        <input type="file" id="marketing_budget" name="marketing_budget" accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx" required />
      </div>
      <div class="file-tip">PDF, JPG, PNG, XLS, or XLSX. Max 5MB.</div>
      <button type="submit" class="btn">Submit & Await Approval</button>
    </form>
    </div>

  </div>
  <script>
    function setupDropArea(dropId, inputId, labelId) {
      const dropArea = document.getElementById(dropId);
      const fileInput = document.getElementById(inputId);
      const label = document.getElementById(labelId);
      dropArea.addEventListener('click', () => fileInput.click());
      dropArea.addEventListener('dragover', e => {
        e.preventDefault();
        dropArea.classList.add('dragover');
      });
      dropArea.addEventListener('dragleave', e => {
        e.preventDefault();
        dropArea.classList.remove('dragover');
      });
      dropArea.addEventListener('drop', e => {
        e.preventDefault();
        dropArea.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
          fileInput.files = e.dataTransfer.files;
          label.textContent = e.dataTransfer.files[0].name;
        }
      });
      fileInput.addEventListener('change', () => {
        if (fileInput.files.length) {
          label.textContent = fileInput.files[0].name;
        } else {
          label.textContent = 'Drag & drop or click to select file';
        }
      });
    }
    setupDropArea('drop-pitch_deck', 'pitch_deck', 'pitch_deck-label');
    setupDropArea('drop-income_proof', 'income_proof', 'income_proof-label');
    setupDropArea('drop-marketing_budget', 'marketing_budget', 'marketing_budget-label');
  </script>
</body>
</html> 