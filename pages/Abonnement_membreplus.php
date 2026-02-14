<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>S&S</title>
		<link rel="icon" href="../assets/images/logo-icon.png" type="image/png">
		<link rel="stylesheet" href="../../css/Abonnement.css" />
	</head>
	
	<body>
		<?php include("../config.php"); ?>
		<?php include('../includes/header.php'); ?>

		<h1>Merci pour votre abonnement</h1>
		<!-- scale club -->
		
		<div class="whatsapp-link">
			<h2>Voici votre accès au canal 🎉</h2>
			<img src="../assets/images/ScaleClub.jpeg" alt="">
			<a href="<?= $db_plus ?>">Rejoignez Scale club</a>
		</div>
		
		<?php include('../includes/footer.php'); ?>
		
	</body>
	
</html>
