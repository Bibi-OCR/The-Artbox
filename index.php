
<?php 
// Inclusion du fichier header.php pour afficher l'en-tête de la page
include 'header.php';

// Inclusion du fichier oeuvres.php qui contient les données des œuvres
include 'oeuvres.php';
?>

<main>
    <div id="liste-oeuvres">
        <?php 
        // Parcours du tableau $oeuvres pour afficher chaque œuvre
        foreach ($oeuvres as $id => $oeuvre): ?>
            <article class="oeuvre">
                <!-- Lien vers la page détail de l'œuvre avec son identifiant -->
                <a href="oeuvre.php?id=<?php echo $id; ?>">
                    <!-- Affichage de l'image de l'œuvre -->
                    <img src="<?php echo $oeuvre['image']; ?>" alt="<?php echo $oeuvre['titre']; ?>">
                    <!-- Affichage du titre de l'œuvre -->
                    <h2><?php echo $oeuvre['titre']; ?></h2>
                    <!-- Affichage de la description de l'œuvre -->
                    <p class="description"><?php echo $oeuvre['description']; ?></p>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</main>

<?php 
// Inclusion du fichier footer.php pour afficher le pied de page
include 'footer.php'; ?>

</html>