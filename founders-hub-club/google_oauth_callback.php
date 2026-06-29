<?php
session_start();
$config = require __DIR__ . '/includes/config.php';
$client_id = $config['google_client_id'];
$client_secret = $config['google_client_secret'];
$redirect_uri = $config['google_redirect_uri'];

// Step 1: Validate state
if (!isset($_GET['state']) || $_GET['state'] !== ($_SESSION['google_oauth_state'] ?? '')) {
    die('Invalid state.');
}
// Step 2: Exchange code for tokens
if (!isset($_GET['code'])) {
    die('No code provided.');
}
$code = $_GET['code'];
$token_url = 'https://oauth2.googleapis.com/token';
$params = [
    'code' => $code,
    'client_id' => $client_id,
    'client_secret' => $client_secret,
    'redirect_uri' => $redirect_uri,
    'grant_type' => 'authorization_code',
];
$options = [
    'http' => [
        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
        'method'  => 'POST',
        'content' => http_build_query($params),
    ],
];
$context  = stream_context_create($options);
$response = @file_get_contents($token_url, false, $context);

if ($response === FALSE) {
    echo '<h2>Token request failed.</h2>';
    if (isset($http_response_header)) {
        echo '<pre>Headers:\n' . htmlspecialchars(print_r($http_response_header, true)) . '</pre>';
    }
    // Try cURL for better error output
    $ch = curl_init($token_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/x-www-form-urlencoded"]);
    $curlResp = curl_exec($ch);
    $curlErr = curl_error($ch);
    $curlInfo = curl_getinfo($ch);
    curl_close($ch);
    echo '<pre>cURL response: ' . htmlspecialchars($curlResp) . '</pre>';
    echo '<pre>cURL error: ' . htmlspecialchars($curlErr) . '</pre>';
    echo '<pre>cURL info: ' . htmlspecialchars(print_r($curlInfo, true)) . '</pre>';
    $error = error_get_last();
    if ($error) {
        echo '<pre>Error: ' . htmlspecialchars(print_r($error, true)) . '</pre>';
    }
    exit();
}
$token_data = json_decode($response, true);
if (!$token_data || isset($token_data['error'])) {
    echo '<h2>Token error:</h2>';
    echo '<pre>' . htmlspecialchars(print_r($token_data, true)) . '</pre>';
    exit();
}
$access_token = $token_data['access_token'] ?? null;
if (!$access_token) { die('No access token.'); }
// Step 3: Fetch user info
$userinfo_url = 'https://www.googleapis.com/oauth2/v2/userinfo';
$opts = [
    'http' => [
        'header' => "Authorization: Bearer $access_token\r\n"
    ]
];
$userinfo = file_get_contents($userinfo_url, false, stream_context_create($opts));
if ($userinfo === FALSE) { die('Failed to fetch user info.'); }
$userinfo = json_decode($userinfo, true);
$first_name = $userinfo['given_name'] ?? '';
$last_name = $userinfo['family_name'] ?? '';
$email = $userinfo['email'] ?? '';
$full_name = trim($first_name . ' ' . $last_name);

require_once 'includes/db.php';
// Check if user already exists
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();
if (!$user) {
    // Create new user with Google info, no password
    $stmt = $pdo->prepare('INSERT INTO users (name, email, role, status) VALUES (?, ?, ?, ?)');
    $stmt->execute([$full_name, $email, 'entrepreneur', 'pending']);
    $user_id = $pdo->lastInsertId();
} else {
    $user_id = $user['id'];
}
// Log the user in
session_regenerate_id(true);
$_SESSION['user_id'] = $user_id;
$_SESSION['role'] = $user['role'] ?? 'entrepreneur';
$_SESSION['admin_id'] = null;
$_SESSION['admin_role'] = null;
// Redirect to dashboard based on role
if (($user['role'] ?? null) === 'investor') {
    header('Location: dashboard/investor.php');
    exit();
} elseif (($user['role'] ?? null) === 'entrepreneur') {
    header('Location: dashboard/entrepreneur.php');
    exit();
} else {
    header('Location: thank-you.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Signup | Founders Hub</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
    <style>
        /* General Styles */
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: #232324;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .form-container {
            background: #232324;
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px rgba(191,164,111,0.10);
            max-width: 400px;
            width: 100%;
            padding: 3.5rem;
            border: 2px solid #BFA46F;
        }
        label {
            color: #BFA46F;
            font-weight: 600;
            display: block;
            margin-bottom: 0.3rem;
        }
        input {
            width: 100%;
            padding: 0.8rem 1rem;
            border-radius: 0.5rem;
            border: 1.5px solid #BFA46F;
            margin-bottom: 1.2rem;
            font-size: 1rem;
            background: #232324;
            color: #fff;
        }
        .btn {
            width: 100%;
            background: #BFA46F;
            color: #232324;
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
            background: #D6BC7A;
            color: #232324;
        }

        /* Responsive Styles */
        @media (max-width: 600px) {
            .form-container {
                padding: 1.5rem;
            }
            label {
                font-size: 0.9rem;
            }
            input {
                font-size: 0.9rem;
                padding: 0.7rem 0.8rem;
            }
            .btn {
                font-size: 1rem;
                padding: 0.8rem 0;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Complete Your Signup</h2>
        <form method="post">
            <label>First Name</label>
            <input type="text" name="first_name" value="Masoom" readonly>

            <label>Last Name</label>
            <input type="text" name="last_name" value="Mohmmed" readonly>

            <label>Email</label>
            <input type="email" name="email" value="masoommoh2004@gmail.com" readonly>

            <label for="date_of_birth">Date of Birth</label>
            <input type="date" name="date_of_birth" id="date_of_birth" required>

            <label for="country">Country</label>
            <input type="text" name="country" id="country" required>

            <label for="phone">Phone (optional)</label>
            <input type="text" name="phone" id="phone">

            <label for="password">Set a Password</label>
            <input type="password" name="password" id="password" required>

            <button type="submit" class="btn">Complete Signup</button>
        </form>
    </div>
</body>
</html>