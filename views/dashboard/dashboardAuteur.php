<!-- DASHBOARD AUTEUR -->
<header class="max-w-full px-10 mt-8">
  <div class="flex items-center justify-between">
    <div>
      <h2 class="text-2xl font-bold text-gray-900">Bonjour, <?=e($_SESSION["user"]["prenom"]." ".$_SESSION["user"]["nom"])?>.</h2>
      <p class="text-sm text-gray-500 mt-1">Votre espace de publication.</p>
    </div>
    <div class="flex gap-3">
      <a href="<?=path("auteur","articles")?>"
         class="px-4 py-2 border border-gray-300 text-sm rounded-lg hover:bg-gray-50">Voir mes articles</a>
      <a href="<?=path("auteur","newArticle")?>"
         class="px-4 py-2 bg-gray-900 text-white text-sm rounded-lg hover:bg-gray-700">+ Nouvel article</a>
    </div>
  </div>
</header>

<!-- Cartes stats--> 
<section class="px-10 mt-6">
  <div class="grid grid-cols-4 gap-5">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
      <p class="text-xs uppercase tracking-widest text-gray-400 mb-2">Vues total</p>
      <p class="text-2xl font-bold text-gray-900"><?=number_format($stats["vues_total"])?></p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
      <p class="text-xs uppercase tracking-widest text-gray-400 mb-2">Articles publiés</p>
      <p class="text-2xl font-bold text-gray-900"><?=$stats["nb_articles"]?></p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
      <p class="text-xs uppercase tracking-widest text-gray-400 mb-2">Commentaires reçus</p>
      <p class="text-2xl font-bold text-gray-900"><?=$stats["nb_commentaires"]?></p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
      <p class="text-xs uppercase tracking-widest text-gray-400 mb-2">Taux d'engagement</p>
      <p class="text-2xl font-bold text-gray-900">—</p>
    </div>
  </div>
</section>

<!-- En cours et Derniers commentaires -->
<section class="px-10 mt-6 mb-10">
  <div class="grid grid-cols-5 gap-6">

    <!-- Article en cours -->
    <div class="col-span-3 bg-white rounded-xl border border-gray-200 overflow-hidden">
      <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
        <span class="font-semibold text-sm">En cours</span>
        <span class="text-xs text-gray-400"><?=$stats["article_en_cours"] ? "1 article" : "0 article"?></span>
      </div>

      <?php if($stats["article_en_cours"]): ?>
        <?php $a = $stats["article_en_cours"]; ?>
        <div class="p-5">
          <p class="text-xs text-gray-400 mb-1"><?=formatDate($a["created_at"])?></p>
          <h3 class="font-bold mb-2"><?=e($a["titre"])?></h3>
          <?php if($a["statut"] === "rejete"): ?>
            <span class="inline-block px-2 py-0.5 bg-red-100 text-red-700 text-xs font-bold rounded-full">● REJETÉ</span>
            <?php if(!empty($a["note_rejet"])): ?>
              <p class="text-xs text-red-600 mt-2">Raison : <?=e($a["note_rejet"])?></p>
            <?php endif; ?>
          <?php else: ?>
            <span class="inline-block px-2 py-0.5 bg-amber-100 text-amber-700 text-xs font-bold rounded-full">● EN ATTENTE</span>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div class="p-10 text-center">
          <p class="text-sm text-gray-400 mb-3">Aucun article en attente.</p>
          <a href="<?=path("auteur","newArticle")?>"
             class="px-4 py-2 bg-gray-900 text-white text-sm rounded-lg hover:bg-gray-700">
            Écrire un article
          </a>
        </div>
      <?php endif; ?>
    </div>

    <!-- Derniers commentaires -->
    <div class="col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
      <div class="px-5 py-4 border-b border-gray-100">
        <span class="font-semibold text-sm">Derniers commentaires</span>
      </div>
      <?php if(!empty($stats["derniers_commentaires"])): ?>
        <?php foreach($stats["derniers_commentaires"] as $com): ?>
          <div class="px-5 py-4 border-b border-gray-50 last:border-0">
            <div class="flex items-center gap-2 mb-1">
              <div class="w-5 h-5 bg-gray-700 text-white rounded-full flex items-center justify-center text-xs font-bold">
                <?=strtoupper(substr($com["c_prenom"],0,1))?>
              </div>
              <span class="text-xs font-semibold text-gray-700"><?=e($com["c_prenom"]." ".$com["c_nom"])?></span>
              <span class="text-xs text-gray-400">· <?=formatDate($com["created_at"])?></span>
            </div>
            <p class="text-xs text-gray-600"><?=e(extraire($com["contenu"],80))?></p>
          </div>
        <?php endforeach; ?>
        <div class="px-5 py-3 border-t border-gray-100">
          <a href="<?=path("auteur","commentaires")?>" class="text-xs text-gray-700 font-medium">Voir tous →</a>
        </div>
      <?php else: ?>
        <div class="p-8 text-center text-sm text-gray-400">Aucun commentaire reçu.</div>
      <?php endif; ?>
    </div>

  </div>
</section>
