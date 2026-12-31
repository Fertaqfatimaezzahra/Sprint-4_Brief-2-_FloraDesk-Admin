<?php 
session_start();
require 'config.php'; 
require 'src/plantes.php';
require 'includes/header.php';
require 'src/categories.php';
require 'src/kpis.php';
$Especes = Especes($pdo);
$stockkpis =stock($pdo);
$valeurdestock = valeurStock($pdo);


$plantes =getAllPlantes($pdo , $_GET["category"] ?? "" , $_GET["search"] ?? "" );
$categories =getAllcategorie($pdo);
?>
<header class="mx-auto flex w-full max-w-6xl flex-col gap-4 border-b border-line-strong px-4 pt-6 pb-4 md:px-6 lg:flex-row lg:items-end">

    <!-- Logo -->
    <div>
      <h1 class="font-serif text-[2rem] leading-tight md:text-4xl">
        Flora<em class="text-leaf-700">Desk</em>
      </h1>
      <p class="text-xs tracking-widest text-ink-soft">Registre de la pépinière</p>
    </div>
     <!-- <button id="plusdes" > plus</button> -->

   

    <!-- Bouton ajouter -->
    <a  href ="ajouter.php" type="button" id="btn-add-plant"  class="btn btn-primary w-full lg:w-auto">
      <i class="ti ti-plus" aria-hidden="true"></i>
      Nouvelle plante
</a>
  </header>
    <main id="inventaire" class="mx-auto w-full max-w-6xl flex-1 px-4 pt-4 pb-8 md:px-6">

    <!-- Barre d'outils -->
      <form method="GET" action="index.php">
    <div class="mb-6 grid grid-cols-1 gap-3 md:grid-cols-[1fr_15rem]">

      <!-- ========== RECHERCHE ========== -->
      
      <div id="search-box" class="flex gap-7">
        <label class=" flex min-h-10 w-[80%] items-center gap-2 rounded-lg border border-line-strong bg-white px-3 focus-within:border-leaf-700 focus-within:ring-3 focus-within:ring-leaf-700/45">
          <span class="sr-only">Rechercher une plante</span>
          <i class="ti ti-search text-ink-muted" aria-hidden="true"></i>
          <input type="search" name="search" <?php if ( $_GET["search"] ) { echo 'value="' . $_GET["search"] .'"';} ?> " id="search-input" placeholder="Nom commun ou scientifique (Mentha…)" autocomplete="off"
                 class="min-w-0 flex-1 bg-transparent outline-none placeholder:text-ink-muted">
        </label>
         <button  id="btn-add-plant" class="btn btn-primary w-full lg:w-auto">
     Search
    </button>
      </div>



      <!-- ========== FILTRE ========== -->
      <div id="filter-box" class="min-w-0 md:col-span-2">
        <fieldset id="category-filter" class="relative flex min-w-0 gap-2 overflow-x-auto pb-1 md:flex-wrap md:overflow-visible">
          <legend class="sr-only">Filtrer par catégorie</legend>
         
          <label class="shrink-0">
            <input type="radio" name="category" value="" <?= $_GET["category"] ? "" : "checked"  ?> class="peer sr-only">
            <span class="inline-block cursor-pointer rounded-full border border-line-strong px-4 py-1 whitespace-nowrap transition hover:bg-leaf-50 peer-checked:border-ink peer-checked:bg-ink peer-checked:text-paper peer-focus-visible:ring-3 peer-focus-visible:ring-leaf-700/45">Toutes</span>
          </label>
           <?php foreach($categories as $categorie ): ?>
          <label class="shrink-0">
            <input type="radio" name="category" <?php if($_GET["category"] == $categorie["id"] )
                { 
                    echo "checked";
                    } ?> value="<?= htmlspecialchars($categorie["id"]) ?>" class="peer sr-only">
            <span class="inline-block cursor-pointer rounded-full border border-line-strong px-4 py-1 whitespace-nowrap transition hover:bg-leaf-50 peer-checked:border-ink peer-checked:bg-ink peer-checked:text-paper peer-focus-visible:ring-3 peer-focus-visible:ring-leaf-700/45"><?= htmlspecialchars($categorie["nom_de_categorie"]) ?></span>
          </label>
          <?php endforeach;?>
        </fieldset>
      </div>
    </div>
    
    
   
</form>

    <!-- ========== INVENTAIRE ========== -->
<?php if (isset($_SESSION['message'])): ?>
    <p class=" mb-4 flex items-center gap-2 rounded-lg border border-leaf-300 bg-leaf-50 px-4 py-3 text-sm font-medium text-leaf-800">
        <i class="ti ti-circle-check text-lg text-leaf-700" aria-hidden="true"></i>
        <?= htmlspecialchars($_SESSION['message']) ?>
    </p>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>
