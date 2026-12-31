<?php
function getAllComand ($pdo){
    $sql= "SELECT cmd.id, c.nom , cmd.date_commande , cmd.status_commande  , SUM(quantite*prix_unitaire) as total  
    from commande cmd join  plante_commande pc
     on pc.commande_id = cmd.id  
     join client c 
     on cmd.client_id = c.id
     group by   cmd.id 
     order by  cmd.date_commande desc";
     $query =$pdo->prepare($sql);
     $query->execute();
     $commande = $query->fetchAll();
     return $commande;
}
function detailscmd ($pdo , $id){
    $sql="SELECT p.nom as plante_name , pc.quantite , pc.prix_unitaire , (pc.quantite* pc.prix_unitaire) as sous_totaux  , c.*
    from plante p join plante_commande pc 
    on p.id = pc.plante_id join commande cmd on cmd.id = pc.commande_id join client c on c.id = cmd.client_id 
     where pc.commande_id = ?";
    $query = $pdo->prepare($sql);
    $query->execute([$id]);
    $commande = $query->fetchAll();
    $sqltotal="SELECT commande_id , SUM(quantite*prix_unitaire) as total from plante_commande where commande_id = ? group by commande_id  ";
    $queryTotal = $pdo->prepare($sqltotal);
     $queryTotal->execute([$id]);
     $total = $queryTotal->fetch();
     $data=[];
     $data['commande'] = $commande;
     $data['total']=$total;


    return $data;
}