<?php 
function  validerPlante($data ){
    $errors =[];
    if ($data["nom"] ===""){
        $errors["nom"] = "Le nom est obligatoire.";
    } elseif(!preg_match('/^[\p{L} \'-]+$/u', $data["nom"])) {
        $errors["nom"] = "Le nom doit contenir uniquement des lettres.";
        
    }
    if ($data["categorei"]=== ""){
        $errors["categorei"] = "Le categorei est obligatoire.";
    }
    if ($data["Stock"] === ""){
       $errors["stock"] = "Le stock est obligatoire.";
    } elseif (!preg_match('/^\d+$/' , $data['stock'])){
        $errors["stock"] = "Le stock doit être un nombre entier positif ou nul.";
    }
    if ($data["prix"] === ""){
        $errors["prix"]= "Le prix est obligatoire.";
    } elseif ($data["prix"]<= 0){
        $errors["prix"] = "Le prix doit être supérieur à 0.";
    } elseif (!preg_match('/^\d+([.]\d{1,2})?$/' , $data["prix"])){
       $errors["prix"]= "Le prix doit être un nombre avec au maximum 2 chiffres après la virgule.";
    }
    if ($data["seuil"] === ""){
        $errors["seuil"]= "Le seuil alerte est obligatoire.";
    } elseif (!preg_match('/^\d+$/' , $data['seuil'])){
        $errors["seuil"] ="Le  seuil alerte doit être un nombre entier positif ou nul.";
    } 
    if (!preg_match('/^https?:\/\/\S+$/' , $data["image"])){
        $errors["image"]= "L'URL de l'image doit commencer par http:// ou https://.";
    }
    return $errors;
}