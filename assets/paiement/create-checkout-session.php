<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
require 'vendor/autoload.php';
require_once "../../config.php";

\Stripe\Stripe::setApiKey($db_secret_key);

// Crée la session de paiement
$session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => [[
        'price_data' => [
            'currency' => 'eur',
            'product_data' => [
                'name' => 'Don',
            ],
            'unit_amount' => 2000, // 20.00€
        ],
        'quantity' => 1,
    ]],
    'mode' => 'payment',
    'success_url' => 'https://start-scale.fr/assets/paiement/success.php', // Modifie avec l'URL de succès
    'cancel_url' => 'https://start-scale.fr/assets/paiement/cancel.php', // Modifie avec l'URL d'annulation
]);

// Redirige immédiatement l'utilisateur vers l'URL Stripe Checkout
header("Location: " . $session->url);
exit;
?>
