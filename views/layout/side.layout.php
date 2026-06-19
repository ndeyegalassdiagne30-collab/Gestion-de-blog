<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ecole 221 — Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<!-- Même structure que le professeur : sidebar fixe + contenu décalé -->
<body class="bg-gray-50 font-sans antialiased flex">

  <!-- SIDEBAR -->
  <aside class="fixed inset-y-0 left-0 w-52 bg-gray-900 flex flex-col z-10">

    <!-- En-tête sidebar -->
    <div class="h-14 flex items-center justify-between px-4 border-b border-gray-700">
      <span class="text-white font-bold text-sm">▦ Ecole 221</span>
      <?php if(hasRole("admin")): ?>
        <span class="text-xs bg-gray-700 text-gray-400 px-2 py-0.5 rounded-full uppercase">ADMIN</span>
      <?php elseif(hasRole("auteur")): ?>
        <span class="text-xs bg-gray-700 text-gray-400 px-2 py-0.5 rounded-full uppercase">AUTEUR</span>
      <?php endif; ?>
    </div>

    <!-- Navigation sidebar -->
    <nav class="flex-1 px-3 py-4 space-y-1">
      <?php if(hasRole("admin")): ?>
        <!-- Menu Admin -->
        <a href="<?=path("admin","dashboard")?>"
           class="flex items-center px-3 py-2 text-sm rounded-md <?=($_REQUEST['action']??'')=='dashboard'?'bg-gray-700 text-white':'text-gray-400 hover:bg-gray-800 hover:text-white'?>">
          Dashboard
        </a>
        <a href="<?=path("admin","moderation")?>"
           class="flex items-center px-3 py-2 text-sm rounded-md <?=($_REQUEST['action']??'')=='moderation'?'bg-gray-700 text-white':'text-gray-400 hover:bg-gray-800 hover:text-white'?>">
          Modération
        </a>
        <a href="<?=path("admin","signalements")?>"
           class="flex items-center px-3 py-2 text-sm rounded-md <?=($_REQUEST['action']??'')=='signalements'?'bg-gray-700 text-white':'text-gray-400 hover:bg-gray-800 hover:text-white'?>">
          Signalements
        </a>
        <a href="<?=path("admin","utilisateurs")?>"
           class="flex items-center px-3 py-2 text-sm rounded-md <?=($_REQUEST['action']??'')=='utilisateurs'?'bg-gray-700 text-white':'text-gray-400 hover:bg-gray-800 hover:text-white'?>">
          Utilisateurs
        </a>
        <a href="<?=path("admin","newCompte")?>"
           class="flex items-center px-3 py-2 text-sm rounded-md <?=($_REQUEST['action']??'')=='newCompte'?'bg-gray-700 text-white':'text-gray-400 hover:bg-gray-800 hover:text-white'?>">
          Créer un compte
        </a>
        <a href="<?=path("admin","categories")?>"
           class="flex items-center px-3 py-2 text-sm rounded-md <?=($_REQUEST['action']??'')=='categories'?'bg-gray-700 text-white':'text-gray-400 hover:bg-gray-800 hover:text-white'?>">
          Catégories
        </a>
        <a href="<?=path("admin","commentaires")?>"
           class="flex items-center px-3 py-2 text-sm rounded-md <?=($_REQUEST['action']??'')=='commentaires'?'bg-gray-700 text-white':'text-gray-400 hover:bg-gray-800 hover:text-white'?>">
          Commentaires
        </a>

      <?php elseif(hasRole("auteur")): ?>
        <!-- Menu Auteur -->
        <a href="<?=path("auteur","dashboard")?>"
           class="flex items-center px-3 py-2 text-sm rounded-md <?=($_REQUEST['action']??'')=='dashboard'?'bg-gray-700 text-white':'text-gray-400 hover:bg-gray-800 hover:text-white'?>">
          Dashboard
        </a>
        <a href="<?=path("auteur","articles")?>"
           class="flex items-center px-3 py-2 text-sm rounded-md <?=($_REQUEST['action']??'')=='articles'?'bg-gray-700 text-white':'text-gray-400 hover:bg-gray-800 hover:text-white'?>">
          Mes articles
        </a>
        <a href="<?=path("auteur","newArticle")?>"
           class="flex items-center px-3 py-2 text-sm rounded-md <?=($_REQUEST['action']??'')=='newArticle'?'bg-gray-700 text-white':'text-gray-400 hover:bg-gray-800 hover:text-white'?>">
          Nouvel article
        </a>
        <a href="<?=path("auteur","commentaires")?>"
           class="flex items-center px-3 py-2 text-sm rounded-md <?=($_REQUEST['action']??'')=='commentaires'?'bg-gray-700 text-white':'text-gray-400 hover:bg-gray-800 hover:text-white'?>">
          Commentaires
        </a>
      <?php endif; ?>
    </nav>

    <!-- Pied sidebar -->
    <div class="px-3 py-4 border-t border-gray-700">
      <a href="<?=path("lecteur","home")?>" class="block text-xs text-gray-500 hover:text-gray-300 mb-3">
        → Retour au journal
      </a>
      <?php if(isConnected()): ?>
        <div class="flex items-center gap-2">
          <div class="w-7 h-7 bg-gray-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
            <?=strtoupper(substr($_SESSION["user"]["prenom"],0,1).substr($_SESSION["user"]["nom"],0,1))?>
          </div>
          <div class="min-w-0">
            <p class="text-xs font-semibold text-gray-300 truncate"><?=e($_SESSION["user"]["prenom"])?></p>
            <p class="text-xs text-gray-500 truncate"><?=e($_SESSION["user"]["email"])?></p>
          </div>
        </div>
      <?php endif; ?>
    </div>

  </aside>

  <!-- CONTENU PRINCIPAL -->
  <main class="flex-1 ml-52 min-h-screen">

    <!-- Flash message -->
    <?php if(isset($_SESSION["flash"])): ?>
      <div class="mx-10 mt-4">
        <div class="<?=$_SESSION['flash']['type']=='success'?'bg-green-50 text-green-800 border-green-200':'bg-red-50 text-red-800 border-red-200'?> border px-4 py-3 rounded-lg text-sm">
          <?=e($_SESSION["flash"]["message"])?>
        </div>
      </div>
      <?php unset($_SESSION["flash"]); ?>
    <?php endif; ?>

    <?= $content ?>

  </main>

</body>
</html>
