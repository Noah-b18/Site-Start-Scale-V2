<!DOCTYPE html>
<html>
	<head>
		<script>
			(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
			new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
			j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
			'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
			})(window,document,'script','dataLayer','GTM-TQPQJC43');
		</script>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta property="og:title" content="Devenir membre – Start & Scale" />
		<meta property="og:description" content="Rejoins notre incubateur et donne vie à tes idées. Deviens membre de Start & Scale." />
		<meta property="og:image" content="https://start-scale.fr/assets/images/openGraph.jpg" />
		<meta property="og:url" content="https://start-scale.fr/pages/devenir_membre.php" />
		<meta property="og:type" content="website" />
		<title>Nos membres – Start & Scale</title>
		<meta name="description" content="Nos membres bénéficient d'un accompagnement personnalisé pour développer leurs projets. Rejoignez notre communauté d'entrepreneurs engagés.">
		<link rel="icon" href="../assets/images/logo-icon.png" type="image/png">
		<link rel="stylesheet" href="../css/global.css" />
	</head>
	
	<body class="membre">
		<noscript>
			<iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TQPQJC43" height="0" width="0" style="display:none;visibility:hidden"></iframe>
		</noscript>
		<?php include('../includes/header.php'); ?>

		<div class="n1-container limit spacing">
			<h1 data-aos="fade-up" class="title">Devenir membre chez Start & Scale</h1>
		    
			<div data-aos="fade-down">
		        <p class="s-subtitle">Rejoignez notre incubateur et donnez vie à vos idées.</p>
		        <p class="l-subtitle">Entrepreneuriat</p>
		        <p class="l-text">
		            Notre programme d’accompagnement est conçu pour aider les porteurs de projet à lancer et structurer leur start-up. 
		            En devenant membre, vous bénéficiez d’un cadre, de ressources et d’un réseau pour avancer concrètement.
		        </p>
		        <div class="btn-box">
		            <a class="btn" href="programme.php">Découvrir le programme</a>
		        </div>
		    </div>
		</div>

		<div class="arc-wrapper">
  			<svg viewBox="0 0 1440 100" preserveAspectRatio="none">
    			<path d="M0,0 C480,100 960,100 1440,0 L1440,100 L0,100 Z" fill="#004188" />
  			</svg>
		</div>

		<div class="n2-membre-container" id="formules membre">
			<div class="n2-membre limit spacing">
				<!-- <div data-aos="fade-right">
					<a class="circle" href="#formulaire adhésion"><img src="../assets/images/room.png" alt="logo Scale Room"></a>
					<h3>Accès libre</h3>
					<p class="membre-prix">Gratuit</p>
					<p>Accès canal de diffusion public <br> Modules de formations</p>
					<a class="btn" href="#formulaire adhésion">Formulaire d'adhésion</a>
				</div> -->
				<div data-aos="fade-up">
					<a class="circle" href="https://buy.stripe.com/bJeaEX83ucFf9um13E7ok02"><img src="../assets/images/hub.png" alt="logo Scale Hub"></a>
					<h3>Membre Premium</h3>
					<p class="membre-prix">50€/mois</p>
					<p>Accès au canal de discution privé <br> Accès aux événements (gratuitement) <br> Accès à une parie de notre réseau</p>
					<a class="btn" href="https://buy.stripe.com/bJeaEX83ucFf9um13E7ok02">Souscrire</a>
				</div>
				<div data-aos="fade-left">
					<a class="circle" href="https://buy.stripe.com/aFa28rcjKgVveOG4fQ7ok01"><img src="../assets/images/club.png" alt="logo Scale Club"></a>
					<h3>Membre V.I.P</h3>
					<p class="membre-prix">100€/mois</p>
					<p>Accès à un groupe de discution privé<br>Discuter avec d'autres membres et mentors<br>Accès aux événements (gratuitement)</p>
					<a class="btn" href="https://buy.stripe.com/aFa28rcjKgVveOG4fQ7ok01">Souscrire</a>
				</div>
			</div>
		</div>
		
		<div class="form-container limit spacing" id="formulaire adhésion">
			<h2 class="s-subtitle">Nous envoyer un e-mail d'adhésion</h2>
			<p class="l-subtitle">Adhésion Gratuite</p>

			<form action="../assets/send_mail/send_mail.php" method="POST" enctype="multipart/form-data">
				<input type="hidden" name="form_type" value="membre">

				<div class="form-flex">
					<div class="form-left" data-aos="fade-right">
						<div class="form-group">
							<input type="text" id="nom" name="nom" placeholder="Votre nom" required autocomplete="family-name">
						</div>
						<div class="form-group">
							<input type="text" id="prenom" name="prenom" placeholder="Votre prénom" required autocomplete="given-name">
						</div>
						<div class="form-group">
							<input type="number" id="age" name="age" placeholder="Votre âge" required min="17" max="25">
						</div>
					</div>
					<div class="form-right" data-aos="fade-left">
						<div class="form-group">
							<input type="tel" id="telephone" name="telephone" placeholder="Votre numéro de téléphone" required autocomplete="tel">
						</div>
						<div class="form-group">
							<input type="email" id="email" name="email" placeholder="Votre Email" required autocomplete="email">
						</div>
						<div class="form-group">
							<textarea id="projet" name="projet" placeholder="Décrivez brièvement votre projet" required maxlength="1000"></textarea>
						</div>
						<button class="btn" type="submit">Envoyer</button>
					</div>
				</div>
			</form>
			<div id="message-status" class="message-status hidden"></div>
		</div>

		<script src="../js/form.js"></script>
		
		<?php include('../includes/footer.php'); ?>
		
	</body>
	
</html>
