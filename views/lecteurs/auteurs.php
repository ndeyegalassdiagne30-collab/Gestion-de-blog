<!-- PAGE AUTEURS -->
<div class="max-w-5xl mx-auto px-6 py-12">
  <h1 class="text-3xl font-serif font-black mb-2">Celles et ceux qui écrivent.</h1>
  <p class="text-gray-500 mb-12 max-w-lg">
    <?=count($auteurs)?> auteurs publient ici régulièrement.
  </p>

  <?php if(empty($auteurs)): ?>
    <p class="text-gray-400 text-center py-12">Aucun auteur pour le moment.</p>
  <?php else: ?>
    <div class="grid grid-cols-3 gap-6">
      <?php foreach($auteurs as $auteur): ?>
        <div class="bg-white border border-gray-200 rounded-xl p-5">
          <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 bg-gray-800 text-white rounded-full flex items-center justify-center text-sm font-bold">
                <?=strtoupper(substr($auteur["prenom"],0,1).substr($auteur["nom"],0,1))?>
              </div>
              <div>
                <p class="font-semibold text-sm"><?=e($auteur["prenom"]." ".$auteur["nom"])?></p>
                <p class="text-xs text-gray-400"><?=e(ucfirst($auteur["role"]))?></p>
              </div>
            </div>
          </div>
          <p class="text-sm text-gray-500 leading-relaxed mb-4">
            <?=!empty($auteur["bio"])?e(extraire($auteur["bio"],80)):"Auteur sur Ecole 221."?>
          </p>
          <div class="border-t border-gray-100 pt-3 flex gap-4 text-xs text-gray-400">
            <span><strong class="text-gray-800"><?=$auteur["nb_articles"]?></strong> articles</span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- CTA -->
  <div class="mt-12 bg-gray-900 text-white rounded-2xl p-12 text-center">
    <h2 class="text-2xl font-serif font-bold mb-4">Vous avez quelque chose à dire qui mérite plus qu'un tweet.</h2>
    <p class="text-gray-400 mb-6"></p>
    <a href="<?=path("auth","register")?>"
       class="inline-block bg-green-700 text-white px-6 py-3 rounded-full font-semibold hover:bg-green-600">
      Devenir auteur de Ecole 221
    </a>
  </div>
</div>
