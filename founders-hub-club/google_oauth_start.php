<?php
$config = require __DIR__ . '/includes/config.php';
$client_id = $config['google_client_id'];
$redirect_uri = $config['google_redirect_uri'];
$scope = 'openid email profile';
$state = bin2hex(random_bytes(16));

session_start();
$_SESSION['google_oauth_state'] = $state;

$auth_url = 'https://accounts.google.com/o/oauth2/v2/auth?'
    . http_build_query([
        'client_id' => $client_id,
        'redirect_uri' => $redirect_uri,
        'response_type' => 'code',
        'scope' => $scope,
        'state' => $state,
        'access_type' => 'online',
        'prompt' => 'select_account',
    ]);
header('Location: ' . $auth_url);
exit();
