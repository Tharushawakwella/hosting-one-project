<?php
// API: Send WhatsApp notification (placeholder)
header('Content-Type: application/json');

/**
 * In production, integrate with a real WhatsApp API such as:
 *  - WhatsApp Cloud API (Meta)
 *  - Twilio WhatsApp
 *
 * This endpoint is a stub to show where that logic would live.
 */

$to = isset($_POST['to']) ? $_POST['to'] : '';
$message = isset($_POST['message']) ? $_POST['message'] : '';

if ($to === '' || $message === '') {
    http_response_code(422);
    echo json_encode(['error' => 'Recipient and message are required']);
    exit;
}

// TODO: replace with real WhatsApp sending logic.
// For now we just return a fake success.

echo json_encode([
    'success' => true,
    'note' => 'This is a stub. Connect to a real WhatsApp API here.',
]);

