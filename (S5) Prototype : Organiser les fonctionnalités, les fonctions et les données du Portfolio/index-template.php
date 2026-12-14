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
            <?php foreach ($links as $link): ?>
                <a href="<?= htmlspecialchars($link['lien']) ?>">
                    <?= htmlspecialchars($link['titre']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </header>

    <section id="about">
        <h1>ZAZ MOHAMED AMINE</h1>
        <h2>QUI JE SUIS ?</h2>
        <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Quasi in qui saepe debitis omnis sit praesentium quo repellendus doloremque atque. Aspernatur maxime libero, aut vero ab totam sed ipsa voluptatem.
        </p>
        <h2 id="titre_projets">Mes Projets</h2>
    </section>

    <section id="projects">
        <?php foreach ($projets as $project): ?>
            <article class="card">
                <h3><?= htmlspecialchars($project['titre']) ?></h3>
                <p><?= htmlspecialchars($project['description']) ?></p>
                <a href="<?= htmlspecialchars($project['lien'] ?? '#') ?>">Explorer</a>
            </article>
        <?php endforeach; ?>
    </section>

    <section id="contact">
        <h2>Contact :</h2>
        <ul>
            <?php foreach ($contacts as $contact): ?>
                <li>
                    <a href="<?= htmlspecialchars($contact['lien']) ?>">
                        <?= htmlspecialchars($contact['titre']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <footer>
        <p>&copy; ZAZ MOHAMED AMINE 2026</p>
    </footer>
</body>
</html>
