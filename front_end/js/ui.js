 
export function affichageplants(grille,plants){
  grille.innerHTML = ""

  // Empty state : affiché quand il n'y a aucune plante à montrer
  const etatVide = document.querySelector("#etat-vide")
  if (plants.length === 0) {
    etatVide.classList.remove("hidden")
  } else {
    etatVide.classList.add("hidden")
  }
    plants.forEach(plant => {
        if((plant.quantity)===0){
            const article = document.createElement('article')
article.dataset.id = plant.id
article.classList.add("relative", "flex", "flex-col", "overflow-hidden", "rounded-2xl", "border", "border-dashed", "border-gray-300", "bg-white", "transition", "hover:-translate-y-1", "hover:shadow-lg")

const badge = document.createElement('span')
badge.classList.add("absolute", "right-3", "top-3", "rounded-full", "bg-forest", "px-3", "py-1", "text-xs", "text-white")
badge.textContent = "Épuisé"

const image = document.createElement('img')
image.src = plant.image
image.alt = plant.name
image.classList.add("h-48", "w-full", "object-cover", "opacity-50", "grayscale")

const cardBody = document.createElement('div')
cardBody.classList.add("p-5")

const category = document.createElement('p')
category.classList.add("category","text-xs", "text-gold", "opacity-70")
category.textContent = plant.category

const name = document.createElement('h3')
name.classList.add("font-serif", "text-xl", "text-forest", "opacity-70")
name.textContent = plant.name

const scientificName = document.createElement('p')
scientificName.classList.add("text-sm", "italic", "text-gray-500", "opacity-70")
scientificName.textContent = plant.scientificName

const cardStats = document.createElement('div')
cardStats.classList.add("mt-4", "flex", "justify-between", "text-sm")

const quantity = document.createElement('span')
quantity.classList.add("font-medium", "text-forest")
quantity.textContent = `${plant.quantity} en stock`

const price = document.createElement('span')
price.classList.add("text-gray-400", "line-through")
price.textContent = `${plant.price} DH`

cardStats.append(quantity, price)

const cardActions = document.createElement('div')
cardActions.classList.add("mt-4", "flex", "gap-2")

const btnEdit = document.createElement('button')
btnEdit.type = "button"
btnEdit.dataset.action = "edit"
btnEdit.id= plant.id
btnEdit.classList.add("flex-1", "rounded-full", "border", "border-sand", "py-1.5", "text-center", "text-sm", "hover:bg-sage")
const editIcon = document.createElement('i')
editIcon.classList.add("ti", "ti-pencil")
btnEdit.append(editIcon, " Modifier")

const btnDelete = document.createElement('button')
btnDelete.type = "button"
btnDelete.dataset.action = "delete"
btnDelete.id = plant.id
btnDelete.setAttribute("aria-label", "Supprimer")
btnDelete.classList.add("rounded-full", "border", "border-sand", "px-3", "py-1.5", "text-sm", "text-clay", "hover:bg-red-50")
const deleteIcon = document.createElement('i')
deleteIcon.classList.add("ti", "ti-trash")
btnDelete.append(deleteIcon)

cardActions.append(btnEdit, btnDelete)
cardBody.append(category, name, scientificName, cardStats, cardActions)
article.append(image, cardBody, badge)

grille.append(article)

        }else if(plant.quantity<=5){
    const critique = true
         const article = document.createElement('article')
  article.dataset.id = plant.id
  article.classList.add("card","relative", "flex", "flex-col", "overflow-hidden", "rounded-2xl", "border", "bg-white", "transition", "hover:-translate-y-1", "hover:shadow-lg")
  article.classList.add(critique ? "border-red-200" : "border-sand")

  const badge = document.createElement('span')
  badge.classList.add("absolute", "right-3", "top-3", "rounded-full", "bg-clay", "px-3", "py-1", "text-xs", "text-white")
  badge.textContent = "Stock critique"

  const image = document.createElement('img')
  image.src = plant.image
  image.alt = plant.name
  image.classList.add("h-48", "w-full", "object-cover")

  const cardBody = document.createElement('div')
  cardBody.classList.add("p-5")

  const category = document.createElement('p')
  category.classList.add("category","text-xs", "text-gold")
  category.textContent = plant.category

  const name = document.createElement('h3')
  name.classList.add("font-serif", "text-xl", "text-forest")
  name.textContent = plant.name

  const scientificName = document.createElement('p')
  scientificName.classList.add("text-sm", "italic", "text-gray-500")
  scientificName.textContent = plant.scientificName

  const cardStats = document.createElement('div')
  cardStats.classList.add("mt-4", "flex", "justify-between", "text-sm")

  const quantity = document.createElement('span')
  quantity.classList.add(critique ? "text-clay" : "text-gray-500")
  quantity.textContent = `${plant.quantity} en stock`

  const price = document.createElement('strong')
  price.textContent = `${plant.price} DH`

  cardStats.append(quantity, price)

  const cardActions = document.createElement('div')
  cardActions.classList.add("mt-4", "flex", "gap-2")

  const btnEdit = document.createElement('button')
  btnEdit.type = "button"
  btnEdit.dataset.action = "edit"
  btnEdit.id= plant.id
  btnEdit.classList.add("flex-1", "rounded-full", "border", "border-sand", "py-1.5", "text-center", "text-sm", "hover:bg-sage")
  const editIcon = document.createElement('i')
  editIcon.classList.add("ti", "ti-pencil")
  btnEdit.append(editIcon, " Modifier")

  const btnDelete = document.createElement('button')
  btnDelete.type = "button"
  btnDelete.dataset.action = "delete"
  btnDelete.id = plant.id
  btnDelete.setAttribute("aria-label", "Supprimer")
  btnDelete.classList.add("rounded-full", "border", "border-sand", "px-3", "py-1.5", "text-sm", "text-clay", "hover:bg-red-50")
  const deleteIcon = document.createElement('i')
  deleteIcon.classList.add("ti", "ti-trash")
  btnDelete.append(deleteIcon)

  cardActions.append(btnEdit, btnDelete)
  cardBody.append(category, name, scientificName, cardStats, cardActions)
  article.append(image, cardBody)
  if (critique) article.append(badge)

  grille.append(article)

    }else{
const article = document.createElement('article')
article.dataset.id = plant.id
article.classList.add("card","relative", "flex", "flex-col", "overflow-hidden", "rounded-2xl", "border", "border-sand", "bg-white", "transition", "hover:-translate-y-1", "hover:shadow-lg")

const image = document.createElement('img')
image.src = plant.image
image.alt = plant.name
image.classList.add("h-48", "w-full", "object-cover")

const cardBody = document.createElement('div')
cardBody.classList.add("p-5")

const category = document.createElement('p')
category.classList.add("category","text-xs", "text-gold")
category.textContent = plant.category

const name = document.createElement('h3')
name.classList.add("font-serif", "text-xl", "text-forest")
name.textContent = plant.name

const scientificName = document.createElement('p')
scientificName.classList.add("text-sm", "italic", "text-gray-500")
scientificName.textContent = plant.scientificName

const cardStats = document.createElement('div')
cardStats.classList.add("mt-4", "flex", "justify-between", "text-sm")

const quantity = document.createElement('span')
quantity.classList.add("text-gray-500")
quantity.textContent = `${plant.quantity} en stock`

const price = document.createElement('strong')
price.textContent = `${plant.price} DH`

cardStats.append(quantity, price)

const cardActions = document.createElement('div')
cardActions.classList.add("mt-4", "flex", "gap-2")

const btnEdit = document.createElement('button')
btnEdit.type = "button"
btnEdit.dataset.action = "edit"
 btnEdit.id= plant.id
btnEdit.classList.add("flex-1", "rounded-full", "border", "border-sand", "py-1.5", "text-center", "text-sm", "hover:bg-sage")
const editIcon = document.createElement('i')
editIcon.classList.add("ti", "ti-pencil")
btnEdit.append(editIcon, " Modifier")

const btnDelete = document.createElement('button')
btnDelete.type = "button"
btnDelete.dataset.action = "delete"
btnDelete.id = plant.id
btnDelete.setAttribute("aria-label", "Supprimer")
btnDelete.classList.add("rounded-full", "border", "border-sand", "px-3", "py-1.5", "text-sm", "text-clay", "hover:bg-red-50")
const deleteIcon = document.createElement('i')
deleteIcon.classList.add("ti", "ti-trash")
btnDelete.append(deleteIcon)

cardActions.append(btnEdit, btnDelete)
cardBody.append(category, name, scientificName, cardStats, cardActions)
article.append(image, cardBody)

grille.append(article)

    }
  });
}


