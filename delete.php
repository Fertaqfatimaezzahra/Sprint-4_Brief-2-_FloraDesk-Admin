<?php
session_start();
require 'config.php';
require 'src/plantes.php';
$iddelet = $_POST['iddelet'];
 $ifDelet = deletePlante($pdo ,$iddelet );
 if($ifDelet){
$_SESSION['message'] = "Plante delete avec succès.  ";
 } else {
    $_SESSION['messageDELET'] =  "Impossible de supprimer cette plante : elle a déjà été commandée.";
 }
header('Location: index.php');
exit;