<?php if (isset ($_SESSION['messageDELET'])):?>
        <p class="animate-disparaitre mb-4 flex items-center gap-2 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
        <i class="ti ti-alert-circle text-lg text-red-700" aria-hidden="true"></i>
        <?= htmlspecialchars($_SESSION['messageDELET']) ?>
</p>
     <?php unset($_SESSION['messageDELET']); ?>
<?php endif; ?>
    <section aria-labelledby="inventory-title">

      <!-- Titre + compteur -->
      <div class="mb-3 flex items-baseline justify-between">
        <h2 id="inventory-title" class="font-serif text-xl">Inventaire</h2>
      </div>

      <!-- Grille -->
       
      <ul id="plant-grid" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        <?php foreach($plantes as $plant): ?> 
            <?php 
            $epuise = $plant['stock'] == 0;
            $critique = $plant['stock'] <= $plant["seuil_alerte"];
            $stock_normal = $plant["stock"] >= $plant["seuil_alerte"];
            if ($epuise) {
                $bg = "bg-gray-100";
            } elseif ($critique) {
                $bg = "bg-yellow-50";
            } else {
                $bg = "bg-white";
            }
            ?>

        <li>
  <article data-id="<?php echo htmlspecialchars($plant["id"]) ?>"
           class=" group/card relative flex h-full <?= $bg ?> flex-col rounded border  p-3 transition hover:-translate-y-0.5 hover:border-ink-soft
           <?= $epuise ? "is-sold-out border-dashed border-ink-muted " : "border-line-strong"  ?>

           ">
     
    <p class="absolute top-6  <?= $stock_normal ? "hidden" : "" ?> -right-1.5 z-10  rotate-8 border-2 border-ink bg-ink px-2 py-0.5 text-[0.6875rem] font-medium tracking-wider text-paper uppercase ">
      <?= $epuise ? "Épuisé" : "Critique" ?>
   
    </p>

    <div class="aspect-[4/3] overflow-hidden border border-dashed border-line-strong bg-leaf-50">
      <img src="<?php echo htmlspecialchars($plant["image_plant"]) ?>" alt="Menthe Poivrée" loading="lazy"
           class="size-full object-cover group-[.is-sold-out]/card:opacity-50 group-[.is-sold-out]/card:grayscale">
    </div>

    <div class="flex-1 pt-3 group-[.is-sold-out]/card:opacity-70">
      <p class="cat-label" data-category="Aromatique"><?php echo htmlspecialchars($plant["nom_de_categorie"]) ?></p>
      <h3 class="font-serif text-xl leading-snug"><?= htmlspecialchars($plant["nom"])?></h3>
      <p class="font-serif text-ink-soft italic">Mentha × piperita</p>
    </div>

    <div class="mt-3 flex items-center justify-between gap-2 border-t border-line pt-2">
      <p class="flex flex-wrap gap-x-3 gap-y-1 text-[0.8125rem] text-ink-soft tabular-nums">
        <span><i class="ti ti-sun" aria-hidden="true"></i> Mi-ombre</span>
        <span><i class="ti ti-droplet" aria-hidden="true"></i> Modéré</span>
        <span class="font-medium text-ink"><?php echo htmlspecialchars($plant['stock']) ?>  u.</span>
        <span class="text-ink-muted "><?php 
        $prixx = htmlspecialchars($plant["prix"]);
        echo number_format($prixx , 2 , "," , " ") ;
        ?> DH</span>
      </p>

      <div class="flex gap-1">
        <form method="GET" action="modifier.php">
            <input value="<?= htmlspecialchars($plant["id"])?>" hidden name="idmodefy" >
        <button  class="btn-icon" data-action="edit" data-id="1" aria-label="Modifier Menthe Poivrée">
          <i class="ti ti-edit" aria-hidden="true"></i>
        </button>
        </form>
          <form method="POST" action="delete.php" onsubmit="return confirm('Supprimer cette plante ?')">
              <input value="<?= htmlspecialchars($plant["id"])?>" hidden name="iddelet" >
        <button  class="btn-icon btn-icon-danger" data-action="delete" data-id="1" aria-label="Supprimer Menthe Poivrée">
          <i class="ti ti-trash" aria-hidden="true"></i>
        </button>
        </form>
      </div>
    </div>

  </article>
</li>
<?php endforeach; ?>

      </ul>
    </section>
  </main>
<?php
require 'includes/footer.php';
?>