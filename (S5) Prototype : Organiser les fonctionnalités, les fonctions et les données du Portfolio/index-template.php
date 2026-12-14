<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - ZAZ MOHAMED AMINE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>ZMA <span>.</span></h1>
        <nav>
            <?php foreach($links as $link): ?>
                <a href="<?= $link['lien'] ?>">
                    <?= $link['titre'] ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </header>

    <section id="about">
        <h1>ZAZ MOHAMED AMINE</h1>
        <h2>QUI JE SUIS ?</h2>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quasi in qui saepe debitis omnis sit praesentium quo repellendus doloremque atque. Aspernatur maxime libero, aut vero ab totam sed ipsa voluptatem.</p>
        <br><br>
        <h1 id="titre_projets">Mes Projets</h1>
    </section>

    <section id="projects">
        <?php foreach($projets as $project): ?>
            <article class="card">
                <h3><?= $project['titre'] ?></h3>
                <?= $project['description'] ?><br><br>
                <a href="<?= $project['lien'] ?>">Explorer</a>
                <br><br>
            </article><br>
        <?php endforeach; ?>
    </section>

    <section id="contact">
        <h1>Contact :</h1>
        <ul>
            <?php foreach($contacts as $contact): ?>
                <li>
                    <a href="<?= $contact['lien'] ?>"><?= $contact['titre'] ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <footer>
        <h1>&copy; ZAZ MOHAMED AMINE 2026</h1>
    </footer>
</body>
</html>
