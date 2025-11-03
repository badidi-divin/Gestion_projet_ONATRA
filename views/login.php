<?php
  include '../controllers/usercontroller.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - ONATRA | Gestion de Projets</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn { animation: fadeIn 0.8s ease-out; }

    /* Dégradé doux aux couleurs ONATRA */
    body {
      background: linear-gradient(135deg, #004080 0%, #0073e6 50%, #00aaff 100%);
      font-family: 'Inter', sans-serif;
    }

    /* Effet vitre */
    .glass {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Logo rond */
    .logo-circle {
      background: linear-gradient(135deg, #ffffff 0%, #e5e5e5 100%);
      border-radius: 50%;
      width: 70px;
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #004080;
      font-size: 1.8rem;
      font-weight: bold;
      margin: 0 auto 1rem auto;
      box-shadow: 0 4px 10px rgba(255, 255, 255, 0.3);
    }
  </style>
</head>

<body class="min-h-screen flex flex-col justify-between text-white">

  <!-- ===== HEADER ===== -->
  <header class="py-4 text-center text-white font-semibold tracking-wide bg-blue-900 shadow-md">
    Système de Gestion de Projets - ONATRA
  </header>

  <!-- ===== FORMULAIRE DE CONNEXION ===== -->
  <main class="flex-grow flex items-center justify-center px-4 py-10">
    <div class="glass rounded-3xl shadow-2xl p-8 w-full max-w-md animate-fadeIn">
      
      <!-- Logo -->
      <div class="text-center mb-6">
        <div class="logo-circle">
          <span>O</span>
        </div>
        <h2 class="text-2xl font-semibold mt-2 text-white">Espace de Connexion</h2>
        <p class="text-sm text-gray-200 mt-1">Accédez à votre tableau de bord</p>
      </div>

      <!-- Formulaire -->
      <form action="" method="post" class="space-y-6">
        <div>
          <label for="matricule" class="block text-sm font-medium mb-1 text-gray-100">Matricule</label>
          <input type="text" name="matricule" id="matricule" required
            class="w-full px-4 py-3 rounded-xl bg-white/15 text-white placeholder-gray-200 border border-white/20 focus:outline-none focus:ring-2 focus:ring-yellow-300 transition">
        </div>

        <div>
          <label for="mdp" class="block text-sm font-medium mb-1 text-gray-100">Mot de passe</label>
          <input type="password" name="mdp" id="mdp" required
            class="w-full px-4 py-3 rounded-xl bg-white/15 text-white placeholder-gray-200 border border-white/20 focus:outline-none focus:ring-2 focus:ring-yellow-300 transition">
        </div>

        <button type="submit" name="envoie"
          class="w-full py-3 rounded-xl font-semibold text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 shadow-lg hover:scale-[1.02] hover:shadow-xl transition duration-300">
          Se connecter
        </button>
      </form>

      <!-- Message d’erreur -->
      <?php if(isset($erreur)) : ?>
        <p class="text-center text-red-400 mt-4 font-medium"><?= $erreur; ?></p>
      <?php endif; ?>

      <!-- Liens secondaires -->

    </div>
  </main>

  <!-- ===== FOOTER ===== -->
  <footer class="text-center text-gray-200 py-4 text-sm bg-blue-900 border-t border-blue-800">
    &copy; <?= date('Y'); ?> ONATRA - Tous droits réservés.
  </footer>

</body>
</html>