// Afficher un message d'erreur à la place des cartes
export function showError(message,grille) {

  grille.innerHTML = `
    <p class="col-span-full rounded-2xl bg-red-50 p-6 text-center text-clay">
      <i class="ti ti-alert-circle"></i> ${message}
    </p>`;
}



//////KPI 
export async function showKPI(species,stock,chiffre,objetKPI){
  species.textContent = objetKPI.NombreSpecies;
  stock.textContent = objetKPI. nombreQuantity;
  chiffre.textContent = objetKPI.chiffreAffaire;

}



//////affiache meteo

export async function showMeteo(temp,wind,winter,objet){
  temp.textContent = objet.temperature
  wind.textContent = objet.wind
  winter.textContent = objet.precipitation

}


/////::affichage conseil


export async function showConseil(objet , dom ){
  if (objet.precipitation > 0) {
        dom.textContent = "Pluie prévue : suspendre l'arrosage extérieur ."
    } else if (objet.temperature >= 30) {
        dom.textContent = "    Forte chaleur : arroser tôt le matin ou le soir ."
    } else if (objet.temperature <= 5) {
    
        dom.textContent = "Risque de gel : rentrer ou protéger les plantes sensibles"
    } else if (objet.wind >= 40) {
       
        dom.textContent = "Vent fort : abriter les jeunes plants et les pots légers."
    } else {
  
        dom.textContent = "Conditions favorables : arrosage habituel."
    }
}