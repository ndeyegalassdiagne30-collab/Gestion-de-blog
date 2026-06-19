<!-- UTILISATEURS ADMIN — même style tableau que le professeur -->
<header class="px-10 mt-8 mb-6">
  <h2 class="text-2xl font-bold text-gray-900">Utilisateurs</h2>
  <p class="text-sm text-gray-500 mt-1"><?=count($utilisateurs)?> comptes au total.</p>
</header>

<section class="px-10 pb-10">
  <!-- Filtres -->
  <div class="flex gap-2 mb-5">
    <a href="<?=path("admin","utilisateurs")?>"
       class="px-4 py-1.5 rounded-full text-sm <?=!$role?'bg-gray-900 text-white':'border border-gray-300 text-gray-600 hover:bg-gray-50'?>">
      Tous
    </a>
    <?php foreach(["lecteur"=>"Lecteur","auteur"=>"Auteur","admin"=>"Admin"] as $r=>$label): ?>
      <a href="<?=path("admin","utilisateurs",["role"=>$r])?>"
         class="px-4 py-1.5 rounded-full text-sm <?=$role===$r?'bg-gray-900 text-white':'border border-gray-300 text-gray-600 hover:bg-gray-50'?>">
        <?=$label?>
      </a>
    <?php endforeach; ?>
  </div>


  <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <?php if(empty($utilisateurs)): ?>
      <div class="py-16 text-center text-gray-400">Aucun utilisateur trouvé.</div>
    <?php else: ?>
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilisateur</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rôle</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Inscrit</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php foreach($utilisateurs as $u): ?>
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 bg-gray-800 text-white rounded-full flex items-center justify-center text-xs font-bold">
                    <?=strtoupper(substr($u["prenom"],0,1).substr($u["nom"],0,1))?>
                  </div>
                  <div>
                    <p class="font-medium text-sm"><?=e($u["prenom"]." ".$u["nom"])?></p>
                    <p class="text-xs text-gray-400"><?=e($u["email"])?></p>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4">
                <?php
                $roleColors = ["admin"=>"bg-blue-100 text-blue-700","auteur"=>"bg-green-100 text-green-700","lecteur"=>"bg-gray-100 text-gray-600"];
                ?>
                <span class="px-2 py-0.5 text-xs font-bold rounded-full <?=$roleColors[$u["role_nom"]]??"bg-gray-100 text-gray-600"?>">
                  <?=strtoupper($u["role_nom"])?>
                </span>
              </td>
              <td class="px-6 py-4">
                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold <?=$u["statut"]==="actif"?"bg-green-100 text-green-800":"bg-red-100 text-red-800"?>">
                  ● <?=strtoupper($u["statut"])?>
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-gray-400"><?=formatDate($u["created_at"])?></td>
              <td class="px-6 py-4 text-right">
                <?php if($u["statut"]==="actif"): ?>
                  <a href="<?=path("admin","suspendre",["id"=>$u["id"]])?>"
                     class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-700 rounded-md hover:bg-red-100 text-xs font-medium"
                     onclick="return confirm('Suspendre cet utilisateur ?')">
                    Suspendre
                  </a>
                <?php else: ?>
                  <a href="<?=path("admin","activer",["id"=>$u["id"]])?>"
                     class="inline-flex items-center px-3 py-1.5 bg-green-50 text-green-700 rounded-md hover:bg-green-100 text-xs font-medium"
                     onclick="return confirm('Réactiver cet utilisateur ?')">
                    Réactiver
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="5" class="px-6 py-3 text-xs text-gray-400 border-t border-gray-100">
              <?=count($utilisateurs)?> utilisateur(s)
            </td>
          </tr>
        </tfoot>
      </table>
    <?php endif; ?>
  </div>
</section>
