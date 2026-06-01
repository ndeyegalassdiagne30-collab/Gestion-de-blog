<!-- DASHBOARD ADMIN 

<header class="px-10 mt-8 mb-6">
  <h2 class="text-2xl font-bold text-gray-900">Tableau de bord</h2>
  <p class="text-sm text-gray-500 mt-1">Vue d'ensemble du blog.</p>
</header>

<!-- Cartes stats -->
<section class="px-10 mb-6">
  <div class="grid grid-cols-4 gap-5">
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
      <div class="w-10 h-10 bg-gray-100 text-gray-700 rounded-full flex items-center justify-center text-lg">👥</div>
      <div>
        <p class="text-xs text-gray-500 uppercase tracking-widest">Utilisateurs actifs</p>
        <p class="text-2xl font-bold"><?=number_format($stats["utilisateurs_actifs"])?></p>
      </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
      <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-lg">📰</div>
      <div>
        <p class="text-xs text-gray-500 uppercase tracking-widest">Articles publiés</p>
        <p class="text-2xl font-bold"><?=number_format($stats["articles_publies"])?></p>
      </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
      <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center text-lg">⏳</div>
      <div>
        <p class="text-xs text-gray-500 uppercase tracking-widest">En attente revue</p>
        <p class="text-2xl font-bold"><?=$stats["en_attente_revue"]?></p>
      </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
      <div class="w-10 h-10 bg-red-100 text-red-600 rounded-full flex items-center justify-center text-lg">⚑</div>
      <div>
        <p class="text-xs text-gray-500 uppercase tracking-widest">Signalements ouverts</p>
        <p class="text-2xl font-bold"><?=$stats["signalements_ouverts"]?></p>
      </div>
    </div>
  </div>
</section>

<!-- File de modération et Signalements -->
<section class="px-10 mb-6">
  <div class="grid grid-cols-2 gap-6">

    <!-- File de modération -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
      <div class="px-5 py-4 border-b border-gray-100 flex justify-between">
        <span class="font-semibold text-sm">File de modération</span>
        <a href="<?=path("admin","moderation")?>" class="text-xs text-gray-500 hover:text-gray-900">Tout voir →</a>
      </div>
      <?php if(empty($stats["file_moderation"])): ?>
        <div class="py-10 text-center text-sm text-gray-400">Aucun article en attente ✓</div>
      <?php else: ?>
        <?php foreach($stats["file_moderation"] as $art): ?>
          <div class="px-5 py-3 border-b border-gray-50 flex items-center justify-between gap-3">
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium truncate"><?=e($art["titre"])?></p>
              <p class="text-xs text-gray-400">par <?=e($art["auteur_prenom"]." ".$art["auteur_nom"])?>  · <?=formatDate($art["created_at"])?></p>
            </div>
            <div class="flex gap-2 flex-shrink-0">
              <a href="<?=path("admin","valider",["id"=>$art["id"]])?>"
                 onclick="return confirm('Valider et publier ?')"
                 class="w-7 h-7 bg-green-600 text-white rounded-full flex items-center justify-center text-sm hover:bg-green-700">✓</a>
              <a href="<?=path("admin","moderation",["id"=>$art["id"]])?>"
                 class="w-7 h-7 bg-gray-100 text-gray-600 rounded-full flex items-center justify-center text-sm hover:bg-gray-200">→</a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Signalements récents -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
      <div class="px-5 py-4 border-b border-gray-100 flex justify-between">
        <span class="font-semibold text-sm">Signalements récents</span>
        <a href="<?=path("admin","signalements")?>" class="text-xs text-gray-500 hover:text-gray-900">Tout voir →</a>
      </div>
      <?php if(empty($stats["signalements_recents"])): ?>
        <div class="py-10 text-center text-sm text-gray-400">Aucun signalement récent.</div>
      <?php else: ?>
        <?php foreach($stats["signalements_recents"] as $sig): ?>
          <div class="px-5 py-3 border-b border-gray-50">
            <div class="flex items-center gap-2 mb-1">
              <span class="px-2 py-0.5 text-xs font-bold rounded <?=$sig["type"]==="article"?"bg-blue-100 text-blue-700":"bg-amber-100 text-amber-700"?>">
                <?=strtoupper($sig["type"])?>
              </span>
              <span class="text-xs text-gray-400"><?=formatDate($sig["created_at"])?></span>
            </div>
            <p class="text-xs text-gray-700">
              <strong><?=e($sig["signaleur_prenom"]." ".$sig["signaleur_nom"])?></strong> :
              <?=e($sig["motif"])?>
            </p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</section>

<!-- Catégories actives -->
<?php if(!empty($stats["categories_actives"])): ?>
<section class="px-10 mb-10">
  <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100">
      <span class="font-semibold text-sm">Catégories les plus actives</span>
    </div>
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Articles</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vues total</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Auteurs actifs</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php foreach($stats["categories_actives"] as $cat): ?>
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-3 font-medium text-sm"><?=e($cat["nom"])?></td>
            <td class="px-6 py-3 text-sm text-gray-600"><?=$cat["nb_articles"]?></td>
            <td class="px-6 py-3 text-sm text-gray-600"><?=number_format($cat["vues_total"])?></td>
            <td class="px-6 py-3 text-sm text-gray-600"><?=$cat["nb_auteurs"]?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php endif; ?>
