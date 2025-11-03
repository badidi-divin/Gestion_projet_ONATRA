<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}
?>

<!-- ===== MENU PRINCIPAL - ONATRA GESTION DE PROJETS ===== -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm fixed-top" style="background-color: #0B1F3A;">
  <div class="container-fluid px-4">

    <!-- Logo / Titre -->
    <a class="navbar-brand fw-bold text-uppercase d-flex align-items-center" href="index.php">
      ONATRA | Gestion de Projets
    </a>

    <!-- Bouton hamburger -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarONATRA" aria-controls="navbarONATRA" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Liens du menu -->
    <div class="collapse navbar-collapse" id="navbarONATRA">
      <?php
      function isActive($page) {
          return basename($_SERVER['PHP_SELF']) == $page ? 'active fw-bold text-warning' : '';
      }
      ?>

      <ul class="navbar-nav me-auto mb-2 mb-lg-0" style="font-size: 0.9rem;">
        <li class="nav-item">
          <a class="nav-link <?= isActive('index.php') ?>" href="index.php">
            <i class="bi bi-speedometer2 me-1"></i> Tableau de Bord
          </a>
        </li>

        <?php if ($_SESSION['role'] == 'admin'): ?>
        <li class="nav-item">
          <a class="nav-link <?= isActive('utilisateurs.php') ?>" href="utilisateurs.php">
            <i class="bi bi-people-fill me-1"></i> Utilisateurs
          </a>
        </li>
        <?php endif; ?>

        <li class="nav-item">
          <a class="nav-link <?= isActive('employes.php') ?>" href="employes.php">
            <i class="bi bi-person-badge me-1"></i> Employés
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= isActive('projets.php') ?>" href="projets.php">
            <i class="bi bi-kanban me-1"></i> Projets
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= isActive('ressources.php') ?>" href="ressources.php">
            <i class="bi bi-box-seam me-1"></i> Ressources
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= isActive('taches.php') ?>" href="taches.php">
            <i class="bi bi-list-task me-1"></i> Tâches
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= isActive('suivi.php') ?>" href="suivi.php">
            <i class="bi bi-graph-up-arrow me-1"></i> Suivi
          </a>
        </li>
      </ul>

      <!-- Profil utilisateur + Déconnexion directe -->
      <ul class="navbar-nav ms-auto" style="font-size: 0.9rem;">
        <li class="nav-item d-flex align-items-center">
          <span class="text-light me-3">
            <i class="bi bi-person-circle me-1"></i>
            <?= isset($_SESSION['username']) ? ucfirst($_SESSION['username']) : 'Utilisateur'; ?> (<?= $_SESSION['role']; ?>)
          </span>
          <a class="btn btn-danger btn-sm" href="deconnexion.php">
            <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
          </a>
        </li>
      </ul>

    </div>
  </div>
</nav>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Marges pour le contenu principal et style menu -->
<style>
body {
    padding-top: 70px;
}
.navbar-nav .nav-link {
    color: #f0f0f0;
    transition: 0.3s ease;
}
.navbar-nav .nav-link:hover {
    color: #ffd700 !important;
    transform: scale(1.05);
}
.navbar-nav .active {
    color: #ffd700 !important;
}
.dropdown-menu a.dropdown-item:hover {
    background-color: rgba(255, 215, 0, 0.1);
}
</style>
