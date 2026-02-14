<?php
require_once '../config.php';
header("Content-Type: application/javascript");
?>
// Clé publique injectée depuis PHP
const STRIPE_PUBLIC_KEY = "<?= $db_public_key ?>";
