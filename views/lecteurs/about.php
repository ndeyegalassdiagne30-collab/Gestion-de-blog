<!-- PAGE À PROPOS -->
<div class="max-w-3xl mx-auto px-6 py-16">
  <p class="text-xs tracking-widest uppercase text-gray-400 mb-4">Ecole 221  Depuis 2022</p>
  <h1 class="text-4xl font-serif font-black leading-tight mb-6">Un journal pour les gens<br>qui font des produits.</h1>
  <p class="text-gray-500 leading-relaxed mb-10">
    Atelier publie des essais longs sur la conception, le code et le métier.
    Pas d'algorithme, pas de buzz.
  </p>

  <!-- Stats -->
  <div class="grid grid-cols-4 gap-6 mb-16 border-t border-b border-gray-200 py-8">
    <div class="text-center">
      <div class="text-2xl font-serif font-bold"><?=$stats["nb_articles"]?></div>
      <div class="text-xs uppercase tracking-widest text-gray-400">Articles</div>
    </div>
    <div class="text-center">
      <div class="text-2xl font-serif font-bold"><?=$stats["nb_auteurs"]?></div>
      <div class="text-xs uppercase tracking-widest text-gray-400">Auteurs</div>
    </div>
    <div class="text-center">
      <div class="text-2xl font-serif font-bold"><?=number_format($stats["nb_lecteurs"])?></div>
      <div class="text-xs uppercase tracking-widest text-gray-400">Lecteurs</div>
    </div>
    <div class="text-center">
      <div class="text-2xl font-serif font-bold">4 ans</div>
      <div class="text-xs uppercase tracking-widest text-gray-400">Que ça dure</div>
    </div>
  </div>

  <!-- Charte -->
  <h2 class="text-2xl font-serif font-bold mb-8">Ce qu'on tient pour vrai.</h2>
  <?php
  $charte = [
    ["01","L'article long n'est pas mort.","8 à 14 minutes de lecture, c'est notre format médian."],
    ["02","Pas d'algorithme.","Un sommaire éditorial choisi par une équipe humaine."],
    ["03","Une revue avant publication.","Chaque article passe par un éditeur. Délai moyen : 48h."],
    ["04","Commentaires modérés, vraiment.","Notre équipe lit les fils. Le ton n'est pas optionnel."],
    ["05","Pas de vente derrière.","Le seul revenu est l'abonnement. Aucun sponsor."],
  ];
  foreach($charte as $item): ?>
    <div class="flex gap-6 py-5 border-b border-gray-200">
      <div class="text-xl font-serif font-bold text-gray-200 pt-1 w-10 flex-shrink-0"><?=$item[0]?></div>
      <div>
        <h3 class="font-bold mb-1"><?=$item[1]?></h3>
        <p class="text-sm text-gray-500"><?=$item[2]?></p>
      </div>
    </div>
  <?php endforeach; ?>

  <!-- Contact -->
  <div class="mt-16">
    <h2 class="text-2xl font-serif font-bold mb-4">Écrivez-nous.</h2>
    <p class="text-sm text-gray-600 leading-loose">
      Rédaction · <a href="mailto:redaction@ecole221.com" class="font-medium text-gray-900">redaction@ecole221.com</a><br>
      Auteurs · <a href="mailto:auteurs@ecole221.com" class="font-medium text-gray-900">auteurs@ecole221.com</a>
    </p>
  </div>
</div>
