<!-- PAGE DÉTAIL ARTICLE -->
<div class="max-w-3xl mx-auto px-6 py-12">

  <!-- Fil d'ariane -->
  <p class="text-xs text-gray-400 uppercase tracking-widest mb-6">
    <a href="<?=path("lecteur","home")?>" class="hover:text-gray-900">Accueil</a>
    <span class="mx-2">›</span>
    <?=e($article["categorie_nom"])?>
  </p>

  <!-- Titre -->
  <h1 class="text-4xl font-serif font-black leading-tight tracking-tight mb-4">
    <?=e($article["titre"])?>
  </h1>
  <?php if(!empty($article["resume"])): ?>
    <p class="text-lg text-gray-500 leading-relaxed mb-6"><?=e($article["resume"])?></p>
  <?php endif; ?>

  <!-- Auteur + date -->
  <div class="flex items-center gap-3 border-b border-gray-200 pb-6 mb-8">
    <div class="w-9 h-9 bg-gray-800 text-white rounded-full flex items-center justify-center text-sm font-bold">
      <?=strtoupper(substr($article["auteur_prenom"],0,1).substr($article["auteur_nom"],0,1))?>
    </div>
    <div>
      <p class="text-sm font-semibold"><?=e($article["auteur_prenom"]." ".$article["auteur_nom"])?></p>
      <p class="text-xs text-gray-400"><?=formatDate($article["created_at"])?> · <?=$article["temps_lecture"]?> min de lecture</p>
    </div>
    <?php if(isConnected()): ?>
      <div class="ml-auto">
        <button onclick="document.getElementById('form-signaler').classList.toggle('hidden')"
                class="text-xs text-gray-400 hover:text-gray-700"> Signaler</button>
      </div>
    <?php endif; ?>
  </div>

  <!-- Formulaire signalement (caché) -->
  <?php if(isConnected()): ?>
    <div id="form-signaler" class="hidden bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
      <form method="POST" action="<?=path("lecteur","signaler")?>">
        <input type="hidden" name="type"       value="article">
        <input type="hidden" name="cible_id"   value="<?=$article["id"]?>">
        <input type="hidden" name="article_id" value="<?=$article["id"]?>">
        <label class="block text-sm font-medium text-gray-700 mb-2">Motif</label>
        <select name="motif" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-3">
          <option>Information trompeuse</option>
          <option>Contenu inapproprié</option>
          <option>Doublon</option>
          <option>Spam</option>
          <option>Hors-sujet</option>
        </select>
        <div class="flex gap-2">
          <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700">Envoyer</button>
          <button type="button" onclick="document.getElementById('form-signaler').classList.add('hidden')"
                  class="px-4 py-2 border border-gray-300 text-sm rounded-lg hover:bg-gray-50">Annuler</button>
        </div>
      </form>
    </div>
  <?php endif; ?>

  <!-- Contenu de l'article -->
  <div class="prose prose-lg max-w-none text-gray-800 leading-relaxed mb-12">
    <?php
    $contenu = $article["contenu"];
    if (strpos($contenu, '<p>') === false) {
        foreach (array_filter(explode("\n\n", $contenu)) as $para) {
            echo '<p class="mb-4">'.nl2br(e(trim($para))).'</p>';
        }
    } else {
        echo $contenu;
    }
    ?>
  </div>

  <!-- Carte auteur -->
  <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 flex items-center gap-4 mb-12">
    <div class="w-12 h-12 bg-gray-800 text-white rounded-full flex items-center justify-center font-bold">
      <?=strtoupper(substr($article["auteur_prenom"],0,1).substr($article["auteur_nom"],0,1))?>
    </div>
    <div>
      <p class="text-xs uppercase tracking-widest text-gray-400 mb-1">Écrit par</p>
      <p class="font-bold"><?=e($article["auteur_prenom"]." ".$article["auteur_nom"])?></p>
      <?php if(!empty($article["auteur_bio"])): ?>
        <p class="text-sm text-gray-500"><?=e($article["auteur_bio"])?></p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Section commentaires -->
  <section id="commentaires" class="border-t border-gray-200 pt-10">
    <h2 class="text-xl font-serif font-bold mb-6">
      <?=count($commentaires)?> Commentaire<?=count($commentaires)>1?'s':''?>
    </h2>

    <!-- Formulaire ajouter commentaire -->
    <?php if(isConnected()): ?>
      <form method="POST" action="<?=path("lecteur","addComment")?>" class="mb-8">
        <input type="hidden" name="article_id" value="<?=$article["id"]?>">
        <textarea name="contenu" rows="3" required
                  class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm resize-none focus:outline-none focus:border-gray-500 mb-3"
                  placeholder="Partager une réflexion…"></textarea>
        <button type="submit"
                class="px-5 py-2 bg-gray-900 text-white text-sm rounded-lg hover:bg-gray-700">
          Publier
        </button>
      </form>
    <?php else: ?>
      <p class="text-sm text-gray-500 mb-8">
        <a href="<?=path("auth","login")?>" class="font-semibold text-gray-900 hover:underline">Connectez-vous</a>
        pour commenter.
      </p>
    <?php endif; ?>

    <!-- Liste commentaires -->
    <div class="space-y-0">
      <?php foreach($commentaires as $com): ?>
        <div class="flex gap-4 py-6 border-b border-gray-100">
          <div class="w-8 h-8 bg-gray-800 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">
            <?=strtoupper(substr($com["auteur_prenom"],0,1).substr($com["auteur_nom"],0,1))?>
          </div>
          <div class="flex-1">
            <p class="font-semibold text-sm"><?=e($com["auteur_prenom"]." ".$com["auteur_nom"])?></p>
            <p class="text-xs text-gray-400 mb-2"><?=formatDate($com["created_at"])?></p>
            <p class="text-sm text-gray-700 leading-relaxed"><?=e($com["contenu"])?></p>
            <?php if(isConnected()): ?>
              <form method="POST" action="<?=path("lecteur","signaler")?>" class="inline mt-2">
                <input type="hidden" name="type"       value="commentaire">
                <input type="hidden" name="cible_id"   value="<?=$com["id"]?>">
                <input type="hidden" name="article_id" value="<?=$article["id"]?>">
                <input type="hidden" name="motif"      value="Signalement lecteur">
                <button type="submit" class="text-xs text-red-400 hover:text-red-600">Signaler</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if(empty($commentaires)): ?>
        <p class="text-sm text-gray-400 py-6">Aucun commentaire pour le moment.</p>
      <?php endif; ?>
    </div>
  </section>
</div>
