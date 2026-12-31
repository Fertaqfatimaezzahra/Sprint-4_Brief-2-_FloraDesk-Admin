<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="FloraDesk : gestion de l'inventaire et météo de la pépinière.">
  <title>FloraDesk · Registre de la pépinière</title>

  <!-- Polices -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;1,9..144,400&family=Inter:wght@400;500&display=swap" rel="stylesheet">

  <!-- Icônes -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">

  <!-- CSS -->
  <link rel="stylesheet" href="/css/output.css">
</head>

<body class="flex min-h-screen flex-col">

  <!-- Lien d'évitement -->
  <a href="#inventaire"
     class="sr-only rounded-lg bg-leaf-800 px-4 py-2 text-white focus:not-sr-only focus:absolute focus:top-2 focus:left-4 focus:z-50">
    Aller à l'inventaire
  </a>


  <nav aria-label="Navigation principale" class="bg-leaf-900 text-[0.8125rem] text-leaf-200">
  <div class="mx-auto flex max-w-6xl items-center gap-2 px-4 py-3 md:px-6">
    <a href="/dashboard.php" class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 hover:bg-leaf-800 hover:text-leaf-50">
      <i class="ti ti-layout-dashboard" aria-hidden="true"></i> Tableau de bord
    </a>
    <a href="/index.php" class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 hover:bg-leaf-800 hover:text-leaf-50">
      <i class="ti ti-plant" aria-hidden="true"></i> Plantes
    </a>
    <a href="/commandes.php" class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 hover:bg-leaf-800 hover:text-leaf-50">
      <i class="ti ti-receipt" aria-hidden="true"></i> Commandes
    </a>
  </div>
</nav>