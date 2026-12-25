<?php
require __DIR__ ."/../config/database.php";
$sujets=$pdo->query('select sujets.Titre ,sujets.id, sujets.difficulte , sujets.categorie ,formateur.Nom from sujets inner join formateur on formateur.id=sujets.formateur_id')->fetchAll();
$message=$_GET['message']??'';
// var_dump($message);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Sujets de veille</h1>
        <p class="subtitle"></p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>

<?php if($message=='add'):?>
    <div class="alert alert-success">Le sujet a bien été enregistré.</div>
<?php elseif($message=='errsup'):?>
    <div class="alert alert-error">Ce sujet a déjà été présenté : il ne peut pas être supprimé.</div>
<?php elseif($message=='sup'):?>
    <div class="alert alert-success">le sujet est supprimé avec succé .</div>
<?php elseif($message=='edit'): ?>
    <div class="alert alert-success">Le sujet a bien été Modifié.</div>
<?php elseif($message):?>
    <div class="alert alert-success"hidden>Le sujet a bien été Modifié.</div>
<?php endif; ?>

<!-- Tableau des sujets -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Difficulté</th>
                <th>Proposé par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($sujets as $sujet):?>
            <tr>
                <td><?=  htmlspecialchars($sujet['Titre']) ?></td>
                <td><span class="badge"><?=  htmlspecialchars($sujet['categorie']) ?></span></td>
                <td><?php if($sujet['difficulte']==1):?>
                    <span class="badge badge-green">Facile</span>
                <?php elseif($sujet['difficulte']==2):?><span class="badge badge-amber">Moyenne</span>
                <?php else:?> <span class="badge badge-red">Difficile</span><?php endif ?></td>
                <td><?=$sujet['Nom']?></td>
                <td class="actions">
                   

                    <form method="post" action="edit.php">
                        <input type="hidden" name="id" value="<?=$sujet['id']?>">
                        <button class="btn btn-light btn-sm" type="submit">Modifier</button>
                    </form>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="id" value="<?=$sujet['id']?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
