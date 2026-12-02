
<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';

$client = new Google_Client();

$client->setClientId(GOOGLE_CLIENT_ID);
$client->setClientSecret(GOOGLE_CLIENT_SECRET);
$client->setRedirectUri(GOOGLE_REDIRECT_URI);

$client->addScope('email');
$client->addScope('profile');

// Generate OAuth state
$_SESSION['oauth_state'] = bin2hex(random_bytes(16));

$client->setState($_SESSION['oauth_state']);

// Redirect to Google
header('Location: ' . $client->createAuthUrl());
exit;
