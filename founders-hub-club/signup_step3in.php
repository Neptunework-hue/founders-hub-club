<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Investor Signup | Founders Hub</title>
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-color: #09121b;
      --accent-gold: #9f865f;
      --accent-hover: #b19a7a;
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
      <div class="signup-title">Investor Signup</div>
      <div class="signup-desc">Upload your proof of funds and signed declaration to complete your application.</div>
      <?php if (!empty($errors)): ?>
        <div class="error-list">
          <ul>
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <form class="signup-form" method="post" enctype="multipart/form-data" autocomplete="off" action="includes/signup-handler.php">
        <label for="proof_funds">Upload Proof of Funds</label>
        <div class="drop-area" id="drop-proof_funds">
          <span id="proof_funds-label">Drag & drop or click to select file</span>
          <input type="file" id="proof_funds" name="proof_funds" accept=".pdf,.jpg,.jpeg,.png" required />
        </div>
        <div class="file-tip">PDF, JPG, or PNG. Max 5MB.</div>
        <label for="declaration">Upload Signed Investor Declaration</label>
        <div class="drop-area" id="drop-declaration">
          <span id="declaration-label">Drag & drop or click to select file</span>
          <input type="file" id="declaration" name="declaration" accept=".pdf,.jpg,.jpeg,.png" required />
        </div>
        <div class="file-tip">PDF, JPG, or PNG. Max 5MB.</div>
        <button type="submit" class="btn" href="thank-you-in.php">Submit & Await Approval</button>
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
    setupDropArea('drop-proof_funds', 'proof_funds', 'proof_funds-label');
    setupDropArea('drop-declaration', 'declaration', 'declaration-label');
  </script>
</body>
</html> 