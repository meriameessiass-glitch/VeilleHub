<?php
require __DIR__."/../config/database.php";
$sujetsup=$pdo->prepare("select id from  presentation where sujet_id=? ");
$id_sup=(int) $_POST['id']??'';
// var_dump($id_sup);
$sujetsup->execute([$id_sup]);
if($sujetsup->rowCount()>0){
    header('Location: index.php?message=errsup');
    exit;
}else{
    $sujetsupp=$pdo->exec("DELETE from sujets where id=$id_sup ");
    header('Location: index.php?message=sup');
    exit;
}