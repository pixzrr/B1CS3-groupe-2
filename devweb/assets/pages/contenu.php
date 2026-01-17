<?php include '../inc/top.php';

if(!empty($_SESSION['content_id'])){
$id =  $_SESSION['content_id'];
} else {
    $id = $_POST['id'];
}

$sql = 'SELECT * FROM catalogue WHERE id="'.$id.'";';
include '../inc/database.php';
$contenu = $connexion->query($sql);
?>
<main id="wideview" class="content_main">

<?php
foreach ($contenu AS $c){?>
    <img id="content_bg" src="../../uploads/<?=$c['logo'] ?>" alt="<?= $c['nom']?>_bg">
    
    <video controls src="../videos/test.mp4" type="video/mp4" alt="obligatoire"></video>

    <h2><?= $c['nom']?></h2>

    <p><?= $c['year'] ?></p>

    <p><?= $c['synopsis'] ?></p>
<?php } ?>

</main>
<?
unset($_SESSION['content_id']);
php include '../inc/bottom.php'; ?>