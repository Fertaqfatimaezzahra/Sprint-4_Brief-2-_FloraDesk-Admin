<?php
 function get_plants($pdo){
    $sql = "SELECT p.*, c.nom AS nom_categorie
     FROM plante p INNER JOIN categorie c ON p.categorie = c.id ORDER BY p.nom;" ; 
     $query = $pdo->prepare($sql);
     $query->execute();
     return  $query->fetchAll();
 }