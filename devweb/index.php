<?php
include 'assets/inc/top.php';
$sql_series = 'SELECT * FROM catalogue WHERE type="serie" LIMIT 5;';
$sql_films = 'SELECT * FROM catalogue WHERE type="movie" LIMIT 5;';
include 'assets/inc/database.php';
$serie = $connexion->query($sql_series);
$film = $connexion->query($sql_films);
?>
<main id="">
    <!--Bannière-->
        <img id="bannière" src="assets/images/classroom.webp" alt="assassination classroom">

    <?php 
        if(!empty($_SESSION['user'])){
            echo "<h2>Bienvenue ".$_SESSION['user']."</h2>";
        } ?>
    

    <h3>Les séries du moment :</h3>
        <!--Séries du moment-->
    <section>
    <?php
        foreach($serie AS $s):
        ?>

        <article id="s<?= $s['id']; ?>">
        <div id="overflow">
            <img src="uploads/<?= $s['logo'] ?>" alt="<?= $s['nom'] ?>">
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



<h3>Les films du moment :</h3>
        <!--Films du moment-->
    <section>
    <?php
        foreach($film AS $f):
        ?>

        <article id="s<?= $f['id']; ?>">
        <div id="overflow">
            <img src="uploads/<?= $f['logo'] ?>" alt="<?= $f['nom'] ?>">
            </div>
            <p><?= $f['year'] ?></p>
            <p><?= $f['nom'] ?></p>

            <div>
                <p id="card_genre"><?= $f['category'] ?></p>
                <!--Catégorie : film ou série?-->
                <p><?= $f['type'] ?></p>
            </div>
        </article>
        <?php endforeach; ?>
</section>
</main>







<?php
    $aside = $connexion->query($sql_series);
?>
<?php include 'assets/inc/aside.php'; ?>

<?php
    $aside = $connexion->query($sql_films);
?>
<?php include 'assets/inc/aside.php'; ?>
<?php include 'assets/inc/bottom.php'; ?>