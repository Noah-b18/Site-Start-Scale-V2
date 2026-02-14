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
        <meta property="og:title" content="Devenir mentor – Start & Scale" />
        <meta property="og:description" content="Partage ton expertise avec la nouvelle génération d’entrepreneurs. Rejoins notre réseau de mentors Start & Scale." />
        <meta property="og:image" content="https://start-scale.fr/assets/images/openGraph.jpg" />
        <meta property="og:url" content="https://start-scale.fr/pages/devenir_mentor.php" />
        <meta property="og:type" content="website" />
        <title>Nos mentors – Start & Scale</title>
        <meta name="description" content="Nos mentors accompagnent les jeunes entrepreneurs avec bienveillance et expertise. Rejoins notre réseau de professionnels engagés.">
		<link rel="icon" href="../assets/images/logo-icon.png" type="image/png">
		<link rel="stylesheet" href="../css/global.css" />
	</head>
	
	<body class="mentor">
        <noscript>
            <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TQPQJC43" height="0" width="0" style="display:none;visibility:hidden"></iframe>
		</noscript>
		<?php include('../includes/header.php'); ?>

		<div class="n1-container limit spacing padding">
            <h1 data-aos="fade-up" class="title">Devenir mentor chez Start & Scale</h1>

    		<div data-aos="fade-down">
    		    <p class="s-subtitle">Partagez votre expérience et aidez les entrepreneurs de demain à réussir.</p>
    		    <p class="l-subtitle">Accompagnement & transmission</p>
    		    <p class="l-text">
    		        En tant que mentor, vous jouez un rôle clé dans l’évolution de jeunes porteurs de projet. Votre regard, vos conseils et votre vécu peuvent faire toute la différence.
    		    </p>
    		</div>
		</div>

		<div class="n2-mentor-container">
			<div class="n2-mentor limit spacing">
				<div class="mentor-wrapper1" data-aos="fade-up">
					<div class="left">
						<h2 class="s-subtitle">Pourquoi devenir mentor chez Start & Scale ?</h2>
						<p class="s-text">Si vous possédez une expérience significative dans le domaine entrepreneurial, nous vous invitons à rejoindre notre association. Votre contribution serait précieuse pour accompagner de jeunes entrepreneurs ambitieux dans la réalisation de leurs projets, contribuer à la formation d’une nouvelle génération d’entrepreneurs et partager vos succès. En nous aidant à les conseiller et à les guider, vous deviendriez une véritable source d’inspiration. Vous auriez ainsi l’opportunité de soutenir une cause importante et peu défendue, qui contribuerait à briser le tabou autour de l’argent.</p>
					</div>
					<div class="right">
						<img src="../assets/images/mentor1.jpg" alt="Image d'un mentor en action">
						<a href=""></a>
					</div>
				</div>
				<div class="mentor-wrapper2" data-aos="fade-up">
					<div class="left">
						<img src="../assets/images/mentor2.jpg" alt="Image d'un mentor en discussion avec un jeune entrepreneur">
						<a href=""></a>
					</div>
					<div class="right">
						<h2 class="s-subtitle">Quel est le rôle du mentor ?</h2>
						<p class="s-text">Vous aurez pour mission d’accompagner de jeunes personnes motivées et déterminées, que ce soit de manière ponctuelle ou régulière, selon vos disponibilités. Vous pourrez partager votre savoir professionnel en donnant des conférences en ligne ou en présentiel, ou encore organiser des ateliers sur des thématiques importantes. Nous recherchons des esprits bienveillants et déterminés à transmettre leurs connaissances. Notre équipe vous accompagnera pour faire de cette collaboration un échange passionnant et instructif.</p>
 
					</div>
				</div>
			</div>
		</div>

        <div id="formulaire" class="form-container limit spacing">
			<h2 class="s-subtitle">Nous envoyer un e-mail de candidature</h2>
			<p class="l-subtitle">Adhésion Gratuite</p>

			<form action="../assets/send_mail/send_mail.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="form_type" value="mentor">

                <div class="form-flex">
                    <div class="form-left" data-aos="fade-right">
                        <div class="form-group">
                            <input type="text" id="nom" name="nom" placeholder="Votre nom" required autocomplete="family-name">
                        </div>
                        <div class="form-group">
                            <input type="text" id="prenom" name="prenom" placeholder="Votre prénom" required autocomplete="given-name">
                        </div>
                        <div class="form-group">
                            <input type="number" id="age" name="age" placeholder="Votre âge" required min="25" max="65">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Profession</label>
                            <div class="checkbox-group">
                                <label>
                                    <input type="radio" id="entrepreneur" name="profession" value="Entrepreneur">
                                    <span class="fake-check"></span>
                                    Entrepreneur
                                </label>
                                <label>
                                    <input type="radio" id="investisseur" name="profession" value="Investisseur">
                                    <span class="fake-check"></span>
                                    Investisseur
                                </label>
                                <label>
                                    <input type="radio" id="expert_sectoriel" name="profession" value="Expert sectoriel">
                                    <span class="fake-check"></span>
                                    Expert sectoriel
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Situation judiciaire</label>
                            <div class="checkbox-group">
                                <label>
                                    <input type="radio" id="casier_vierge" name="situation" value="Casier judiciaire vierge">
                                    <span class="fake-check"></span>
                                    Casier judiciaire vierge
                                </label>
                                <label>
                                    <input type="radio" id="deja_condamne" name="situation" value="Déjà condamné">
                                    <span class="fake-check"></span>
                                    Déjà été condamné
                                </label>
                                <label>
                                    <input type="radio" id="fraude_fiscale" name="situation" value="Fraude fiscale">
                                    <span class="fake-check"></span>
                                    Déjà fait de la fraude fiscale
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="form-right" data-aos="fade-left">
                        <div class="form-group">
                            <input type="email" id="email" name="email" placeholder="Votre Email" required autocomplete="email" title="Veuillez entrer une adresse email valide.">
                        </div>
                        <div class="form-group">
                            <input type="tel" id="telephone" name="telephone" placeholder="Votre numéro de téléphone" required autocomplete="tel">
                        </div>
                        <div class="form-group">
                            <textarea id="message" name="message" placeholder="Votre message" required maxlength="1000"></textarea>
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
