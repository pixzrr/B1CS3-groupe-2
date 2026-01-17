<?php include '../../inc/top.php';
    $sql_filtre = 'SELECT * FROM catalogue ORDER BY id DESC;';
    include '../../inc/database.php';
    $last = $connexion->query($sql_filtre);
?>
<main>
    <h2>Derniers ajouts :</h2>
    <section>
    <?php
        foreach($last AS $l):
        ?>

        <article>
        <div id="overflow">
            <img src="../../../uploads/<?= $l['logo'] ?>" alt="<?= $l['nom'] ?>">
            </div>
            <p><?= $l['year'] ?></p>
            <p><?= $l['nom'] ?></p>

            <div>
                <p id="card_genre"><?= $l['category'] ?></p>
                <!--Catégorie : film ou série?-->
                <p><?= $l['type'] ?></p>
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