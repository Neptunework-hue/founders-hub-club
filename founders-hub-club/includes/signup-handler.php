<?php
session_start();
require_once 'db.php';

function redirectWithError($msg, $type = 'entrepreneur') {
    if ($type === 'investor') {
        header('Location: ../signup_step3in.php?error=' . urlencode($msg));
    } else {
        header('Location: ../signup_step3er.php?error=' . urlencode($msg));
    }
    exit();
}

// Determine signup type
$signupType = isset($_SESSION['investor_signup_data']) ? 'investor' : 'entrepreneur';

// Ensure session data exists
if ($signupType === 'investor') {
    if (!isset($_SESSION['investor_signup_data'])) {
        redirectWithError('Session expired. Please start signup again.', 'investor');
    }
    // Validate files
    foreach (['proof_funds', 'declaration'] as $file) {
        if (!isset($_FILES[$file]) || $_FILES[$file]['error'] !== UPLOAD_ERR_OK) {
            redirectWithError('Please upload all required files.', 'investor');
        }
        if ($_FILES[$file]['size'] > 5*1024*1024) {
            redirectWithError('Each file must be less than 5MB.', 'investor');
        }
    }
    // Prepare data
    $data = $_SESSION['investor_signup_data'];
    $first_name = $data['first_name'] ?? '';
    $last_name = $data['last_name'] ?? '';
    $full_name = trim($first_name . ' ' . $last_name);
    $email = $data['email'] ?? '';
    $passwordHash = $data['password'] ?? '';
    $industry = $data['industry'] ?? '';
    $investment_range = $data['investment_range'] ?? '';
    $bio = $data['bio'] ?? '';
    $date_of_birth = $data['date_of_birth'] ?? null;
    $country = $data['country'] ?? null;
    $city = $data['city'] ?? null;
    $phone = $data['phone'] ?? null;
    // Email checker: prevent duplicate accounts
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        redirectWithError('An account with this email already exists. Please use a different email or log in.', 'investor');
    }
    // Save files
    $uploadDir = '../uploads/investors/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    function saveFileInvestor($file, $dir) {
        $ext = pathinfo($_FILES[$file]['name'], PATHINFO_EXTENSION);
        $filename = uniqid($file . '_') . '.' . $ext;
        $dest = $dir . $filename;
        move_uploaded_file($_FILES[$file]['tmp_name'], $dest);
        return $filename;
    }
    $proofFunds = saveFileInvestor('proof_funds', $uploadDir);
    $declaration = saveFileInvestor('declaration', $uploadDir);
    try {
        // Insert user
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, status, date_of_birth, country, city, phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $full_name,
            $email,
            $passwordHash,
            'investor',
            'pending',
            $date_of_birth,
            $country,
            $city,
            $phone
        ]);
        $userId = $pdo->lastInsertId();
        // Insert investor profile
        $stmt = $pdo->prepare('INSERT INTO investors (user_id, industry, investment_range, bio, proof_funds_file, declaration_file, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $userId,
            $industry,
            $investment_range,
            $bio,
            $proofFunds,
            $declaration,
            'pending'
        ]);
        unset($_SESSION['investor_signup_data']);
        header('Location: ../thank-you-in.php');
        exit();
    } catch (Exception $e) {
        redirectWithError('Signup failed: ' . $e->getMessage(), 'investor');
    }
} else {
if (!isset($_SESSION['signup_data'])) {
        redirectWithError('Session expired. Please start signup again.', 'entrepreneur');
}
// Validate files
foreach (['pitch_deck', 'income_proof', 'marketing_budget'] as $file) {
    if (!isset($_FILES[$file]) || $_FILES[$file]['error'] !== UPLOAD_ERR_OK) {
            redirectWithError('Please upload all required files.', 'entrepreneur');
    }
    if ($_FILES[$file]['size'] > 5*1024*1024) {
            redirectWithError('Each file must be less than 5MB.', 'entrepreneur');
    }
}
// Prepare data
$data = $_SESSION['signup_data'];
$first_name = $data['first_name'] ?? '';
$last_name = $data['last_name'] ?? '';
$full_name = trim($first_name . ' ' . $last_name);
$email = $data['email'] ?? '';
$passwordHash = $data['password'] ?? '';
$business_name = $data['business_name'] ?? '';
$business_desc = $data['business_desc'] ?? '';
$website = $data['website'] ?? '';
$industry = $data['industry'] ?? '';
    // Email checker: prevent duplicate accounts
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        redirectWithError('An account with this email already exists. Please use a different email or log in.', 'entrepreneur');
    }
// Save files
$uploadDir = '../uploads/entrepreneurs/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
function saveFile($file, $dir) {
    $ext = pathinfo($_FILES[$file]['name'], PATHINFO_EXTENSION);
    $filename = uniqid($file . '_') . '.' . $ext;
    $dest = $dir . $filename;
    move_uploaded_file($_FILES[$file]['tmp_name'], $dest);
    return $filename;
}
$pitchDeck = saveFile('pitch_deck', $uploadDir);
$incomeProof = saveFile('income_proof', $uploadDir);
$marketingBudget = saveFile('marketing_budget', $uploadDir);
try {
    if (!empty($_SESSION['user_id']) && !empty($_SESSION['startup_id'])) {
        // Update existing startup with files
        $startupId = $_SESSION['startup_id'];
        $stmt = $pdo->prepare('UPDATE startups SET pitch_deck_file=?, income_proof_file=?, marketing_budget_file=?, status=? WHERE id=?');
        $stmt->execute([
            $pitchDeck,
            $incomeProof,
            $marketingBudget,
            'approved',
            $startupId
        ]);
        // Optionally update user status to pending (if needed)
        $userId = $_SESSION['user_id'];
        $stmt = $pdo->prepare('UPDATE users SET status=? WHERE id=?');
        $stmt->execute(['approved', $userId]);
        // Clear session data for signup
        unset($_SESSION['signup_data']);
        unset($_SESSION['user_id']);
        unset($_SESSION['startup_id']);
        header('Location: ../thank-you.php');
        exit();
    } else {
        // Fallback: legacy flow, insert user/startup as before
        // Insert user
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            $full_name,
            $email,
            $passwordHash,
            'entrepreneur',
            'pending'
        ]);
        $userId = $pdo->lastInsertId();
        // Insert startup
        $stmt = $pdo->prepare('INSERT INTO startups (user_id, business_name, description, industry, website, pitch_deck_file, income_proof_file, marketing_budget_file, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $userId,
            $business_name,
            $business_desc,
            $industry,
            $website,
            $pitchDeck,
            $incomeProof,
            $marketingBudget,
            'pending'
        ]);
        // Clear session data for signup
        unset($_SESSION['signup_data']);
        // Redirect to thank you
        header('Location: ../thank-you.php');
        exit();
    }
} catch (Exception $e) {
        redirectWithError('Signup failed: ' . $e->getMessage(), 'entrepreneur');
    }
} 