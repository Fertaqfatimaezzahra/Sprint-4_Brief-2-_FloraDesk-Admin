<?php
require 'config.php';
require 'src/command.php';
require 'includes/header.php';
$id =$_GET['id'];
$details = detailscmd($pdo ,$id);
$commande =$details['commande'] ;
$total = $details["total"]["total"]; 
?>
<section class="mb-6 rounded-lg border border-line-strong bg-white p-5">
  <h2 class="mb-4 flex items-center gap-2 font-serif text-xl">
    <i class="ti ti-user text-leaf-700" aria-hidden="true"></i>
    <?= htmlspecialchars($commande[0]['nom']) ?>
  </h2>

  <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-3">
    <div>
      <dt class="text-xs tracking-wider text-ink-soft uppercase">Ville</dt>
      <dd class="mt-1 flex items-center gap-1">
        <i class="ti ti-map-pin text-ink-muted" aria-hidden="true"></i>
        <?= htmlspecialchars($commande[0]['ville']) ?>
      </dd>
    </div>
    <div>
      <dt class="text-xs tracking-wider text-ink-soft uppercase">Téléphone</dt>
      <dd class="mt-1 flex items-center gap-1 tabular-nums">
        <i class="ti ti-phone text-ink-muted" aria-hidden="true"></i>
        <?= htmlspecialchars($commande[0]['telephone']) ?>
      </dd>
    </div>
    <div>
      <dt class="text-xs tracking-wider text-ink-soft uppercase">Email</dt>
      <dd class="mt-1 flex items-center gap-1 break-all">
        <i class="ti ti-mail text-ink-muted" aria-hidden="true"></i>
        <?= htmlspecialchars($commande[0]['email']) ?>
      </dd>
    </div>
  </dl>
</section>
<div class="overflow-x-auto rounded-lg border border-line-strong bg-white ">
<table class="w-full text-left text-sm" >
       <thead class="bg-leaf-50 text-xs tracking-wider text-ink-soft uppercase" >
    <tr>

        <th class="px-4 py-3" > nom de plante </th>
        <th class="px-4 py-3" > Quantiti </th>
        <th class="px-4 py-3" > prix unitaires </th>
        <th class="px-4 py-3 " > sous-totaux </th>
    
</tr>
    </thead>
    <tbody class="divide-y divide-line" >
     <?php foreach($commande as $cmd): ?>
          <tr class="transition hover:bg-leaf-50/50" >
                     <td class="px-4 py-3"> <?= htmlspecialchars($cmd['plante_name']) ?> </td>
             <td class="px-4 py-3 font-medium tabular-nums" > <?= htmlspecialchars($cmd['quantite']) ?> </td>
            <td class="px-4 py-3 font-medium tabular-nums" > <?= htmlspecialchars($cmd['prix_unitaire']) ?> </td>
            <td class="px-4 py-3 font-medium tabular-nums" > <?= htmlspecialchars($cmd['sous_totaux']) ?> </td>
          </tr>
    <?php endforeach;?>
    </tbody>
 <tfoot class="border-t-2 border-line-strong bg-leaf-50">
    <tr>
        <td colspan="3" class="px-4 py-3 text-right text-xs font-medium tracking-wider text-ink-soft uppercase"> Totale </td>
        <td  class="px-4 py-3 text-right font-serif text-lg font-medium tabular-nums text-leaf-800"> <?= htmlspecialchars(number_format($total, 2, ',', ' '))?> DH</td>
     </tr>

</table>
     </div>