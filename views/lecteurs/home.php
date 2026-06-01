<!-- PAGE D'ACCUEIL — style éditorial avec Tailwind -->

<!-- Hero -->
<section class="max-w-5xl mx-auto px-6 py-16">
  <p class="text-xs tracking-widest uppercase text-gray-400 mb-4"> <?=date('M Y')?></p>
  <h1 class="text-5xl font-serif font-black leading-tight tracking-tight text-gray-900 mb-6 max-w-3xl">
    Pour les gens qui <em class="text-green-700">font</em> des produits.
  </h1>
  <p class="text-gray-500 max-w-lg leading-relaxed mb-8">
    Ecole 221 publie chaque semaine des essais longs sur le code, le design et le métier.
    Pas d'algorithme, pas de buzz.
  </p>
  <div class="flex items-center gap-4">
    <a href="<?=path("lecteur","categories")?>"
       class="px-5 py-2.5 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-700">
      Commencer la lecture
    </a>
    <a href="<?=path("lecteur","about")?>" class="text-sm text-gray-500 hover:text-gray-900">
      À propos →
    </a>
  </div>
</section>

<!-- Stats -->
<!-- <div class="border-y border-gray-200 bg-white">
  <div class="max-w-5xl mx-auto px-6 py-8 grid grid-cols-4 gap-0">
    <div class="text-center border-r border-gray-200 px-4"> -->
      <!-- <div class="text-3xl font-serif font-bold"><?=$stats["nb_articles"]?></div> -->
      <!-- <div class="text-xs uppercase tracking-widest text-gray-400 mt-1">Articles publiés</div> -->
    <!-- </div> -->
    <!-- <div class="text-center border-r border-gray-200 px-4"> -->
      <!-- <div class="text-3xl font-serif font-bold"><?=$stats["nb_auteurs"]?></div> -->
      <!-- <div class="text-xs uppercase tracking-widest text-gray-400 mt-1">Auteurs</div> -->
    <!-- </div> -->
    <!-- <div class="text-center border-r border-gray-200 px-4"> -->
      <!-- <div class="text-3xl font-serif font-bold"><?=number_format($stats["nb_lecteurs"])?></div> -->
      <!-- <div class="text-xs uppercase tracking-widest text-gray-400 mt-1">Lecteurs</div> -->
    <!-- </div> -->
    <!-- <div class="text-center px-4"> -->
      <!-- <div class="text-3xl font-serif font-bold">4 ans</div> -->
      <!-- <div class="text-xs uppercase tracking-widest text-gray-400 mt-1">Que ça dure</div> -->
    <!-- </div>
  </div>
</div> -->

<!-- Derniers articles -->
<div class="max-w-5xl mx-auto px-6 py-12">
  <div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-serif font-bold">Cette semaine</h2>
    <a href="<?=path("lecteur","categories")?>" class="text-sm text-gray-500 hover:text-gray-900">Voir tout →</a>
  </div>

  <?php if(empty($articles)): ?>
    <p class="text-gray-400 text-center py-12">Aucun article publié pour le moment.</p>
  <?php else: ?>
    <div class="grid grid-cols-3 gap-8">
      <?php foreach($articles as $article): ?>
        <article>
          <a href="<?=path("lecteur","article",["id"=>$article["id"]])?>" class="group block">
            <!-- Image placeholder -->
            <div class="aspect-video bg-gray-100 rounded-lg mb-4 overflow-hidden">
              <?php if(!empty($article["image_url"])): ?>
                <img src="<?=e($article["image_url"])?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" alt="">
              <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-gray-300 text-4xl">📄</div>
              <?php endif; ?>
            </div>
            <p class="text-xs uppercase tracking-widest text-gray-400 mb-2"><?=e($article["categorie_nom"])?></p>
            <h3 class="font-serif font-bold text-lg leading-snug group-hover:text-gray-600 mb-2">
              <?=e($article["titre"])?>
            </h3>
            <?php if(!empty($article["resume"])): ?>
              <p class="text-sm text-gray-500 leading-relaxed mb-3"><?=e(extraire($article["resume"],100))?></p>
            <?php endif; ?>
            <div class="flex items-center gap-2 text-xs text-gray-400">
              <span class="w-5 h-5 rounded-full bg-gray-800 text-white text-xs flex items-center justify-center font-bold">
                <?=strtoupper(substr($article["auteur_prenom"],0,1).substr($article["auteur_nom"],0,1))?>
              </span>
              <span><?=e($article["auteur_prenom"]." ".$article["auteur_nom"])?></span>
              <span>·</span>
              <span><?=formatDate($article["created_at"])?></span>
              <span>·</span>
              <span><?=$article["temps_lecture"]?> min</span>
            </div>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<!-- Populaires -->
<?php if(!empty($populaires)): ?>
<div class="bg-white border-t border-b border-gray-200 py-12">
  <div class="max-w-5xl mx-auto px-6">
    <h2 class="text-2xl font-serif font-bold mb-6">Populaire ce mois-ci</h2>
    <div class="grid grid-cols-2 gap-4">
      <?php foreach($populaires as $i => $art): ?>
        <a href="<?=path("lecteur","article",["id"=>$art["id"]])?>"
           class="flex items-start gap-4 p-4 border border-gray-100 rounded-lg hover:border-gray-300 transition">
          <span class="text-3xl font-serif font-bold text-gray-200">0<?=$i+1?></span>
          <div>
            <p class="text-xs uppercase tracking-widest text-gray-400 mb-1"><?=e($art["categorie_nom"])?></p>
            <p class="font-serif font-bold text-sm leading-snug"><?=e($art["titre"])?></p>
            <p class="text-xs text-gray-400 mt-1"><?=number_format($art["vues"])?> lecteurs</p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>
