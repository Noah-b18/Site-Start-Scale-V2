<!DOCTYPE html>
<html>
	<head>
		<script>
			new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
			j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
			(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
			'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
			})(window,document,'script','dataLayer','GTM-TQPQJC43');
		</script>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta property="og:title" content="Nous contacter – Start & Scale" />
        <meta property="og:description" content="Contactez-nous pour toute question ou proposition. Nous sommes là pour vous aider à réaliser vos projets." />
        <meta property="og:image" content="https://start-scale.fr/assets/images/openGraph.jpg" />
        <meta property="og:url" content="https://start-scale.fr/pages/nous_contacter.php" />
        <meta property="og:type" content="website" />
		<title>Nous contacter – Start & Scale</title>
		<meta name="description" content="Contactez-nous pour toute question ou proposition. Nous sommes là pour vous aider à réaliser vos projets.">
		<link rel="icon" href="../assets/images/logo-icon.png" type="image/png">
		<link rel="stylesheet" href="../css/global.css" />
	</head>
	
	<body>
		<noscript>
			<iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TQPQJC43" height="0" width="0" style="display:none;visibility:hidden"></iframe>
		</noscript>
		<?php include('../includes/header.php'); ?>

		<div class="n1-container limit spacing">
    		<h1 data-aos="fade-up" class="title">Nous contacter</h1>

    		<div data-aos="fade-down">
    		    <p class="s-subtitle">Contactez-nous dès maintenant</p>
    		    <p class="l-subtitle">Un projet, une question, une opportunité</p>
    		    <p class="l-text">
    		        Vous souhaitez en savoir plus sur Start & Scale, proposer une collaboration ou simplement échanger avec notre équipe ? 
    		        Remplissez le formulaire plus bas et nous reviendrons vers vous rapidement.
    		    </p>
    		</div>
		</div>

		<div class="n2-contact limit spacing">
			<div class="contact-wrap1" data-aos="fade-right">
				<h2>Envoyez-nous un e-mail</h2>
				<p>Une question, une idée ou un projet à nous proposer ? Écrivez-nous et nous vous répondrons dans les plus brefs délais.</p>
				<a href="mailto:contact@start-scale.fr" target="_blank" rel="noopener noreferrer">contact@start-scale.fr</a>
			</div>
			<div class="contact-wrap2" data-aos="fade-up">
				<h2>Appelez-nous</h2>
				<p>Besoin d'une réponse rapide ou d'un échange direct avec un membre de notre équipe ? N’hésitez pas à nous appeler.</p>
				<a href="tel:+33682678611">06 82 67 86 11</a>
			</div>
			<div class="contact-wrap3" data-aos="fade-left">
				<h2>Planifiez un appel</h2>
				<p>Échangez avec notre équipe pour clarifier vos objectifs, explorer vos enjeux et envisager ensemble un accompagnement adapté à vos besoins.</p>
				<a href="https://calendly.com/noahmihelsz/call-avec-start-scale" rel="noopener noreferrer">Réserver un créneau</a>
			</div>
		</div> 
				

		<div id="formulaire" class="form-container limit spacing">
			<h2 class="s-subtitle">Nous envoyer un e-mail</p>
			<p class="l-subtitle">Contact rapide</p>

			<form action="../assets/send_mail/send_mail.php" method="POST" enctype="multipart/form-data">

				<input type="hidden" name="form_type" value="contact"> <!-- Pour identifier ce formulaire -->	

				<div data-aos="fade-right">
					<input type="text" id="nom" name="nom" placeholder="Votre nom" required autocomplete="name">
					<input type="email" id="email" name="email" placeholder="Votre Email" required autocomplete="email">
					<input type="tel" id="telephone" name="telephone" placeholder="Votre numéro de téléphone" required autocomplete="tel">

				</div>

				<div data-aos="fade-left">
					<!-- <input type="text" id="objet" name="objet" placeholder="Objet" required> -->
					<textarea id="message" name="message" placeholder="Votre message" required></textarea>

					<!-- <div class="file-upload">
						<input type="file" id="file" name="file">
						<button class="btn-supprimer" type="button" id="removeFile">Supprimer</button>
					</div> -->
				
					<button class="btn" type="submit">Envoyer</button>
					
				</div>

			</form>

			<div id="message-status" class="message-status hidden"></div>
		</div>


		<script src="../js/form.js"></script>

		<?php include('../includes/footer.php'); ?>
		
	</body>	
	
</html>

