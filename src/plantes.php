<?php
function getAllPlantes($pdo , $felter = "" , $serch = "" ){
    $sql ="select p.*, c.nom as nom_de_categorie from plante p left join categorie c on p.categorie = c.id ";
    $condition =[];
    $prams =[];
    if ($felter !== ""){
      $condition[]= "c.id = ? ";
      $prams[]=$felter;
    }
    if ($serch !== ""){
        $condition[]= " p.nom like ? ";
        $prams[] = "%" . $serch .  "%";
    }
    if (count($condition) > 0 ){
        $sql .= " WHERE " . implode(" AND " , $condition);

    }
    $sql .= " order by p.nom";

   $query =$pdo->prepare($sql);
   $query->execute($prams);
   $plantes = $query->fetchAll();
   return $plantes;
}

function ajoutPlantes($pdo , $nom , $categorie ,  $prix , $stock , $seuil_alerte , $image_plant ){
   $query =$pdo->prepare("INSERT INTO plante (nom , categorie , prix , stock , seuil_alerte ,image_plant ) values(?, ? ,  ? , ? , ? ,?) ");
   $query->execute([$nom, $categorie , $prix , $stock , $seuil_alerte , $image_plant]);
}
function getplant($pdo , $id){
    $sql = "select p.*, c.nom as nom_de_categorie from plante p left join categorie c on p.categorie = c.id where p.id = ? ";
    $query =$pdo->prepare($sql);
    $query->execute(["$id"]);
    $plante =$query->fetch();
    return $plante;
}
function modifier ($pdo , $nom , $categorie ,  $prix , $stock , $seuil_alerte , $image_plant , $id ){
  $sql = " UPDATE plante set nom = ? , categorie = ?  , prix= ? , stock = ? , seuil_alerte = ? , image_plant =? where plante.id = ?    ";
     $query =$pdo->prepare($sql);
     $query->execute([$nom , $categorie ,  $prix , $stock , $seuil_alerte , $image_plant , $id]);
}
function deletePlante($pdo , $id){
    try {
    $sql = "DELETE FROM plante WHERE id = ? ";
    $query = $pdo->prepare($sql);
    $query->execute([$id]);
    return true;}
    catch(PDOException $e){
        return false;
    }
}
function critique($pdo){
    $sql ='SELECT p.* , c.nom as nom_categorie  FROM plante p join categorie c on p.categorie = c.id where  stock <= seuil_alerte';
    $query = $pdo->prepare($sql); 
    $query->execute();
    $query = $query->fetchAll();
    return $query;
}