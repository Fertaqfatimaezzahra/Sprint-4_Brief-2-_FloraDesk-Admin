<?php
function Especes ($pdo){
    $sql='SELECT count(id) as especes from plante';
    $query = $pdo->prepare($sql); 
    $query->execute();
    $query = $query->fetch();
    return $query;
}
function stock($pdo){
    $sql= 'SELECT SUM(stock) AS stock from plante';
    $query = $pdo->prepare($sql); 
    $query->execute();
    $query = $query->fetch();
    return $query;
}
function valeurStock ($pdo){
    $sql = 'SELECT sum(pc.quantite*pc.prix_unitaire) as valeurdestock from plante_commande pc join commande cmd on pc.commande_id = cmd.id where cmd.status_commande = "livree"  ';
    $query = $pdo->prepare($sql); 
    $query->execute();
    $query = $query->fetch();
    return $query;
}