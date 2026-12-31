<?php
require 'includes/header.php';
require 'src/kpis.php';
require 'src/plantes.php';
require 'config.php';

$Especes = Especes($pdo);
$stockkpis =stock($pdo);
$valeurdestock = valeurStock($pdo);
$critique = critique($pdo);





?>



<header class="mx-auto flex w-full max-w-6xl flex-col gap-4 border-b border-line-strong px-4 pt-6 pb-4 md:px-6 lg:flex-row lg:items-end py-10">

    <!-- Logo -->
    <div>
      <h1 class="font-serif text-[2rem] leading-tight md:text-4xl">
        Flora<em class="text-leaf-700">Desk</em>
      </h1>
      <p class="text-xs tracking-widest text-ink-soft">Registre de la pépinière</p>
    </div>
     <!-- <button id="plusdes" > plus</button> -->

    <!-- KPIs -->
    <dl aria-live="polite" class="grid grid-cols-3 gap-3 lg:ml-auto lg:flex lg:gap-8">
      
      <div class="flex flex-col-reverse">
        <dt class="text-xs text-ink-soft">Espèces</dt>
        <dd id="kpi-references" class="font-serif text-[1.375rem] leading-tight tabular-nums lg:text-[1.625rem]"> <?=htmlspecialchars(number_format( $Especes["especes"] , 0 , "," , " "))?></dd>
      </div>
      <div class="flex flex-col-reverse">
        <dt class="text-xs text-ink-soft">Unités en stock</dt>
        <dd id="kpi-quantity" class="font-serif text-[1.375rem] leading-tight tabular-nums lg:text-[1.625rem]"><?= htmlspecialchars(number_format( $stockkpis['stock'] , 0 , "," , " "))?></dd>
      </div>
      <div class="flex flex-col-reverse">
        <dt class="text-xs text-ink-soft">Valeur du stock</dt>
        <dd class="font-serif text-[1.375rem] leading-tight tabular-nums lg:text-[1.625rem]">
          <span id="kpi-value"><?=htmlspecialchars(number_format( $valeurdestock['valeurdestock'] , 2,",", " "))?></span>
          <abbr title="Dirhams" class="text-[0.8em] no-underline">DH</abbr>
        </dd>
      </div>
    </dl>

   
  </header>

  <div class="overflow-x-auto rounded-lg border border-line-strong bg-white ">
<table class="w-full text-left text-sm" >
    <thead class="bg-leaf-50 text-xs tracking-wider text-ink-soft uppercase" >
    <tr>
        <th class="px-4 py-3" > plante id </th>
        <th class="px-4 py-3" > nom de plante </th>
        <th class="px-4 py-3" > categorie </th>
        <th class="px-4 py-3" >  prix </th>
        <th class="px-4 py-3" > stock </th>
        <th class="px-4 py-3 " > seuil alerte  </th>
        
</tr>
    </thead>
    <tbody class="divide-y divide-line" >
        <?php foreach($critique as $plant): ?>
         <tr class="transition hover:bg-leaf-50/50" >
            <td class="px-4 py-3 font-medium tabular-nums" > <?= htmlspecialchars($plant['id']) ?> </td>
            <td class="px-4 py-3"> <?= htmlspecialchars($plant['nom']) ?> </td>
            <td class="px-4 py-3 "> <?= htmlspecialchars($plant['nom_categorie']) ?> </td>
            <td class="px-4 py-3 tabular-nums text-ink-soft"> <?= htmlspecialchars($plant['prix']) ?> </td>
            <td  class="px-4 py-3 tabular-nums text-ink-soft" >  <?= htmlspecialchars($plant['stock']) ?> </td>
          <td class="px-4 py-3 tabular-nums text-ink-soft" > <?= htmlspecialchars($plant['seuil_alerte']) ?> </td>
        </tr>
        <?php endforeach; ?>
        </tbody>

</table>
</div>