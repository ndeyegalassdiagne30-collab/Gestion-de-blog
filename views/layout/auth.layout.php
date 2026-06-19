<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ecole 221 — Connexion</title>
  <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&display=swap" rel="stylesheet">
</head>

<body class="bg-gradient-to-br from-gray-900 to-gray-800 font-sans antialiased min-h-screen flex items-center justify-center p-4">

  <!-- Flash message -->
  <?php if(isset($_SESSION["flash"])): ?>
    <div style="position:fixed;top:20px;left:50%;transform:translateX(-50%);z-index:50;"
         class="<?=$_SESSION['flash']['type']=='success'?'bg-green-50 text-green-800':'bg-red-50 text-red-800'?> border px-6 py-3 rounded-lg text-sm shadow">
      <?=e($_SESSION["flash"]["message"])?>
    </div>
    <?php unset($_SESSION["flash"]); ?>
  <?php endif; ?>

  <?= $content ?>

</body>
</html>
