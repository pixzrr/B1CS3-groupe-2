<?php include '../../inc/top.php';
    $sql_user_id = 'SELECT id FROM user WHERE username LIKE "%'.$_SESSION['user'].'%";';

    include '../../inc/database.php';

    $u_id = $connexion->query($sql_user_id);

    foreach ($u_id AS $u){
        $user_id = $u['id'];
    }

    $sql_view = 'SELECT * FROM view
    INNER JOIN user ON view.id_user = user.id
    INNER JOIN catalogue ON view.id_catalogue = catalogue.id
    WHERE id_user='.$user_id.'
    ORDER BY view.id DESC;';

    $views = $connexion->query($sql_view);
?>
<main>

    <img id="pfp" src="../../images/user-round.png" alt="photo de profil">

    <table id="profile_table">
        <thead>
            <tr>
                <th><a id="profile_selected" href="profil.php">Activité</a></th>
                <th><a href="likes/likes.php">Aimé</a></th>
                <th><a href="profil_update/profil_edit.php"><img class="pfp" src="../../images/settings.png" alt="photo de profil"></a></th>
            </tr>
        </thead>
        <tbody>
            <td colspan="3">
            <section id="all_content">


            <?php
        foreach($views AS $v):
        ?>
            <article>
        <div id="overflow">
            <img src="../../../uploads/<?= $v['logo'] ?>" alt="<?= $v['nom'] ?>">
            </div>
            <p><?= $v['year'] ?></p>
            <p><?= $v['nom'] ?></p>

                    <div>
                    <p id="card_genre"><?= $v['category'] ?></p>
                    <!--Catégorie : film ou série?-->
                    <p><?= $v['type'] ?></p>
                    </div>
                    </div>
                    </article>
                    <?php endforeach; ?>





                </section>
            </td>
        </tbody>

    </table>

</main>





<?php
    $aside = $connexion->query($sql_view);
?>
<?php include '../../inc/aside.php'; ?>
<?php include '../../inc/bottom.php'; ?> 
