<!-- FORMULAIRE ARTICLE (ajout ou modification) -->
<?php
$isModif = $article !== null;
$action  = $isModif ? path("auteur","updateArticle",["id"=>$article["id"]]) : path("auteur","saveArticle");
?>

<header class="px-10 mt-8 mb-6">
  <h2 class="text-2xl font-bold text-gray-900"><?=$isModif?"Modifier l'article":"Nouvel article"?></h2>
  <p class="text-sm text-gray-500 mt-1"><?=$isModif?"Mettez à jour votre article.":"Rédigez et soumettez votre article."?></p>
</header>

<section class="px-10 pb-10">
  <form method="POST" action="<?=$action?>">
    <?php if($isModif): ?>
      <input type="hidden" name="controller" value="auteur">
      <input type="hidden" name="action"     value="updateArticle">
      <input type="hidden" name="id"         value="<?=$article["id"]?>">
    <?php else: ?>
      <input type="hidden" name="controller" value="auteur">
      <input type="hidden" name="action"     value="saveArticle">
    <?php endif; ?>

    <div class="grid grid-cols-3 gap-6">

      <!-- Contenu principal -->
      <div class="col-span-2 space-y-4">
        <!-- Titre -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Titre *</label>
          <input type="text" name="titre"
                 value="<?=e($article["titre"] ?? '')?>"
                 class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-gray-500"
                 placeholder="Votre titre accrocheur…" required>
          <?php if(!empty($errors["titre"])): ?>
            <span class="text-red-600 text-xs"><?=$errors["titre"]?></span>
          <?php endif; ?>
        </div>

        <!-- Résumé -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Résumé </label>
          <input type="text" name="resume"
                 value="<?=e($article["resume"] ?? '')?>"
                 class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-gray-500"
                 placeholder="Court résumé en 1-2 phrases…">
        </div>

        <!-- Contenu -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Contenu *</label>
          <textarea name="contenu" rows="16" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-gray-500 leading-relaxed resize-none"
                    placeholder="Rédigez votre article ici…"><?=e($article["contenu"] ?? '')?></textarea>
          <?php if(!empty($errors["contenu"])): ?>
            <span class="text-red-600 text-xs"><?=$errors["contenu"]?></span>
          <?php endif; ?>
        </div>
      </div>

      <!-- Options sidebar -->
      <div class="space-y-4">
        <!-- Publication -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
          <p class="text-xs uppercase tracking-widest text-gray-400 font-bold mb-4">Publication</p>

          <!-- Catégorie -->
          <div class="mb-3">
            <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie *</label>
            <select name="categorie_id" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-gray-500">
              <option value="">— Choisir —</option>
              <?php foreach($categories as $cat): ?>
                <option value="<?=$cat["id"]?>" <?=(isset($article)&&$article["categorie_id"]==$cat["id"])?"selected":""?>>
                  <?=e($cat["nom"])?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php if(!empty($errors["categorie_id"])): ?>
              <span class="text-red-600 text-xs"><?=$errors["categorie_id"]?></span>
            <?php endif; ?>
          </div>

          <!-- Statut -->
          <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
            <select name="statut"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-gray-500">
              <option value="en_attente" <?=(isset($article)&&$article["statut"]==="en_attente")?"selected":""?>>
                Soumettre à la modération
              </option>
              <option value="brouillon" <?=(isset($article)&&$article["statut"]==="brouillon")?"selected":""?>>
                Garder comme brouillon
              </option>
            </select>
          </div>

          <button type="submit"
                  class="w-full py-2.5 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-700">
            <?=$isModif?"Mettre à jour":"Publier"?>
          </button>
          <a href="<?=path("auteur","articles")?>"
             class="block text-center mt-2 py-2 border border-gray-300 text-sm rounded-lg hover:bg-gray-50">
            Annuler
          </a>
        </div>

      </div>

    </div>
  </form>
</section>
