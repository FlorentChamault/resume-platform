<?php

// Destinataire = profile.email (géré depuis le bo), pas d'adresse en dur.
// Optionnel désormais : la boîte de réception (bo > Messages) est la
// source de vérité et ne dépend pas d'un email de profil renseigné -> un
// profil sans email configuré capture quand même les messages, il ne
// tente simplement pas l'envoi mail best-effort.
require __DIR__ . '/../functions.php';
$profile = get_profile()[0] ?? null;
$siteOwnersEmail = $profile->email ?? '';

if($_POST) {

   $name = trim(stripslashes($_POST['contactName']));
   $email = trim(stripslashes($_POST['contactEmail']));
   $subject = trim(stripslashes($_POST['contactSubject']));
   $contact_message = trim(stripslashes($_POST['contactMessage']));

   // Check Name
	if (strlen($name) < 2) {
		$error['name'] = "Please enter your name.";
	}
	// Check Email
	if (!preg_match('/^[a-z0-9&\'\.\-_\+]+@[a-z0-9\-]+\.([a-z0-9\-]+\.)*+[a-z]{2}/is', $email)) {
		$error['email'] = "Please enter a valid email address.";
	}
	// Check Message
	if (strlen($contact_message) < 15) {
		$error['message'] = "Please enter your message. It should have at least 15 characters.";
	}
   // Subject
	if ($subject == '') { $subject = "Contact Form Submission"; }


   // Set Message
   $message = "Email from: " . $name . "<br />";
	$message .= "Email address: " . $email . "<br />";
   $message .= "Message: <br />";
   $message .= $contact_message;
   $message .= "<br /> ----- <br /> This email was sent from your site's contact form. <br />";

   // Set From: header
   $from =  $name . " <" . $email . ">";

   // Email Headers
	$headers = "From: " . $from . "\r\n";
	$headers .= "Reply-To: ". $email . "\r\n";
 	$headers .= "MIME-Version: 1.0\r\n";
	$headers .= "Content-Type: text/html; charset=UTF-8\r\n";


   if (empty($error)) {

      // Capture en base = source de vérité fiable pour la boîte de
      // réception du bo (bo > Messages), indépendante de la délivrabilité
      // mail (voir tentative best-effort ci-dessous : pas de relais SMTP
      // configuré sur ce conteneur -> mail() échoue probablement toujours).
      $stmt = $db->prepare(
          "INSERT INTO contact_messages (name, email, subject, message, ip) VALUES (:name, :email, :subject, :message, :ip)"
      );
      $stmt->execute([
          'name' => $name,
          'email' => $email,
          'subject' => $subject,
          'message' => $contact_message,
          'ip' => get_client_ip(),
      ]);

      if ($siteOwnersEmail !== '') {
          ini_set("sendmail_from", $siteOwnersEmail); // for windows server
          @mail($siteOwnersEmail, $subject, $message, $headers);
      }

      echo "OK";

	} # end if - no validation error

	else {

		$response = (isset($error['name'])) ? $error['name'] . "<br /> \n" : null;
		$response .= (isset($error['email'])) ? $error['email'] . "<br /> \n" : null;
		$response .= (isset($error['message'])) ? $error['message'] . "<br />" : null;

		echo $response;

	} # end if - there was a validation error

}
