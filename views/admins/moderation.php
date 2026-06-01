<!-- MODÉRATION -->
<header class="px-10 mt-8 mb-6 flex items-center justify-between">
  <div>
    <h2 class="text-2xl font-bold text-gray-900">Modération</h2>
    <p class="text-sm text-gray-500 mt-1">Articles en attente de validation éditoriale.</p>
  </div>
  <div class="flex gap-2">
    <a href="<?=path("admin","moderation")?>"
       class="px-3 py-1.5 text-sm rounded-lg <?=$vue==='a-traiter'?'bg-gray-900 text-white':'border border-gray-300 text-gray-600 hover:bg-gray-50'?>">
      À traiter
    </a>
    <a href="<?=path("admin","moderation",["vue"=>"rejetes"])?>"
       class="px-3 py-1.5 text-sm rounded-lg <?=$vue==='rejetes'?'bg-gray-900 text-white':'border border-gray-300 text-gray-600 hover:bg-gray-50'?>">
      Rejetés
    </a>
  </div>
</header>

<section class="px-10 pb-10">
  <?php if(empty($articles) && !$articleActif): ?>
    <div class="bg-white rounded-xl border border-gray-200 py-16 text-center text-gray-400">
      <p>Aucun article à modérer. </p>
    </div>
  <?php else: ?>

    <div class="grid grid-cols-3 gap-6">

      <!-- Liste articles -->
      <div class="space-y-3">
        <?php foreach($articles as $art): ?>
          <a href="<?=path("admin","moderation",["id"=>$art["id"],"vue"=>$vue])?>"
             class="block bg-white border rounded-xl p-4 hover:border-gray-400 transition <?=(isset($articleActif)&&$articleActif["id"]==$art["id"])?"border-gray-900":"border-gray-200"?>">
            <p class="text-xs text-gray-400 uppercase tracking-widest mb-1"><?=e($art["cat_nom"])?></p>
            <p class="font-semibold text-sm mb-1"><?=e($art["titre"])?></p>
            <div class="flex justify-between items-center">
              <p class="text-xs text-gray-400">par <?=e($art["auteur_prenom"]." ".$art["auteur_nom"])?></p>
              <?php
              $colors = ["en_attente"=>"bg-amber-100 text-amber-700","valide"=>"bg-green-100 text-green-700","rejete"=>"bg-red-100 text-red-700","brouillon"=>"bg-gray-100 text-gray-600"];
              $labels = ["en_attente"=>"EN ATTENTE","valide"=>"VALIDÉ","rejete"=>"REJETÉ","brouillon"=>"BROUILLON"];
              ?>
              <span class="text-xs font-bold px-2 py-0.5 rounded-full <?=$colors[$art["statut"]]??"bg-gray-100 text-gray-600"?>">
                ● <?=$labels[$art["statut"]]??strtoupper($art["statut"])?>
              </span>
            </div>
          </a>
        <?php endforeach; ?>
        <?php if(empty($articles)): ?>
          <p class="text-sm text-gray-400 p-4">Aucun article dans cette vue.</p>
        <?php endif; ?>
      </div>

      <!-- Détail article -->
      <div class="col-span-2">
        <?php if($articleActif): ?>
          <div class="bg-white border border-gray-200 rounded-xl p-8">
            <div class="flex items-center gap-3 mb-3">
              <span class="text-xs uppercase tracking-widest text-gray-400"><?=e($articleActif["cat_nom"])?></span>
              <span class="text-gray-300">·</span>
              <span class="text-xs text-gray-400">Soumis <?=formatDate($articleActif["created_at"])?></span>
            </div>
            <h2 class="text-2xl font-serif font-bold mb-4"><?=e($articleActif["titre"])?></h2>
            <div class="flex items-center gap-2 mb-6">
              <div class="w-7 h-7 bg-gray-800 text-white rounded-full flex items-center justify-center text-xs font-bold">
                <?=strtoupper(substr($articleActif["auteur_prenom"],0,1).substr($articleActif["auteur_nom"],0,1))?>
              </div>
              <span class="text-sm font-medium"><?=e($articleActif["auteur_prenom"]." ".$articleActif["auteur_nom"])?></span>
              <span class="text-xs text-gray-400"><?=$articleActif["temps_lecture"]?> min</span>
            </div>

            <!-- Extrait du contenu -->
            <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-600 leading-relaxed mb-6 max-h-40 overflow-hidden">
              <?=e(extraire($articleActif["contenu"],500))?>…
            </div>

            <!-- Formulaire rejet/validation -->
            <form method="POST" action="<?=path("admin","rejeter",["id"=>$articleActif["id"]])?>">
              <input type="hidden" name="controller" value="admin">
              <input type="hidden" name="action"     value="rejeter">
              <input type="hidden" name="id"         value="<?=$articleActif["id"]?>">
              <textarea name="note_rejet" rows="2"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm resize-none focus:outline-none focus:border-gray-500 mb-4 text-gray-400"
                        placeholder="Note interne pour l'auteur (visible uniquement si rejet)"><?=e($articleActif["note_rejet"]??"")?></textarea>

              <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                <a href="<?=path("lecteur","article",["id"=>$articleActif["id"]])?>" target="_blank"
                   class="text-sm text-gray-500 hover:text-gray-900">
                   Aperçu complet
                </a>
                <div class="flex gap-3">
                  <button type="submit"
                          class="px-4 py-2 border border-gray-300 text-sm rounded-lg hover:bg-gray-50">
                    ✕ Rejeter
                  </button>
                  <a href="<?=path("admin","valider",["id"=>$articleActif["id"]])?>"
                     onclick="return confirm('Valider et publier cet article ?')"
                     class="px-4 py-2 bg-green-700 text-white text-sm rounded-lg hover:bg-green-600">
                    ✓ Valider et publier
                  </a>
                </div>
              </div>
            </form>
          </div>
        <?php else: ?>
          <div class="bg-white border border-gray-200 rounded-xl flex items-center justify-center py-24 text-gray-400">
            Sélectionnez un article pour le modérer.
          </div>
        <?php endif; ?>
      </div>

    </div>
  <?php endif; ?>
</section>
