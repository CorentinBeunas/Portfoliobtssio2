<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Projets durant le BTS - Mon Portfolio</title>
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
            <a href="cv.pdf" target="_blank">Voir mon CV</a>
            <a href="cv.pdf" download>Télécharger mon CV</a>
        </div>
    </div>
</header>

<main class="container projet1">

    <section class="intro">

        <h1>Projets durant le BTS</h1>

        <div class="bloc-parcours">
            <h3>KOO2FOURCHETTE</h3>
            <p>
                Description du projet 1. Explique ici le contexte, les objectifs,
                les technologies utilisées et les compétences développées.
            </p>
        </div>

        <div class="bloc-parcours">
            <h3>Projet Symphony</h3>
            <p>
                ...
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
