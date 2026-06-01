<!-- COMMENTAIRES AUTEUR -->

<header class="px-10 mt-8 mb-2">
  <h2 class="text-2xl font-bold text-gray-900">Commentaires</h2>
  <p class="text-sm text-gray-500 mt-1">Toutes les conversations sur vos articles.</p>
</header>

<section class="px-10 mt-6 mb-10">
  <!-- Filtres -->
  <div class="flex gap-2 mb-6">
    <a href="<?=path("auteur","commentaires")?>"
       class="px-4 py-1.5 rounded-full text-sm <?=$filtre==="tous"?'bg-gray-900 text-white':'border border-gray-300 text-gray-600 hover:bg-gray-50'?>">
      Tous
    </a>
    <a href="<?=path("auteur","commentaires",["filtre"=>"signales"])?>"
       class="px-4 py-1.5 rounded-full text-sm <?=$filtre==="signales"?'bg-gray-900 text-white':'border border-gray-300 text-gray-600 hover:bg-gray-50'?>">
      Signalés
    </a>
  </div>

  <?php if(empty($commentaires)): ?>
    <div class="py-16 text-center text-gray-400">Aucun commentaire pour le moment.</div>
  <?php else: ?>
    <div class="space-y-3">
      <?php foreach($commentaires as $com): ?>
        <div class="bg-white border border-gray-200 rounded-xl p-5 flex gap-4">
          <div class="w-8 h-8 bg-gray-800 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">
            <?=strtoupper(substr($com["c_prenom"],0,1).substr($com["c_nom"],0,1))?>
          </div>
          <div class="flex-1">
            <p class="text-sm">
              <strong><?=e($com["c_prenom"]." ".$com["c_nom"])?></strong>
              <?php if($com["nb_signalements"]>0): ?>
                <span class="ml-2 px-2 py-0.5 bg-red-50 text-red-700 text-xs font-bold rounded border border-red-200">
                  ⚑ <?=$com["nb_signalements"]?> SIGNALEMENT<?=$com["nb_signalements"]>1?"S":""?>
                </span>
              <?php endif; ?>
              <span class="text-gray-400"> · sur </span>
              <em><?=e($com["article_titre"])?></em>
            </p>
            <p class="text-sm text-gray-600 mt-1"><?=e($com["contenu"])?></p>
            <div class="flex gap-3 mt-2">
              <button onclick="document.getElementById('reply-<?=$com["id"]?>').classList.toggle('hidden')"
                      class="text-xs border border-gray-300 px-3 py-1 rounded-md hover:bg-gray-50">
                Répondre
              </button>
            </div>
            <!-- Formulaire réponse -->
            <div id="reply-<?=$com["id"]?>" class="hidden mt-3">
              <form method="POST" action="<?=path("auteur","commentaires")?>">
                <input type="hidden" name="controller" value="lecteur">
                <input type="hidden" name="action"     value="addComment">
                <input type="hidden" name="article_id" value="<?=$com["article_id"]?>">
                <textarea name="contenu" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:border-gray-500 mb-2"
                          placeholder="Votre réponse…"></textarea>
                <div class="flex gap-2">
                  <button type="submit" class="px-3 py-1.5 bg-gray-900 text-white text-xs rounded-lg">Publier</button>
                  <button type="button" onclick="document.getElementById('reply-<?=$com["id"]?>').classList.add('hidden')"
                          class="px-3 py-1.5 border border-gray-300 text-xs rounded-lg">Annuler</button>
                </div>
              </form>
            </div>
          </div>
          <span class="text-xs text-gray-400 flex-shrink-0"><?=formatDate($com["created_at"])?></span>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
