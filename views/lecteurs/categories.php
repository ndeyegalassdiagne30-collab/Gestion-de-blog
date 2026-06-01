<!-- PAGE CATÉGORIES -->
<div class="max-w-5xl mx-auto px-6 py-12">

  <h1 class="text-3xl font-serif font-black mb-2">Toutes les catégories</h1>
  <p class="text-gray-500 mb-10">
    <?=count($categories)?> catégories · Choisissez par où entrer.
  </p>

  <!-- Grille catégories -->
  <div class="grid grid-cols-4 gap-4 mb-12">
    <a href="<?=path("lecteur","categories")?>"
       class="<?=!isset($categorie)?'bg-gray-900 text-white':'bg-white border border-gray-200 text-gray-900'?> rounded-lg p-5 block hover:opacity-90 transition">
      <p class="text-xs uppercase tracking-widest <?=!isset($categorie)?'text-gray-400':'text-gray-400'?> mb-2">
        <?=array_sum(array_column($categories,'nb_articles'))?> articles
      </p>
      <p class="font-serif font-bold text-lg">Tout</p>
      <p class="text-sm mt-2 <?=!isset($categorie)?'text-gray-400':'text-gray-400'?>">Parcourir →</p>
    </a>
    <?php foreach($categories as $cat): ?>
      <a href="<?=path("lecteur","category",["id"=>$cat["id"]])?>"
         class="<?=(isset($categorie)&&$categorie["id"]==$cat["id"])?'bg-gray-900 text-white':'bg-white border border-gray-200 text-gray-900'?> rounded-lg p-5 block hover:border-gray-400 transition">
        <p class="text-xs uppercase tracking-widest text-gray-400 mb-2"><?=$cat["nb_articles"]?> articles</p>
        <p class="font-serif font-bold text-lg"><?=e($cat["nom"])?></p>
        <p class="text-sm text-gray-400 mt-2">Parcourir →</p>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Titre section articles -->
  <h2 class="text-2xl font-serif font-bold mb-6">
    <?=isset($categorie)?'Articles · '.e($categorie["nom"]):'Tous les articles'?>
  </h2>

  <!-- Grille articles -->
  <?php if(empty($articles)): ?>
    <p class="text-gray-400 text-center py-12">Aucun article trouvé.</p>
  <?php else: ?>
    <div class="grid grid-cols-3 gap-8">
      <?php foreach($articles as $article): ?>
        <article>
          <a href="<?=path("lecteur","article",["id"=>$article["id"]])?>" class="group block">
            <div class="aspect-video bg-gray-100 rounded-lg mb-4 overflow-hidden">
              <?php if(!empty($article["image_url"])): ?>
                <img src="<?=e($article["image_url"])?>" class="w-full h-full object-cover" alt="">
              <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-gray-300 text-3xl">📄</div>
              <?php endif; ?>
            </div>
            <p class="text-xs uppercase tracking-widest text-gray-400 mb-1"><?=e($article["categorie_nom"])?></p>
            <h3 class="font-serif font-bold leading-snug group-hover:text-gray-600 mb-2"><?=e($article["titre"])?></h3>
            <?php if(!empty($article["resume"])): ?>
              <p class="text-sm text-gray-500 mb-2"><?=e(extraire($article["resume"],100))?></p>
            <?php endif; ?>
            <div class="flex items-center gap-2 text-xs text-gray-400">
              <span><?=e($article["auteur_prenom"]." ".$article["auteur_nom"])?></span>
              <span>·</span>
              <span><?=formatDate($article["created_at"])?></span>
            </div>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>
