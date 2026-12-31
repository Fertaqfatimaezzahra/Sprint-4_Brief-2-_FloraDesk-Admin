<?php 
session_start();

require'config.php' ;
require 'src/categories.php';
require 'src/plantes.php';
require 'validation.php';
$categories =getAllcategorie($pdo);


?>
<?php 

    if ( $_SERVER['REQUEST_METHOD'] === 'POST' ){
        $idm = $_POST['idm']; 
        $name = trim($_POST["name"]);
       $categorie = trim($_POST["category"]);
       $stock = trim($_POST["stock"]);
       $prix = trim( $_POST["price"]);
       $seuil_alerte = trim($_POST["seuil_alerte"]);
       if ($_POST["image"] === ""){
        $image = "https://placehold.co/600x450/eaf3de/3b6d11/png?text=Aucune+image";
       } else {
        $image = trim($_POST["image"]);
       }
      $checker = [
        'nom' =>   $name ,
        'categorei' => $categorie ,
        "stock" => $stock,
        "prix" => $prix ,
        "seuil" => $seuil_alerte ,
        "image" =>  $image ,
      ];
     $errors = validerPlante($checker);
       if (count($errors) === 0){
       modifier($pdo , $name , $categorie ,  $prix , $stock , $seuil_alerte ,$image , $idm  );
       $_SESSION['message'] = "Plante modifier avec succès.  ";
       header('Location: index.php');
       exit ;
       }
      
    
    }
     require 'includes/header.php';
     ?>
     <?php 
     if ($_GET['idmodefy']){
      $plante =  getplant($pdo ,$_GET['idmodefy'] );
     }

       
     ?>
    


 <form id="plant-form" method="POST" action="modifier.php?idmodefy=<?= htmlspecialchars($_GET['idmodefy']) ?>" novalidate class="flex flex-col gap-3 px-10 py-20 gap-10 w-[40%] ">
     
      <!-- Titre + fermer -->
      <div class="mb-1 flex items-center justify-between">
        <h2 id="plant-dialog-title" class="font-serif text-[1.375rem]">Nouvelle plante</h2>
      </div>
    <input name="idm" value="<?= htmlspecialchars($plante["id"] ?? "")  ?>" hidden >
      <!-- name -->
      <div class="form-field flex flex-col gap-1">
        <label for="plant-name" class="form-label">Nom commun <span class="text-danger" aria-hidden="true">*</span></label>
        <input type="text" value ="<?php echo htmlspecialchars($plante["nom"]  ?? "") ?>" id="plant-name" name="name" required aria-describedby="plant-name-error" placeholder="Romarin" class="form-input">
        <p id="plant-name-error" class="form-error"><?=$errors["nom"] ?? "" ?></p>
      
      </div>

      <!-- category -->
      <div class="form-field flex flex-col gap-1">
        <label for="plant-category" class="form-label">Catégorie <span class="text-danger" aria-hidden="true">*</span></label>
        <select id="plant-category" name="category" required aria-describedby="plant-category-error" class="form-input">
          <option value="">Choisir…</option>
          <?php foreach($categories as $categorie): ?> 
          <option <?php if ($plante["nom_de_categorie"] ===  $categorie['nom_de_categorie'] ){
            echo "selected";
          } ?> value="<?= htmlspecialchars($categorie["id"]) ?>"> <?= htmlspecialchars($categorie['nom_de_categorie'])?></option>
          <?php endforeach ;?>
        </select>
        <p id="plant-category-error" class="form-error"><?=$errors["categorei"] ?? "" ?> </p>
      </div>



      <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <!-- quantity -->
        <div class="form-field flex flex-col gap-1">
          <label for="plant-qty" class="form-label">Stocke <span class="text-danger" aria-hidden="true">*</span></label>
          <input type="text" value ="<?= htmlspecialchars($plante["stock"] ?? "" )  ?> " inputmode="numeric" id="plant-qty" name="stock" required aria-describedby="plant-qty-error" placeholder="20" class="form-input">
          <p id="plant-qty-error" class="form-error"><?=$errors["stock"] ?? "" ?></p>
        </div>

        <!-- price -->
        <div class="form-field flex flex-col gap-1">
          <label for="plant-price" class="form-label">Prix unitaire (DH) <span class="text-danger" aria-hidden="true">*</span></label>
          <input type="text" value ="<?= htmlspecialchars($plante["prix"] ?? "" )  ?>" inputmode="decimal" id="plant-price" name="price" required aria-describedby="plant-price-error" placeholder="35.50" class="form-input">
          <p id="plant-price-error" class="form-error"><?= $errors["prix"] ?? "" ?></p>
        </div> 
        <!-- seuil alerte -->
         <div class="form-field flex flex-col gap-1">
          <label for="plant-price" class="form-label">seuil alerte <span class="text-danger" aria-hidden="true">*</span></label>
          <input type="text" value ="<?= htmlspecialchars($plante["seuil_alerte"]  ?? "" ) ?> " inputmode="decimal" id="plant-price" name="seuil_alerte" required aria-describedby="plant-price-error" placeholder="5" class="form-input">
          <p id="plant-price-error" class="form-error"><?= $errors["seuil"] ?? "" ?></p>
        </div>
      </div>

      <!-- image -->
      <div class="form-field flex flex-col gap-1">
        <label for="plant-image" class="form-label">URL de l'image <span class="text-ink-muted">(optionnel)</span></label>
        <input type="url" value ="<?= htmlspecialchars($plante["image_plant"] ?? "" )  ?> " id="plant-image" name="image" aria-describedby="plant-image-error" placeholder="https://exemple.com/romarin.jpg" class="form-input">
        <p id="plant-image-error" class="form-error"><?=$errors["image"] ?? "" ?></p>
      </div>

      <p class="text-xs text-ink-muted"><span aria-hidden="true">*</span> Champs obligatoires</p>

      <!-- Boutons -->
      <div class="mt-3 flex justify-end gap-2">
        <button type="submit" data-id="submit-plant"  id="submitBtn" class="btn btn-primary ">Enregistrer</button>
      </div>
    </form>
    





<?php