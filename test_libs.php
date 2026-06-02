<?php
require __DIR__ . '/vendor/autoload.php';

echo "✅ Composer autoload working\n";

// Check PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
$mail = new PHPMailer();
echo "✅ PHPMailer loaded\n";

// Check Twilio
use Twilio\Rest\Client;
$twilio = new Client("ACxxxx", "auth_token"); // dummy creds
echo "✅ Twilio SDK loaded\n";
?>