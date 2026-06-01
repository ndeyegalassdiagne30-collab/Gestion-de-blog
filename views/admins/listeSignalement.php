<!-- SIGNALEMENTS ADMIN -->
<header class="px-10 mt-8 mb-6">
  <h2 class="text-2xl font-bold text-gray-900">Signalements</h2>
  <p class="text-sm text-gray-500 mt-1">Contenus signalés par la communauté.</p>
</header>

<section class="px-10 pb-10">
  <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <?php if(empty($signalements)): ?>
      <div class="py-16 text-center text-gray-400">Aucun signalement en attente. ✓</div>
    <?php else: ?>
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Motif</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Signalé par</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php foreach($signalements as $sig): ?>
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4">
                <span class="px-2 py-0.5 text-xs font-bold rounded <?=$sig["type"]==="article"?"bg-blue-100 text-blue-700":"bg-amber-100 text-amber-700"?>">
                  <?=strtoupper($sig["type"])?>
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-gray-700"><?=e($sig["motif"])?></td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <div class="w-6 h-6 bg-gray-800 text-white rounded-full flex items-center justify-center text-xs font-bold">
                    <?=strtoupper(substr($sig["signaleur_prenom"],0,1))?>
                  </div>
                  <span class="text-sm"><?=e($sig["signaleur_prenom"]." ".$sig["signaleur_nom"])?></span>
                </div>
              </td>
              <td class="px-6 py-4 text-sm text-gray-400"><?=formatDate($sig["created_at"])?></td>
              <td class="px-6 py-4">
                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold <?=$sig["statut"]==="ouvert"?"bg-amber-100 text-amber-800":"bg-green-100 text-green-800"?>">
                  ● <?=strtoupper($sig["statut"])?>
                </span>
              </td>
              <td class="px-6 py-4 text-right">
                <div class="flex justify-end gap-2">
                  <?php if($sig["statut"]==="ouvert"): ?>
                    <a href="<?=path("admin","resoudreSignal",["id"=>$sig["id"]])?>"
                       class="px-3 py-1.5 text-xs bg-green-600 text-white rounded-md hover:bg-green-700"
                       onclick="return confirm('Marquer comme résolu ?')">
                      Résoudre
                    </a>
                  <?php endif; ?>
                  <?php if($sig["type"]==="article"): ?>
                    <a href="<?=path("lecteur","article",["id"=>$sig["cible_id"]])?>" target="_blank"
                       class="px-3 py-1.5 text-xs border border-gray-300 rounded-md hover:bg-gray-50">
                      Examiner
                    </a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</section>
