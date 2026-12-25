<?php
require __DIR__."/../config/database.php";
$formateurs=$pdo->query("select * from formateur")->fetchAll();
// var_dump($c);
$erreur=[];
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['titre'])){
    // var_dump($_POST);
    $titre=trim($_POST['titre'])??"";
    $categorie=$_POST['categorie'];
    $difficulte=$_POST['difficulte'];
    $formateur=$_POST['formateur_id'];
    $description=$_POST['description'];
    
    if($titre===""){
        $erreur[]='le titre est obligatoire';
    }if($description===''){
        $erreur[]='entre rune description valide';
    }if($categorie===''){
        $erreur[]="Tu n'a pas choisir un categorie";
    }if($formateur===''){
         $erreur[]="Tu n'a pas choisir un formateur.";
    }if($difficulte==''){
        $erreur[]="Tu n'a pas donne pas le niveau de difficulté de sujet";
    }
    if(count($erreur)==0){
        $pdo->exec("INSERT into  sujets  (Titre,categorie,difficulte,formateur_id,Description) values('$titre','$categorie',$difficulte,$formateur,'$description') ");
        $test=$pdo->query("select *from sujets where Titre='$titre'")->fetch();
        var_dump($test);
        header('Location: index.php?message=add');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un sujet · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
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
        <h1>Ajouter un sujet</h1>
        <p class="subtitle"></p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<?php if(count($erreur)!=0):?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
           <?php foreach($erreur as $err):?>
           <li><?=$err?></li>
           <?php endforeach ?>
    </ul>

</div>
<?php endif;?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>

        <div>
            <label for="titre"></label>
            <input type="text" id="titre" name="titre" value="" placeholder="Ex. Docker pour les débutants">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="">— Choisir —</option>
                    <option value="front">Frontend</option>
                    <option value="back">Backend</option>
                    <option value="bdd">Base de données</option>
                    <option value="outils">Outils</option>
                    <option value="soft_skills">Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="">— Choisir —</option>
                    <option value="1">1 · Facile</option>
                    <option value="2">2 · Moyen</option>
                    <option value="3">3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                 <?php foreach ($formateurs as $formateur): ?>
                    <option value="<?= $formateur['id']?>" >
                        <?=  $formateur['Nom'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description" placeholder="Ce que la veille doit couvrir…"></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
       
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
