
import { getplants , uploadPlant, getPlantById, updateplant , CheckNameUsed, deletePlant, getmeteo} from './api.js';
import { affichageplants,showConseil,showError, showKPI, showMeteo , } from './ui.js';
import { regexvalidation } from './validation.js';

let plants = [];
const grid = document.querySelector("#grille-plantes");
const form = document.querySelector("#form-plante");
const btnSumbit = document.querySelector("#submit");
const btnajouter = document.querySelector("#btn-ajouter")
const dialogue = document.querySelector("#modal-plante")
const btnFermer = document.querySelector("#btn-fermer")
const btnAnnulerform = document.querySelector("#annuler")


const inputName = document.querySelector("#nom");
const inputCategorie = document.querySelector("#categorie");
const inputExposition = document.querySelector("#exposition");
const inputPrix = document.querySelector("#prix");
const inputQuantite = document.querySelector("#quantite");
const inputImage = document.querySelector("#image");
const dialogueDelete = document.querySelector("#dialog-confirmation")
const inputscientiname = document.querySelector("#Scinetifique-nom")


const filter = document.querySelector("#filtre-categorie")
const sort = document.querySelector("#tri")
const search = document.querySelector("#recherche")

const referene = document.querySelector("#kpi-references")
const quantite = document.querySelector("#kpi-quantite")
const chiffre = document.querySelector("#kpi-valeur")

const temperature = document.querySelector("#temp")
const wind = document.querySelector("#wind")
const winter = document.querySelector("#winter")
const formmeteo = document.querySelector("#form-meteo")
const errormeteomess = document.querySelector("#meteo-erreur")

const conseil = document.querySelector("#meteo-conseil")


try{
   plants = await getplants("plants?_sort=name&_order=asc");
}catch{
   showError("plant introvable",grid)
  
}
affichageplants(grid,plants)
calculeKPIs()
////////bach t afficher mdina safi mne lwl 
try{
         const resultmeteo = await getmeteo("safi")
          
         showMeteo(temperature,wind,winter,resultmeteo)
            showConseil(resultmeteo,conseil)
      
      }
      catch{
         errormeteomess.hidden = false 
      }


      ///////////////affichage dialogUe

 btnajouter.addEventListener("click" ,() =>{
   btnSumbit.dataset.submit = "submit"
   
     dialogue.showModal()
 } )

  btnFermer.addEventListener("click" , ()=>{
   
     dialogue.close()
     form.reset()
     
 } )
  btnAnnulerform.addEventListener("click" , () =>{
   
     dialogue.close()
     form.reset()
     
 } )



//=================
//    check regex and active submit
//================

form.addEventListener("input" , async event => {
   const type = event.target.id 
   const value = event.target.value
const messageError = document.querySelector(`#erreur-${type}`)
const messageErrorExisist = document.querySelector("#erreur-nomExist")

const CHECK = regexvalidation(type,value.trim())
if(CHECK === false){
  messageError.classList.remove("hidden") ; 
}else{
  messageError.classList.add("hidden") ; 
   
}
if( type === "nom" && btnSumbit.dataset.action === "submit"){
  

 if(await CheckNameUsed(value)){

  messageErrorExisist.classList.add("hidden") 

  btnSumbit.disabled = false
 
}else{
  messageErrorExisist.classList.remove("hidden") 
  btnSumbit.disabled = true 
  return ; //kankhorjo mne function bach maykmlch submit
}
}

let finalchecker = false;

const list = ["nom","quantite","exposition","prix","categorie","Scinetifique-nom"]
for(let inputtype of list){
const input = document.querySelector(`#${inputtype}`).value; // hadi fiha value dial type jdid 7it loop kador odik value lwla fiha value 9dima
 const checkinput = regexvalidation(inputtype, input )
 if(checkinput===true){
   finalchecker=true;
 }else{
   finalchecker = false;
   break;
 }
}

if(finalchecker===true){
  btnSumbit.disabled = false
}else{
   btnSumbit.disabled = true
}
}) 





/////////////////////////////form submit  ajoute

let plantId = ""


form.addEventListener("submit",async event => {
  
    event.preventDefault();
    if(btnSumbit.dataset.submit ==="submit"){
      
    const plantinfo = {
id: `plt-${Date.now()}`,
name: form.querySelector("#nom").value,
scientificName: form.querySelector("#Scinetifique-nom").value,
category: form.querySelector("#categorie").value,
exposition:  form.querySelector("#exposition").value,
watering: "",
quantity:  Number(form.querySelector("#quantite").value),
price: Number(form.querySelector("#prix").value),
image:  form.querySelector("#image").value  || "https://placehold.co/600x400/EEF3EF/1F3B2D/png?text=Image+indisponible&font=playfair-display"
 }

try{
  await uploadPlant(plantinfo)

}catch{
    showError("load failed", grid);
}

 dialogue.close()

try{
   plants = await getplants("plants");
}catch{
   showError("plant introvable",grid)
  
}

//////////Modifie function
 }else if(btnSumbit.dataset.submit === "edit" ){
  
   const plantinfoModifier = {
   id: `${plantId}`,
name: form.querySelector("#nom").value,
scientificName:  form.querySelector("#Scinetifique-nom").value ,
category: form.querySelector("#categorie").value,
exposition:  form.querySelector("#exposition").value,
watering: "",
quantity:  Number(form.querySelector("#quantite").value),
price: Number(form.querySelector("#prix").value),
image:  form.querySelector("#image").value  || "https://placehold.co/600x400/EEF3EF/1F3B2D/png?text=Image+indisponible&font=playfair-display"

   }

   try{
  await updateplant(plantinfoModifier, plantId)

}catch{
    showError("load failed", grid);
}
 dialogue.close()
try{
   plants = await getplants("plants");
}catch{
   showError("plant introvable",grid)
  
}
 }

affichageplants(grid,plants)
calculeKPIs()

})


