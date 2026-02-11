<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compétences techniques</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a href="index.html" class="btn-retour" aria-label="Retour à l'accueil">
        <span></span>
    </a>

    <div class="logo"></div>
    <div class="menu-deroulant">
        <div class="barres" id="barres">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="menu-contenu" id="menuContenu">
            <a href="contact.php">Contact</a>
            <a href="veille.php">Veille technologique</a>
            <a href="parcours.php">Parcours professionnel</a>
            <a href="competences.php">Compétences techniques</a>
            <a href="projetbts.php">Projet durant le BTS</a>
            <a href="cv.pdf" target="_blank" class="btn-cv">Voir mon CV</a>
            <a href="cv.pdf" download class="btn-cv">Télécharger mon CV</a>
        </div>
        </div>
    </div>

</header>

<main class="container">

    <section class="intro">
        <h1>Compétences techniques</h1>
        <div class="bloc-parcours">
            <h3>developement</h3>
            <p>
html
</p>
 <p>
css
</p>
 <p>
php
</p>
 <p>
java
</p>
<p>
sql
</p>
 <p>
Microsft Access
            </p>
             <p>
VBA
            </p>
        </div>


        <div class="bloc-parcours">
            <h3>Montage vidéo</h3>
            <p>
                Filmora 14
            </p>
</div>

    </section>

</main>

<footer>
    <p>© 2026 - Mon Portfolio</p>
</footer>


<script>
const barres = document.getElementById("barres");
const menuContenu = document.getElementById("menuContenu");

barres.addEventListener("click", () => {
    menuContenu.classList.toggle("open");
});

document.addEventListener("click", (e) => {
    if (!e.target.closest(".menu-deroulant")) {
        menuContenu.classList.remove("open");
    }
});
</script>

</body>
</html>
