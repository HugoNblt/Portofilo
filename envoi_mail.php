<?php

session_start();
$_SESSION['information']='';
$_SESSION['couleur']='';





// Vérification des données du formulaire

$affichage_retour = '';										
$erreurs=0;

// Exemple pour le nom
if (!empty($_POST['Nom'])) {
	$nom=$_POST['Nom'];
} else {
    header('location: http://45.147.96.188/portfolio/index.php');						
    $affichage_retour .='Le champ NOM est obligatoire<br>';
    $erreurs++;
}


// Exemple pour l'adresse mail
if (!empty($_POST['Email'])) {
// Si le champ email contient des données
  
  	// Verification du format de l'email
  	if (filter_var($_POST['Email'],FILTER_VALIDATE_EMAIL)) {
      $email=$_POST['Email'];
    } else {
    // Si l'email est incorrect 
    header('location: http://45.147.96.188/portfolio/index.php');							
    $affichage_retour .='Adresse mail incorrecte<br>';
    $erreurs++;
    }
        
// Si le champ email est vide
} else {
    header('location: http://45.147.96.188/portfolio/index.php');						
    $affichage_retour .='Le champ EMAIL est obligatoire<br>';
    $erreurs++;
}




if ($erreurs == 0) {

	$demande='';
	
	// Récupération des données du formulaire
	$nom=$_POST['Nom'];
	$prenom=$_POST['Prenom'];
	$message=$_POST['Message'];
	$email=$_POST['Email'];

	// $demande=$_POST['demande'];

	// Affichage des données du formulaire 
	// Cette partie n'est pas à conserver par la suite, elle permet juste de verifier la récupération des données
	echo 'Votre nom : '.$prenom.' '.$nom.'<br>';
	echo 'Adresse mail : '.$email.'<br>';
	echo 'Message : '.$message.'<br>';
	


	$prenom=ucfirst (mb_strtolower($prenom));
	$nom=mb_strtoupper($nom);




	$subject='Demande pro via site : demande de '.$prenom.' '.$nom;
	$headers['From']=$email;							
	$headers['Reply-to']=$email;						
	$headers['X-Mailer']='PHP/'.phpversion();			

	$email_dest="hugolycee.nblt@gmail.com";



	


	
	
	if (!empty($_POST['nom'])) {
		$nom=$_POST['nom'];
	} else {
		header('location: ../index.php');
	}
	
	if (!empty($_POST['email'])) {
			if (filter_var($_POST['email'],FILTER_VALIDATE_EMAIL)) {
			$email=$_POST['email'];
		  } else {
			header('location: http://45.147.96.188/portfolio/index.php');
		  }
	  } else {
		header('location: http://45.147.96.188/portfolio/index.php');
	  }



	if (mail($email_dest,$subject,$message,$headers)) {
	$erreurs=0;
	} else {
	$erreurs++;
	}
	
$noreply="hugolycee.nblt@gmail.com";


$subjectreply='Comfirmation d\'envoie de votre demande de '.$demande;
$headersreply['From']=$noreply;						
$headersreply['Reply-to']=$noreply;						
$headersreply['X-Mailer']='PHP/'.phpversion();	

		$affichage_retour='Votre demande à bien été envoyée';
    	$couleur='class="ok"';
	  mail($email,$subjectreply,$messagereply,$headersreply);	
		if ($erreurs != 0) {
    	$couleur='class="pasok"';
	  $affichage_retour='Echec de l\'envoi du message';
	  }
  }




  $_SESSION['information']=$affichage_retour;
  $_SESSION['couleur']=$couleur;
header('location: http://45.147.96.188/portfolio/index.php');
?>