
    <?php 
    // Inclusion du fichier header.php pour afficher l'en-tête de la page
    include 'header.php';

    // Inclusion du fichier oeuvres.php qui contient les données des œuvres
    include 'oeuvres.php';
    
    // Récupération de l'identifiant de l'œuvre depuis l'URL (paramètre GET)
    $id = $_GET['id'] ?? null; // Si 'id' n'est pas défini, $id sera null

    // Recherche de l'œuvre correspondante dans le tableau $oeuvres
    $oeuvre = $oeuvres[$id] ?? null; // Si l'œuvre n'existe pas, $oeuvre sera null
    ?>

    <main>
        <?php if ($oeuvre): ?>
            <!-- Si l'œuvre existe, affichage des détails -->
            <article id="detail-oeuvre">
                <div id="img-oeuvre">
                    <!-- Affichage de l'image de l'œuvre -->
                    <img src="<?= $oeuvre['image'] ?>" alt="<?= $oeuvre['titre'] ?>">
                </div>
                <div id="contenu-oeuvre">
                    <!-- Affichage du titre de l'œuvre -->
                    <h1><?= $oeuvre['titre'] ?></h1>
                    <!-- Affichage de la description courte -->
                    <p class="description"><?= $oeuvre['description'] ?></p>
                    <!-- Affichage de la description complète -->
                    <p class="description-complete">
                        <?= $oeuvre['description_complete'] ?>
                    </p>
                </div>
            </article>
        <?php else: ?>
            <!-- Si l'œuvre n'existe pas, affichage d'un message d'erreur -->
            <article class="erreur">
                <h1>Œuvre introuvable</h1>
                <p>Cette œuvre n'existe pas dans notre collection.</p>
            </article>
        <?php endif; ?>
    </main>

    <!-- Inclusion du fichier footer.php pour afficher le pied de page -->
    <?php include 'footer.php'; ?>
</html>