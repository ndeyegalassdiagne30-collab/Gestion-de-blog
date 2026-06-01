<!-- CATÉGORIES ADMIN -->
<header class="px-10 mt-8 mb-6">
  <h2 class="text-2xl font-bold text-gray-900">Catégories</h2>
  <p class="text-sm text-gray-500 mt-1">Organisez la taxonomie du journal.</p>
</header>

<section class="px-10 pb-10">
  <div class="grid grid-cols-3 gap-6">

    <!-- Tableau des catégories -->
    <div class="col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
      <?php if(empty($categories)): ?>
        <div class="py-16 text-center text-gray-400">Aucune catégorie.</div>
      <?php else: ?>
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Articles</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Auteurs</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <?php foreach($categories as $cat): ?>
              <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-semibold text-sm"><?=e($cat["nom"])?></td>
                <td class="px-6 py-4 font-mono text-xs text-gray-400"><?=e($cat["slug"])?></td>
                <td class="px-6 py-4 text-sm text-gray-600"><?=$cat["nb_articles"]?></td>
                <td class="px-6 py-4 text-sm text-gray-600"><?=$cat["nb_auteurs"]?></td>
                <td class="px-6 py-4 text-right">
                  <a href="<?=path("admin","deleteCategorie",["id"=>$cat["id"]])?>"
                     class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-700 rounded-md hover:bg-red-100 text-xs"
                     onclick="return confirm('Supprimer la catégorie « <?=e($cat["nom"]) ?> » ?')">
                    Supprimer
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

    <!-- Formulaire ajouter catégorie — même style que le professeur -->
    <div class="bg-white border border-gray-200 rounded-xl p-6">
      <p class="text-xs uppercase tracking-widest text-gray-400 font-bold mb-4">Ajouter une catégorie</p>

      <?php if(!empty($errors["nom"])): ?>
        <div class="mb-4 px-4 py-2 bg-red-50 text-red-700 text-sm rounded-lg border border-red-200">
          <?=$errors["nom"]?>
        </div>
      <?php endif; ?>

      <form method="POST" action="<?=path("admin","categories")?>">
        <input type="hidden" name="controller" value="admin">
        <input type="hidden" name="action"     value="categories">

        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
          <input type="text" name="nom" id="nom-cat"
                 class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-gray-500"
                 placeholder="Ex. Robotique"
                 oninput="slugAuto(this.value)">
        </div>

        <div class="mb-5">
          <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
          <input type="text" name="slug" id="slug-cat"
                 class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-mono focus:outline-none focus:border-gray-500"
                 placeholder="ex-robotique">
          <p class="text-xs text-gray-400 mt-1">Généré automatiquement si vide.</p>
        </div>

        <button type="submit" name="creer"
                class="w-full py-2.5 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-700">
          + Créer
        </button>
      </form>
    </div>

  </div>
</section>

<script>
function slugAuto(texte) {
  document.getElementById('slug-cat').value = texte
    .toLowerCase()
    .normalize('NFD').replace(/[̀-ͯ]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-|-$/g, '');
}
</script>
