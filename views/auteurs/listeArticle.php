<!-- MES ARTICLES — style tableau comme le professeur -->

<header class="max-w-full px-10 mt-8 flex items-center justify-between">
  <div>
    <h2 class="text-2xl font-bold text-gray-900">Mes articles</h2>
    <p class="text-sm text-gray-500 mt-1"><?=count($articles)?> article(s) au total.</p>
  </div>
  <a href="<?=path("auteur","newArticle")?>"
     class="px-4 py-2 bg-gray-900 text-white text-sm rounded-lg hover:bg-gray-700">
    + Nouvel article
  </a>
</header>

<section class="px-10 mt-6 mb-10">

  <!-- Filtres par statut -->
  <div class="flex gap-2 mb-5">
    <a href="<?=path("auteur","articles")?>"
       class="px-4 py-1.5 rounded-full text-sm <?=!$statut?'bg-gray-900 text-white':'border border-gray-300 text-gray-600 hover:bg-gray-50'?>">
      Tous
    </a>
    <?php foreach(["valide"=>"Validés","en_attente"=>"En attente","brouillon"=>"Brouillons","rejete"=>"Rejetés"] as $s=>$label): ?>
      <a href="<?=path("auteur","articles",["statut"=>$s])?>"
         class="px-4 py-1.5 rounded-full text-sm <?=$statut===$s?'bg-gray-900 text-white':'border border-gray-300 text-gray-600 hover:bg-gray-50'?>">
        <?=$label?>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Tableau — même style que le professeur -->
  <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <?php if(empty($articles)): ?>
      <div class="py-16 text-center text-gray-400">
        <p class="mb-4">Aucun article trouvé.</p>
        <a href="<?=path("auteur","newArticle")?>"
           class="px-4 py-2 bg-gray-900 text-white text-sm rounded-lg">Écrire mon premier article</a>
      </div>
    <?php else: ?>
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vues</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <?php foreach($articles as $a): ?>
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4">
                <p class="font-medium text-sm text-gray-900"><?=e($a["titre"])?></p>
                <?php if($a["statut"]==="rejete" && !empty($a["note_rejet"])): ?>
                  <p class="text-xs text-red-600 mt-0.5">Raison : <?=e($a["note_rejet"])?></p>
                <?php endif; ?>
              </td>
              <td class="px-6 py-4 text-sm text-gray-500"><?=e($a["categorie_nom"])?></td>
              <td class="px-6 py-4">
                <?php
                $colors = ["valide"=>"bg-green-100 text-green-800","en_attente"=>"bg-amber-100 text-amber-800","brouillon"=>"bg-gray-100 text-gray-600","rejete"=>"bg-red-100 text-red-800"];
                $labels = ["valide"=>"VALIDÉ","en_attente"=>"EN ATTENTE","brouillon"=>"BROUILLON","rejete"=>"REJETÉ"];
                ?>
                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold <?=$colors[$a["statut"]]??"bg-gray-100 text-gray-600"?>">
                  <?=$labels[$a["statut"]]??strtoupper($a["statut"])?>
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-gray-500"><?=number_format($a["vues"])?></td>
              <td class="px-6 py-4 text-sm text-gray-400"><?=formatDate($a["created_at"])?></td>
              <td class="px-6 py-4 text-right">
                <div class="flex justify-end gap-2">
                  <a href="<?=path("auteur","editArticle",["id"=>$a["id"]])?>"
                     class="px-3 py-1.5 text-xs border border-gray-300 rounded-md hover:bg-gray-50">Modifier</a>
                  <a href="<?=path("auteur","deleteArticle",["id"=>$a["id"]])?>"
                     class="px-3 py-1.5 text-xs bg-red-50 text-red-700 rounded-md hover:bg-red-100"
                     onclick="return confirm('Supprimer cet article ?')">Supprimer</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="6" class="px-6 py-3 text-xs text-gray-400 border-t border-gray-100">
              <?=count($articles)?> article(s)
            </td>
          </tr>
        </tfoot>
      </table>
    <?php endif; ?>
  </div>
</section>
