const PLANTS_URL = ' http://localhost:3000/';
import { keymeteo} from "./keys.js"
export async function request(methode,route,body=null){
  const option ={
    method : methode ,
    headers: {
      "Content-type" : "application/json"
    }
  }

  if(body!== null){
    option.body =  JSON.stringify(body)
  }
  const response = await fetch(`${PLANTS_URL}${route}`,option)
  if(!response.ok){
    throw new Error(` connexion failed : ${response.status}`)
  }
  if(methode === "DELETE"){
    return null ;
  }
  return response.json();
}

//// katjib tous les plants fi route 
export async function getplants(route){
  const data = await request("GET",route);
  return data ;
} 


////kan3TIWHA ID KATJIB LINA DATA MNE API

export async function getPlantById(id){
const plantobjet = await request("GET",`plants/${id}`);
return plantobjet;

}


////////dial ajoute
export async function uploadPlant(body) {
  await request("POST","plants",body)
  
}


////dial modifier
export async function updateplant(body,id) {
  await request("PUT",`plants/${id}`,body)
  
}


export async function CheckNameUsed(name){
  const data = await getplants("plants");
   for(let plant of data){
       if(plant.name === name){
         return false ;  
       }
   }
  return  true;

}


export async function deletePlant(id) {
  await request("DELETE",`plants/${id}`)
}





//////// fonction to get the city first 
export async function getcity(input){
  const response = await  fetch (`https://www.meteosource.com/api/v1/free/find_places?text=${input}&key=${keymeteo}`)
    
   if(!response.ok){
    throw new Error("ville introvable")
   }
   return response.json();
}



/////////this is a fonction to get the meteo of the city selected

export async function getmeteo(input){
  const citysearched = await getcity(input)
  
 const response = await fetch(`https://www.meteosource.com/api/v1/free/point?place_id=${citysearched[0].place_id}&sections=current&units=ca&key=${keymeteo}`) 
 if(!response.ok){
    throw new Error("failed to get the weather")
   }
   const data =   await response.json()
   
return {
  temperature : data.current.temperature,
  wind : data.current.wind.speed,
  precipitation : data.current.precipitation.total

};
}