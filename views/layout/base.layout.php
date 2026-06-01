<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ecole 221</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body class="bg-stone-50 font-sans antialiased">

  <!-- Navigation -->
  <nav class="bg-white border-b border-gray-200 sticky top-0 z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-14">

        <!-- Logo -->
        <a href="<?=path("lecteur","home")?>" class="text-base font-bold text-gray-900">
          ▦ Ecole 221
        </a>

        <!-- Liens -->
        <div class="flex items-center space-x-6">
          <a href="<?=path("lecteur","home")?>"     class="text-sm text-gray-600 hover:text-gray-900">Accueil</a>
          <a href="<?=path("lecteur","categories")?>" class="text-sm text-gray-600 hover:text-gray-900">Catégories</a>
          <a href="<?=path("lecteur","authors")?>"  class="text-sm text-gray-600 hover:text-gray-900">Auteurs</a>
          <a href="<?=path("lecteur","about")?>"    class="text-sm text-gray-600 hover:text-gray-900">À propos</a>
        </div>

        <!-- Connexion / Dashboard -->
        <div class="flex items-center space-x-2">
          <?php if(isConnected()): ?>
            <?php
            if(hasRole("admin"))       $dashCtrl = "admin";
            elseif(hasRole("auteur"))  $dashCtrl = "auteur";
            else                       $dashCtrl = "lecteur";
            ?>
            <a href="<?=path($dashCtrl,"dashboard")?>"
               class="px-3 py-1.5 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">
              <?=e($_SESSION["user"]["prenom"])?>
            </a>
            <a href="<?=path("auth","logout")?>"
               class="px-3 py-1.5 text-sm bg-gray-900 text-white rounded-md hover:bg-gray-700">
              Déconnexion
            </a>
          <?php else: ?>
            <a href="<?=path("auth","login")?>"
               class="px-3 py-1.5 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">
              Connexion
            </a>
            <a href="<?=path("auth","register")?>"
               class="px-3 py-1.5 text-sm bg-gray-900 text-white rounded-md hover:bg-gray-700">
              S'inscrire
            </a>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </nav>

  <!-- Flash message -->
  <?php if(isset($_SESSION["flash"])): ?>
    <div class="max-w-7xl mx-auto px-4 pt-4">
      <div class="<?=$_SESSION['flash']['type']=='success'?'bg-green-50 text-green-800 border-green-200':'bg-red-50 text-red-800 border-red-200'?> border px-4 py-3 rounded-lg text-sm">
        <?=e($_SESSION["flash"]["message"])?>
      </div>
    </div>
    <?php unset($_SESSION["flash"]); ?>
  <?php endif; ?>

  <!-- Contenu principal -->
  <main>
    <?= $content ?>
  </main>

  <!-- Footer -->
  <?php require_once ROOT."views/partials/footer.php"; ?>

</body>
</html>
