<?php

require 'vendor/autoload.php';

use App\Service\NotificationService;

// Simulate a legacy controller action
echo "--------------------------------------------------\n";
echo "🏛️  Legacy App: Starting Process...\n";
echo "--------------------------------------------------\n";

try {
    // In a real CakePHP app, this might be injected or instantiated in a Controller
    $notificationService = new NotificationService('http://localhost:4000/api/');

    $recipient = 'user@example.com';
    $message = 'Hello! This is a notification triggered by the legacy NotificationSystem.';

    echo "[Legacy] Delegating notification sending to Modern Service...\n";

    $result = $notificationService->sendNotification($recipient, $message, 'email');

    echo "[Legacy] Success! Response from Modern Service:\n";
    print_r($result);

} catch (Exception $e) {
    echo "[Legacy] Error: " . $e->getMessage() . "\n";
}

echo "--------------------------------------------------\n";
echo "🏁 Legacy App: Process Finished.\n";
