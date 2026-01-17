<?php include '../../inc/top.php';
    $sql_filtre = 'SELECT * FROM catalogue WHERE type="serie";';
    include '../../inc/database.php';
    $serie = $connexion->query($sql_filtre);
?>
<main>
    <h2>Toutes les séries :</h2>
    <section>
    <?php
        foreach($serie AS $s):
        ?>

        <article id="s<?= $s['id']; ?>">
        <div id="overflow">
            <img src="../../../uploads/<?= $s['logo'] ?>" alt="<?= $s['nom'] ?>">
            </div>
            <p><?= $s['year'] ?></p>
            <p><?= $s['nom'] ?></p>

            <div>
                <p id="card_genre"><?= $s['category'] ?></p>
                <!--Catégorie : film ou série?-->
                <p><?= $s['type'] ?></p>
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