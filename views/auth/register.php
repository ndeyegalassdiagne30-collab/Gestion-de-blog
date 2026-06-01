<!-- Même style que login.php -->
<div class="bg-white rounded-2xl shadow-xl border border-gray-200 w-full max-w-md p-8">

  <div class="text-center mb-8">
    <div class="text-4xl mb-2"></div>
    <h1 class="text-2xl font-bold text-gray-900">Créer un compte</h1>
    <p class="text-sm text-gray-500 mt-1">Rejoignez la communauté Ecole 221</p>
  </div>

  <form method="POST" action="<?=path("auth","register")?>" class="space-y-4">
    <input type="hidden" name="controller" value="auth">
    <input type="hidden" name="action"     value="register">

    <!-- Nom -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
      <input type="text" name="nom"
             value="<?=e($_POST['nom'] ?? '')?>"
             class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-gray-500"
             placeholder="Votre nom">
      <span class="text-red-600 text-xs"> <?=$errors["nom"] ?? "" ?> </span>
    </div>

    <!-- Prénom -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
      <input type="text" name="prenom"
             value="<?=e($_POST['prenom'] ?? '')?>"
             class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-gray-500"
             placeholder="Votre prénom">
      <span class="text-red-600 text-xs"> <?=$errors["prenom"] ?? "" ?> </span>
    </div>

    <!-- Email -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
      <input type="email" name="email"
             value="<?=e($_POST['email'] ?? '')?>"
             class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-gray-500"
             placeholder="vous@exemple.com">
      <span class="text-red-600 text-xs"> <?=$errors["email"] ?? "" ?> </span>
    </div>

    <!-- Mot de passe -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
      <input type="password" name="mot_de_passe"
             class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-gray-500"
             placeholder="Minimum 6 caractères">
      <span class="text-red-600 text-xs"> <?=$errors["mot_de_passe"] ?? "" ?> </span>
    </div>

    <!-- Confirmer mot de passe -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer mot de passe</label>
      <input type="password" name="confirmer_mdp"
             class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-gray-500"
             placeholder="Répétez votre mot de passe">
      <span class="text-red-600 text-xs"> <?=$errors["confirmer_mdp"] ?? "" ?> </span>
    </div>

    <!-- Rôle -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Je m'inscris en tant que</label>
      <div class="flex gap-4">
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="radio" name="role" value="3"
                 <?= (($_POST['role'] ?? '3') === '3') ? 'checked' : '' ?>
                 class="accent-gray-900">
          <span class="text-sm text-gray-700">Lecteur</span>
        </label>
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="radio" name="role" value="2"
                 <?= (($_POST['role'] ?? '') === '2') ? 'checked' : '' ?>
                 class="accent-gray-900">
          <span class="text-sm text-gray-700">Auteur</span>
        </label>
      </div>
      <span class="text-red-600 text-xs"> <?=$errors["role"] ?? "" ?> </span>
    </div>

    <button type="submit" name="inscrire"
            class="w-full py-2.5 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition">
      S'inscrire
    </button>
  </form>

  <p class="mt-6 text-center text-sm text-gray-500">
    Déjà un compte ?
    <a href="<?=path("auth","login")?>" class="text-gray-900 font-semibold hover:underline">Se connecter</a>
  </p>

</div>
