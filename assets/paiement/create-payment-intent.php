<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

require 'vendor/autoload.php';
require_once '../../config.php';

\Stripe\Stripe::setApiKey($db_private_key);

// Lecture de l'entrée JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['amount']) || !is_numeric($input['amount']) || $input['amount'] < 100) {
    http_response_code(400);
    echo json_encode(['error' => 'Montant invalide ou manquant']);
    exit;
}

try {
    $intent = \Stripe\PaymentIntent::create([
        'amount' => intval($input['amount']),
        'currency' => 'eur',
        'description' => 'Don Start & Scale'
    ]);

    echo json_encode(['clientSecret' => $intent->client_secret]);
} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
