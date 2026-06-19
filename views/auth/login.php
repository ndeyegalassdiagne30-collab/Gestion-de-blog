
<div class="bg-white rounded-2xl shadow-xl border border-gray-200 w-full max-w-md p-8">

  <!-- Logo -->
  <div class="text-center mb-8">
    <div class="text-4xl mb-2"></div>
    <h1 class="text-2xl font-bold text-gray-900">Ecole 221</h1>
    <p class="text-sm text-gray-500 mt-1">Connectez-vous pour accéder à votre espace</p>
  </div>

  <!-- Erreur générale -->
  <span class="text-red-600 text-sm"> <?=$errors["connect"] ?? "" ?> </span>

  <form method="POST" action="<?=path("auth","login")?>" class="space-y-5 mt-4">
    <input type="hidden" name="controller" value="auth">
    <input type="hidden" name="action"     value="login">

    <!-- Email -->
    <div>
      <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Adresse email</label>
      <input type="email" name="email" id="email"
             value="<?=e($_POST['email'] ?? '')?>"
             class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-gray-500 focus:border-gray-500 outline-none"
             placeholder="vous@exemple.com">
      <span class="text-red-600 text-xs"> <?=$errors["email"] ?? "" ?> </span>
    </div>

    <!-- Mot de passe -->
    <div>
      <label for="mot_de_passe" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
      <input type="password" name="mot_de_passe" id="mot_de_passe"
             class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-gray-500 focus:border-gray-500 outline-none"
             placeholder="••••••••">
      <span class="text-red-600 text-xs"> <?=$errors["mot_de_passe"] ?? "" ?> </span>
    </div>

    <!-- Bouton -->
    <button type="submit" name="connect"
            class="w-full py-2.5 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition">
      Se connecter
    </button>
  </form>

  <p class="mt-6 text-center text-sm text-gray-500">
    Pas de compte ?
    <a href="<?=path("auth","register")?>" class="text-gray-900 font-semibold hover:underline">S'inscrire</a>
  </p>

  

</div>
