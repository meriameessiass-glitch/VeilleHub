 <?php
 require __DIR__."/../config/database.php";
 $nvapprenant=$_POST;
 var_dump($nvapprenant);
 $erreur=[];
 if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $Nom=$_POST['Nom']??'';
    $Email=$_POST['Email']??'';
    $classe=$_POST['classe']??'';
       if (!is_string($Nom) || trim($Nom) === '') {
        $erreur[] = 'Entrer un nom valide';
    }
    if (!is_string($Email) || trim($Email) === '' || !filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $erreur[] = 'Entrer un email valide';
    }
    if (!is_string($classe) || trim($classe) === '') {
        $erreur[] = 'Entrer une classe';
    }if(count($erreur)==0){
     try{
         $nv=$pdo->prepare("insert into apprenants (Nom,Email,classe) values(:Nom,:Email,:classe)");
         $nv->execute(["Nom"=>"$Nom","Email"=>"$Email","classe"=>"$classe"]);
        header('Location: index.php?message=add');
        exit;
     }catch(PDOException $e){
        $erreur[]='ce email est déjat existe. ';
     }

    }
 }
 
 ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un apprenant · VeilleHub</title>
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
        <h1>Ajouter un apprenant</h1>
        <p class="subtitle">Inscrire un apprenant dans VeilleHub.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
  <?php if(count($erreur)!=0):?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
     <?php foreach($erreur as $err):?>
    <ul>
        <li> <?=htmlspecialchars($err)?></li>
    </ul>
     <?php endforeach;?>
</div>
 <?php endif;?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="Nom" name="Nom" value="">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="Email" value="" placeholder="prenom.nom@example.com">
        </div>

        <div>
            <label for="classe">Classe <span class="hint">(A1 par défaut)</span></label>
            <input type="text" id="classe" name="classe" value="A1">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
