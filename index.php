<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOBLOT Hugo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <ul id="list">
            <li><a href="#Accueil">Accueil</a></li>
            <li><a href="#projets">Projets</a></li>
            <li><a href="#Apropos">A Propos</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <!-- <div id="tools">
            <img src="images/Logo_Langues.svg" alt="Chagement de Langue" id="LogoLangues">
            <img src="images/Logo_Themes.svg" alt="Chagement de Theme" id="LogoThemes">
        </div>  -->
    </nav>
    <article id="Accueil">
    <div id="main_titre"><p> NOBLOT Hugo <br>Développeur Junior <br>
    <svg xmlns="http://www.w3.org/2000/svg" fill="#ffffff" width="24px" height="24px" viewBox="0 0 32 32" version="1.1">
    <path d="M16.114-0.011c-6.559 0-12.114 5.587-12.114 12.204 0 6.93 6.439 14.017 10.77 18.998 0.017 0.020 0.717 0.797 1.579 0.797h0.076c0.863 0 1.558-0.777 1.575-0.797 4.064-4.672 10-12.377 10-18.998 0-6.618-4.333-12.204-11.886-12.204zM16.515 29.849c-0.035 0.035-0.086 0.074-0.131 0.107-0.046-0.032-0.096-0.072-0.133-0.107l-0.523-0.602c-4.106-4.71-9.729-11.161-9.729-17.055 0-5.532 4.632-10.205 10.114-10.205 6.829 0 9.886 5.125 9.886 10.205 0 4.474-3.192 10.416-9.485 17.657zM16.035 6.044c-3.313 0-6 2.686-6 6s2.687 6 6 6 6-2.687 6-6-2.686-6-6-6zM16.035 16.044c-2.206 0-4.046-1.838-4.046-4.044s1.794-4 4-4c2.207 0 4 1.794 4 4 0.001 2.206-1.747 4.044-3.954 4.044z"/>
</svg>
<span class="localisation">Troyes, France</span>
</p>
      <div id="socials">
          <a href="https://www.linkedin.com/in/hugo-noblot-4b23832aa/" target="_blank"><img  src="images/Linkedin_Logo.svg" alt="Linkedin"></a>
          <a href="https://github.com/HugoNblt" target="_blank"><img src="images/Github_Logo.svg" alt="Github"></a>
      </div>
      <div id="CV">
          <a href="NOBLOTHugoCV.pdf" target="_blank" id="link_CV">Mon CV</a>
      </div>
    </div> 
</article>

<div class="video_container">
  <video loop muted autoplay preload="auto">
  <source type="video/mp4" src="images/showreel.mp4">
</div> 
</header>

<article id="projets">
    <h1 id="projets_titre">Mes Projets</h1><br>
    <div id="projets_container">
      <div class="proj2">
        <p class="proj_titre">Ancien Portfolio</p>
       <img src="images/ancienport.png" alt="Image Ancien Portfolio">
        <div class="link"><a href="http://54t4meda.infinityfreeapp.com/" target="_blank">Visiter</a></div> 
      </div>

      <div class="proj1">
        <p class="proj_titre">Media Amateur</p>
       <img src="images/ZeroG.svg" id="zerog" alt="Image Ancien Portfolio">
        <div class="link"><a href="https://www.youtube.com/@ZeroGProduction" target="_blank">Visiter</a></div>
      </div>

      <div class="proj3">
        <h3 class="proj_titre">Interview</h3>
        <img src="images/inter.png" alt="Miniature Interview" >
        <div class="link"><a href="https://youtu.be/PQhZljCpnLw" target="_blank">Visiter</a></div>        
      </div>
      <div class="proj3">
        <h3 class="proj_titre">Séjour Erasmus</h3>
        <img src="images/finland.png" alt="Miniature Erasmus" >
        <div class="link"><a href="https://mmi24e14.mmi-troyes.fr/erasmus/index.php" target="_blank">Visiter</a></div>        
      </div>
    </div>
</article>


<article id="Apropos">
    <h1 class="propos_titre">A Propos de Moi</h1><br>
    <div class="proposcontent">
    <img src="images/profil.jpg" alt="Photo de Profil" id="pp">
    <p id="presentation">Salut, moi c'est Hugo NOBLOT, je suis actuellement étudiant en seconde année de BUT MMI. Je souhaite devenir Développeur Web Fullstack plus tard. J'expérimente constamment avec les langages Web afin d'élargir mes connaissances et de m'améliorer.</p>
    <div id="competences">
      <p id="comp_titre">Compétences</p>
    <ul id="comp_list">
      <li class="comp"><img src="images/HTML_Logo.png" alt="Logo HTML"></li>
      <li class="comp"><img src="images/CSS_Logo.png" alt="Logo CSS"></li>
      <li class="comp"><img src="images/JS_Logo.png" alt="Logo JS"></li>
      <li class="comp"><img src="images/PHP_Logo.png" alt="Logo PHP"></li>
      <li class="comp"><img src="images/WP_Logo.png" alt="Logo WordPress"></li>
      <li class="comp"><img src="images/Docker_Logo.png" alt="Logo Docker"></li>
    </ul>
  </div>
  </div>
  
  </article>

<article id="contact">
<h1 class="propos_titre">Contact</h1><br>
<div id="contact_content">
        <form action="envoi_mail.php" method="post" id="form">
                <div class="prenom">
                    <label for="Prenom">Prénom</label>
                    <input type="text" id="Prenom" name="Prenom" placeholder="Insérez votre prénom" required>
                </div>

                <div class="nom">
                    <label for="Nom">Nom</label>
                    <input type="text" id="Nom" name="Nom" placeholder="Insérez votre Nom" required>
                </div>

                <div class="email">
                    <label for="Email">E-mail<span>*</span></label>
                    <input type="email" id="Email" name="Email" placeholder="Insérez votre adresse Mail" required>
                </div> 

                <div class="message">
                    <label for="Message">Message<span>*</span></label>
                    <textarea name="Message" id="Message" placeholder="Votre message" required></textarea>
                </div>

            <button type="submit" class="submit">Envoyer</button>
        </form>
        <div id="addinfo">
          <h1 id="infotitre">informations Additionelles</h1>
          <p id="infotxt">
            Numéro de Téléphone: 07.68.37.18.30 <br> <br>
            Adresse Email: hugolycee.nblt@gmail.com <br><br>
            Lieux d'études: IUT de Troyes, 9 Rue Quebec, 10430 Rosières-près-Troyes <br><br>
          </p>
        </div>
      </div>
</article>
</body>
<script>
    const sections = document.querySelectorAll('article[id]');
   const navLinks = document.querySelectorAll('nav a');

   const observer = new IntersectionObserver(
     (entries) => {
       entries.forEach(entry => {
         if (entry.isIntersecting) {
           const id = entry.target.getAttribute('id');
           navLinks.forEach(link => {
             link.classList.toggle('active', link.getAttribute('href') === '#' + id);
           });
         }
       });
     },
     {
       root: null, // viewport
       threshold: 0.6 // 60% visible
     }
   );

   sections.forEach(section => {
     observer.observe(section);
   });
</script>
</html>
