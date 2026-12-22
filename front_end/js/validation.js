export function regexvalidation(type,value){
   if(type === "nom"){
     const regixName = /^[A-Za-zÀ-ÖØ-öø-ÿ][A-Za-zÀ-ÖØ-öø-ÿ' -]{1,39}$/
    let nameresult = regixName.test(value);
    return nameresult;
   }

    if(type === "Scinetifique-nom"){
     const regixNameScientifique = /^[A-Za-zÀ-ÖØ-öø-ÿ][A-Za-zÀ-ÖØ-öø-ÿ' -]{1,39}$/
    let nameresult = regixNameScientifique.test(value);
    return nameresult;
   }

   if(type === "categorie"){
     if(value){
        return true ;
     }else{
        return false;
     }
   }
   if(type === "exposition"){
     if(value){
        return true ;
     }else{
        return false;
     }
   }

   if(type === "quantite"){
    const regixQNT = /^\d{1,9}$/
    let quantiteresult = regixQNT.test(value);
    return quantiteresult;
   }

   if(type === "prix"){
     const regixPrix = /^\d+([.,]\d{1,3})?$/
    let prixresult = regixPrix.test(value);
    return prixresult;
   }

    if(type === "image"){
        if(!value) {
            return true;
        }
     const regixUrl = /^https?:\/\/\S+\.(jpe?g|png|webp|gif|svg)$/i
    let urlresult = regixUrl.test(value);
    return urlresult;
   }
}