/////////dialugue modifier


grid.addEventListener("click", async event => {
   const eventTarget = event.target.closest('[data-action="edit"]')
  
  if(!eventTarget){
   return ; 
  }

  dialogue.showModal();
  plantId = eventTarget.id
   const plant = await  getPlantById(plantId);
  
       inputName.value = plant.name;
       inputCategorie.value = plant.category;
       inputscientiname.value = plant.scientificName
       inputExposition.value = plant.exposition;
       inputPrix.value = plant.price;
       inputQuantite.value = plant.quantity;
       inputImage.value = plant.image;
   
    btnSumbit.dataset.submit = "edit"

})

////// delete 

   let deleteId = ""
    const btnDelete = document.querySelector("#btn-confirmer-suppression");
    const btnAnnuler = document.querySelector("#btn-annuler-suppression");
grid.addEventListener("click", async event =>{
    const deleteEvent = event.target.closest('[data-action="delete"]') ;
    if(!deleteEvent){
      return;
    }
    deleteId = deleteEvent.id
     dialogueDelete.showModal();
   })
     
 btnDelete.addEventListener("click" ,async ()=>{
    try{
  await deletePlant(deleteId)

}catch{
    showError("delete failed", grid);
}
 dialogueDelete.close();
try{
   plants = await getplants("plants");
}catch{
   showError("plant introvable",grid)
}
affichageplants(grid,plants)
calculeKPIs()
   
  })

btnAnnuler.addEventListener("click",async () => {
 dialogueDelete.close();
 
})




/////////////////////////
/// fonction de filtrage && seardch && sort
///////////////



async function allInOne(filter,input="",sort=""){
 try{
  if(filter === "tous"){
   plants = await getplants(`plants?q=${input}&${sort}`)
  }else{
   plants = await getplants(`plants?category=${filter}&q=${input}&${sort}`)
  }
}
  catch{
   showError("plant introvable",grid)
  }
}


///
filter.addEventListener("change",async () => {
   await allInOne(filter.value,search.value.toLowerCase().trim(),sort.value)
affichageplants(grid,plants)

})

///////
 sort.addEventListener("change", async ()=>{
    await allInOne(filter.value,search.value.toLowerCase().trim(),sort.value)
  affichageplants(grid,plants)
 })

 ///////

 search.addEventListener("input", async event =>{
     const eventvalue = event.target.value.toLowerCase().trim() ; 
      await allInOne(filter.value,eventvalue,sort.value)
      affichageplants(grid,plants)
 })



 ///////kpi

async function calculeKPIs(){
    const originData = await getplants("plants");
    const  NombreSpecies  =  originData.filter(e=> e.quantity > 0)
    const nombreQuantity = NombreSpecies.reduce((Some,plant)=> Some+plant.quantity,0)
   
    const chiffreAffaire = NombreSpecies.reduce((some,plant)=> some + (plant.quantity*plant.price),0)
const objetKPI = {
        NombreSpecies  :NombreSpecies.length ,
        nombreQuantity :nombreQuantity,
        chiffreAffaire :chiffreAffaire
 }
 showKPI(referene,quantite,chiffre,objetKPI)
}

///////////// meteo dial search bi ktaba

formmeteo.addEventListener("submit",  async event =>{
     event.preventDefault();
     errormeteomess.hidden = true
      const input = document.querySelector("#recherche-ville").value.trim().toLowerCase()

      try{
         const resultmeteo = await getmeteo(input)
           showMeteo(temperature,wind,winter,resultmeteo)
            showConseil(resultmeteo,conseil)
              document.querySelector("#ville").value = ""
      }
      catch{
         errormeteomess.hidden = false 
      }

     
})

/////////////// dial meteo bi select
formmeteo.addEventListener("change",  async event =>{
     errormeteomess.hidden = true
      const cityevent = event.target.closest("#ville")

      if(!cityevent){
         return
      }
      const city = cityevent.value.trim().toLowerCase()
    

      try{
         const resultmeteo = await getmeteo(city)
         showMeteo(temperature,wind,winter,resultmeteo)

          showConseil(resultmeteo,conseil)
            document.querySelector("#recherche-ville").value = ""
      
      }
      catch{
         errormeteomess.hidden = false 
      }

      
})



function quantite (){
  const plants = getplants("plants")
  const max = plants[0]
  plants.forEach(e => {
   if( e.quantity > max.quantity){
      max = e
   }
  });
return max.name
}