<?php include '../controllers/usercontroller.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Ajouter un utilisateur - ONATRA</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* petite animation pour la carte */
    @keyframes floatUp { from {opacity:0; transform: translateY(12px);} to {opacity:1; transform: translateY(0);} }
    .float-up { animation: floatUp 0.45s ease-out both; }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-slate-100 to-slate-200 font-sans text-slate-800">

  <header class="max-w-5xl mx-auto px-6 py-6">
    <div class="flex items-center gap-4">
     
      <div>
        <h1 class="text-lg font-bold">ONATRA • Gestion de projets</h1>
        <p class="text-sm text-slate-500">Créer un compte utilisateur</p>
      </div>
    </div>
  </header>

  <main class="flex items-center justify-center px-4 pb-12">
    <div class="w-full max-w-2xl">
      <div class="bg-white rounded-2xl shadow-md p-6 md:p-10 float-up border border-slate-100">

        <!-- En-tête du formulaire -->
        <div class="mb-6">
          <h2 class="text-2xl font-semibold text-slate-800">Ajouter un utilisateur</h2>
          <p class="text-sm text-slate-500 mt-1">Remplissez les informations ci-dessous pour créer un nouvel utilisateur.</p>
        </div>

        <!-- Form -->
        <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

          <!-- Prénom -->
          <div>
            <label for="prenom" class="block text-sm font-medium text-slate-700 mb-1">Prénom</label>
            <input id="prenom" name="prenom" type="text" placeholder="Ex: Jean" required
              class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-300">
          </div>

          <!-- Nom -->
          <div>
            <label for="nom" class="block text-sm font-medium text-slate-700 mb-1">Nom</label>
            <input id="nom" name="nom" type="text" placeholder="Ex: Mwamba" required
              class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-300">
          </div>

          <!-- Matricule / Username -->
          <div>
            <label for="matricule" class="block text-sm font-medium text-slate-700 mb-1">Matricule (nom d'utilisateur)</label>
            <input id="matricule" name="matricule" type="text" placeholder="e.g. ONATRA123" required
              class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-300">
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input id="email" name="email" type="email" placeholder="exemple@onatra.cd"
              class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-300">
          </div>

          <!-- Téléphone -->
          <div>
            <label for="telephone" class="block text-sm font-medium text-slate-700 mb-1">Téléphone</label>
            <input id="telephone" name="telephone" type="tel" placeholder="+243 812 345 678"
              class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-300">
          </div>

          <!-- Poste -->
          <div>
            <label for="poste" class="block text-sm font-medium text-slate-700 mb-1">Poste / Fonction</label>
            <input id="poste" name="poste" type="text" placeholder="Ex: Agent de terrain, Chef de projet"
              class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-300">
          </div>

          <!-- Date d'embauche -->
          <div>
            <label for="date_embauche" class="block text-sm font-medium text-slate-700 mb-1">Date d'embauche</label>
            <input id="date_embauche" name="date_embauche" type="date"
              class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-300">
          </div>

          <!-- Mot de passe -->
          <div class="md:col-span-2">
            <label for="mdp" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
            <div class="relative">
              <input id="mdp" name="mdp" type="password" minlength="8" placeholder="Au moins 8 caractères" required
                class="w-full pr-28 px-4 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-rose-300">
              <button type="button" id="togglePwd"
                class="absolute right-2 top-2.5 bg-white/10 text-slate-700 px-3 py-1 rounded-md text-sm hover:bg-white/20">Afficher</button>
            </div>

            <!-- Indicateur de force -->
            <div class="mt-2 flex items-center gap-3">
              <div id="pwdStrengthBar" class="h-2 w-48 rounded-full bg-slate-200 overflow-hidden">
                <div id="pwdStrengthFill" class="h-full w-0 bg-red-400 transition-all"></div>
              </div>
              <p id="pwdStrengthText" class="text-sm text-slate-500">Force : —</p>
            </div>
            <p class="text-xs text-slate-400 mt-2">Utilise au moins 8 caractères, lettres et chiffres. Les caractères spéciaux renforcent le mot de passe.</p>
          </div>

          <!-- Rôle -->
          <div>
            <label for="role" class="block text-sm font-medium text-slate-700 mb-1">Rôle</label>
            <select id="role" name="role" required
              class="w-full px-4 py-2 rounded-lg border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-300">
              <option value="">-- Sélectionnez un rôle --</option>
              <option value="admin">Administrateur</option>
              <option value="chef_projet">Chef de projet</option>
              <option value="responsable">Responsable</option>
              <option value="utilisateur">Utilisateur</option>
            </select>
          </div>

          <!-- Active / Actif -->
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Compte actif</label>
            <div class="flex items-center gap-4">
              <label class="inline-flex items-center gap-2">
                <input type="radio" name="actif" value="1" checked class="form-radio text-indigo-600">
                <span class="text-sm">Oui</span>
              </label>
              <label class="inline-flex items-center gap-2">
                <input type="radio" name="actif" value="0" class="form-radio text-indigo-600">
                <span class="text-sm">Non</span>
              </label>
            </div>
          </div>

          <!-- Boutons -->
          <div class="md:col-span-2 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="flex gap-3 w-full">
              <button type="submit" name="add_user"
                class="flex-1 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold shadow-sm transition">
                Enregistrer
              </button>
              <a href="login.php"
                class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 transition flex items-center justify-center">
                Retour
              </a>
            </div>

            <!-- message serveur -->
            <div class="w-full md:w-auto">
              <?php if(isset($msg)): ?>
                <div class="rounded-md bg-indigo-50 border border-indigo-100 text-indigo-700 px-3 py-2 text-sm"><?= htmlspecialchars($msg); ?></div>
              <?php endif; ?>
              <?php if(isset($erreur)): ?>
                <div class="rounded-md bg-red-50 border border-red-100 text-red-700 px-3 py-2 text-sm mt-2"><?= htmlspecialchars($erreur); ?></div>
              <?php endif; ?>
            </div>
          </div>

        </form>
      </div>
    </div>
  </main>

  <footer class="text-center text-xs text-slate-500 py-6">
    &copy; <?= date('Y'); ?> ONATRA — Tous droits réservés.
  </footer>

  <!-- ===== JS pour mot de passe & force ===== -->
  <script>
    const pwd = document.getElementById('mdp');
    const toggle = document.getElementById('togglePwd');
    const fill = document.getElementById('pwdStrengthFill');
    const text = document.getElementById('pwdStrengthText');

    toggle.addEventListener('click', () => {
      if (pwd.type === 'password') {
        pwd.type = 'text';
        toggle.textContent = 'Masquer';
      } else {
        pwd.type = 'password';
        toggle.textContent = 'Afficher';
      }
    });

    // simple fonction de score (client-side uniquement)
    function scorePassword(s) {
      let score = 0;
      if (!s) return score;
      // longueur
      score += Math.min(10, s.length) * 2;
      // variété de caractères
      if (/[0-9]/.test(s)) score += 10;
      if (/[a-z]/.test(s)) score += 10;
      if (/[A-Z]/.test(s)) score += 10;
      if (/[^A-Za-z0-9]/.test(s)) score += 15;
      return Math.min(100, score);
    }

    pwd.addEventListener('input', () => {
      const val = pwd.value;
      const s = scorePassword(val);
      fill.style.width = s + '%';
      if (s < 30) {
        fill.style.backgroundColor = '#ef4444'; // red-500
        text.textContent = 'Force : Faible';
      } else if (s < 65) {
        fill.style.backgroundColor = '#f59e0b'; // amber-500
        text.textContent = 'Force : Moyenne';
      } else {
        fill.style.backgroundColor = '#10b981'; // emerald-500
        text.textContent = 'Force : Forte';
      }
    });
  </script>
</body>
</html>
