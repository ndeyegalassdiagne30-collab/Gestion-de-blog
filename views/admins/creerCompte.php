<!-- CRÉER UN COMPTE — Admin -->
<header class="px-10 mt-8 mb-6">
  <h2 class="text-2xl font-bold text-gray-900">Créer un compte</h2>
  <p class="text-sm text-gray-500 mt-1">Ajoutez un auteur ou un lecteur directement.</p>
</header>

<section class="px-10 pb-10">
  <div class="max-w-lg bg-white border border-gray-200 rounded-xl p-8">

    <?php if(!empty($errors)): ?>
      <div class="mb-5 px-4 py-3 bg-red-50 text-red-700 text-sm rounded-lg border border-red-200">
        Veuillez corriger les erreurs ci-dessous.
      </div>
    <?php endif; ?>

    <form method="POST" action="<?=path("admin","saveCompte")?>">
      <input type="hidden" name="controller" value="admin">
      <input type="hidden" name="action"     value="saveCompte">

      <!-- Nom -->
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
        <input type="text" name="nom" value="<?=e($_POST['nom'] ?? '')?>"
               class="w-full px-4 py-2.5 border <?=!empty($errors['nom'])?'border-red-400':'border-gray-300'?> rounded-lg text-sm focus:outline-none focus:border-gray-500">
        <?php if(!empty($errors["nom"])): ?>
          <p class="text-xs text-red-500 mt-1"><?=$errors["nom"]?></p>
        <?php endif; ?>
      </div>

      <!-- Prénom -->
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
        <input type="text" name="prenom" value="<?=e($_POST['prenom'] ?? '')?>"
               class="w-full px-4 py-2.5 border <?=!empty($errors['prenom'])?'border-red-400':'border-gray-300'?> rounded-lg text-sm focus:outline-none focus:border-gray-500">
        <?php if(!empty($errors["prenom"])): ?>
          <p class="text-xs text-red-500 mt-1"><?=$errors["prenom"]?></p>
        <?php endif; ?>
      </div>

      <!-- Email -->
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" value="<?=e($_POST['email'] ?? '')?>"
               class="w-full px-4 py-2.5 border <?=!empty($errors['email'])?'border-red-400':'border-gray-300'?> rounded-lg text-sm focus:outline-none focus:border-gray-500">
        <?php if(!empty($errors["email"])): ?>
          <p class="text-xs text-red-500 mt-1"><?=$errors["email"]?></p>
        <?php endif; ?>
      </div>

      <!-- Mot de passe -->
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
        <input type="password" name="mot_de_passe"
               class="w-full px-4 py-2.5 border <?=!empty($errors['mot_de_passe'])?'border-red-400':'border-gray-300'?> rounded-lg text-sm focus:outline-none focus:border-gray-500"
               placeholder="Minimum 6 caractères">
        <?php if(!empty($errors["mot_de_passe"])): ?>
          <p class="text-xs text-red-500 mt-1"><?=$errors["mot_de_passe"]?></p>
        <?php endif; ?>
      </div>

      <!-- Rôle -->
      <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">Rôle</label>
        <div class="flex gap-4">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" name="role_id" value="3"
                   <?=($_POST['role_id'] ?? '3') === '3' ? 'checked' : ''?>>
            <span class="text-sm text-gray-700">Lecteur</span>
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" name="role_id" value="2"
                   <?=($_POST['role_id'] ?? '') === '2' ? 'checked' : ''?>>
            <span class="text-sm text-gray-700">Auteur</span>
          </label>
        </div>
      </div>

      <button type="submit"
              class="w-full py-2.5 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-700">
        Créer le compte
      </button>
    </form>

  </div>
</section>
