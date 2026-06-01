<!-- COMMENTAIRES ADMIN -->
<header class="px-10 mt-8 mb-6 flex items-center justify-between">
  <div>
    <h2 class="text-2xl font-bold text-gray-900">Commentaires</h2>
    <p class="text-sm text-gray-500 mt-1">Modération de la communauté.</p>
  </div>
  <div class="flex gap-2">
    <a href="<?=path("admin","commentaires")?>"
       class="px-3 py-1.5 text-sm rounded-lg <?=!$filtre?'bg-gray-900 text-white':'border border-gray-300 text-gray-600 hover:bg-gray-50'?>">
      Tous
    </a>
    <a href="<?=path("admin","commentaires",["filtre"=>"signales"])?>"
       class="px-3 py-1.5 text-sm rounded-lg <?=$filtre==="signales"?'bg-gray-900 text-white':'border border-gray-300 text-gray-600 hover:bg-gray-50'?>">
      Signalés
    </a>
    <a href="<?=path("admin","commentaires",["filtre"=>"caches"])?>"
       class="px-3 py-1.5 text-sm rounded-lg <?=$filtre==="caches"?'bg-gray-900 text-white':'border border-gray-300 text-gray-600 hover:bg-gray-50'?>">
      Cachés
    </a>
  </div>
</header>

<section class="px-10 pb-10">
  <?php if(empty($commentaires)): ?>
    <div class="bg-white rounded-xl border border-gray-200 py-16 text-center text-gray-400">
      Aucun commentaire trouvé.
    </div>
  <?php else: ?>
    <div class="space-y-3">
      <?php foreach($commentaires as $com): ?>
        <div class="bg-white border border-gray-200 rounded-xl p-5 flex gap-4">
          <div class="w-8 h-8 bg-gray-800 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">
            <?=strtoupper(substr($com["auteur_prenom"],0,1).substr($com["auteur_nom"],0,1))?>
          </div>
          <div class="flex-1">
            <p class="text-sm mb-1">
              <strong><?=e($com["auteur_prenom"]." ".$com["auteur_nom"])?></strong>
              <?php if($com["nb_signalements"]>0): ?>
                <span class="ml-2 px-2 py-0.5 bg-red-50 text-red-700 text-xs font-bold rounded border border-red-200">
                  ⚑ <?=$com["nb_signalements"]?> SIGNALEMENT<?=$com["nb_signalements"]>1?"S":""?>
                </span>
              <?php endif; ?>
              <span class="text-gray-400"> · sur </span>
              <em><a href="<?=path("lecteur","article",["id"=>$com["article_id"]])?>" target="_blank"
                     class="hover:underline"><?=e($com["article_titre"])?></a></em>
            </p>
            <p class="text-sm text-gray-600 mb-3"><?=e($com["contenu"])?></p>
            <!-- Actions — même style que le professeur -->
            <div class="flex gap-2">
              <a href="<?=path("admin","keepComment",["id"=>$com["id"]])?>"
                 class="px-3 py-1.5 text-xs border border-gray-300 rounded-md hover:bg-gray-50">
                Garder
              </a>
              <a href="<?=path("admin","hideComment",["id"=>$com["id"]])?>"
                 class="px-3 py-1.5 text-xs border border-gray-300 rounded-md hover:bg-gray-50"
                 onclick="return confirm('Masquer ce commentaire ?')">
                Masquer
              </a>
              <a href="<?=path("admin","deleteComment",["id"=>$com["id"]])?>"
                 class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-xs rounded-md hover:bg-red-700"
                 onclick="return confirm('Supprimer définitivement ?')">
                Supprimer
              </a>
            </div>
          </div>
          <span class="text-xs text-gray-400 flex-shrink-0"><?=formatDate($com["created_at"])?></span>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
