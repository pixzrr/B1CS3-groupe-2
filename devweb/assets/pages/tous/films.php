<?php include '../../inc/top.php';
    $sql_filtre = 'SELECT * FROM catalogue WHERE type="movie";';
    include '../../inc/database.php';
    $films = $connexion->query($sql_filtre);
 ?>
<main>
    <h2>Tous les films :</h2>
    <section>
        <?php
        foreach($films AS $f):
        ?>

        <article>
        <div id="overflow">
            <img src="../../../uploads/<?= $f['logo'] ?>" alt="<?= $f['nom'] ?>">
            </div>
            <p><?= $f['year'] ?></p>
            <p><?= $f['nom'] ?></p>

            <div>
                <p id="card_genre"><?= $f['category'] ?></p>
                <!--Catégorie : film ou série?-->
                <p><?= $f['type'] ?></p>
            </div>
            </div>
        </article>
        <?php endforeach; ?>
</section>
</main>



<?php
    $aside = $connexion->query($sql_filtre);
?>
<?php include '../../inc/aside.php'; ?> 
<?php include '../../inc/bottom.php'; ?>