<?php


// Connexion à la base
$conn = new mysqli("localhost", "root", "", "gestion_projet_onatra");
if ($conn->connect_error) {
    die("Échec de connexion : " . $conn->connect_error);
}

// Totaux globaux
function getTotal($conn, $table) {
    $res = $conn->query("SELECT COUNT(*) as total FROM $table");
    return $res ? $res->fetch_assoc()['total'] : 0;
}

$total_users = getTotal($conn, "utilisateurs");
$total_employes = getTotal($conn, "employes");
$total_projets = getTotal($conn, "projets");
$total_ressources = getTotal($conn, "ressources");
$total_taches = getTotal($conn, "taches");
$total_suivis = getTotal($conn, "suivis");

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau de Bord - ONATRA | Gestion de Projets</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {
    background: linear-gradient(to right, #e0f4ff, #ffffff);
    padding-top: 80px;
}
.card-hover {
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
    text-decoration: none;
}
.card-hover:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.25);
}
.card-body p {
    margin-bottom: 0;
}
</style>
</head>
<body>

<!-- Menu -->
<?php include 'menu.php'; ?>

<div class="container py-4">
    <h1 class="text-center mb-5 fw-bold text-primary">Tableau de Bord - ONATRA</h1>

    <!-- Cards Totaux -->
    <div class="row g-4 mb-5">

        <div class="col-md-4 col-lg-2">
            <a href="utilisateurs.php" class="card card-hover text-center text-decoration-none border-start border-primary border-4 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-people-fill fs-2 text-primary"></i>
                    <h6 class="card-title mt-2">Utilisateurs</h6>
                    <p class="fs-4 fw-bold text-primary"><?= $total_users ?></p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-lg-2">
            <a href="employes.php" class="card card-hover text-center text-decoration-none border-start border-success border-4 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-person-badge fs-2 text-success"></i>
                    <h6 class="card-title mt-2">Employés</h6>
                    <p class="fs-4 fw-bold text-success"><?= $total_employes ?></p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-lg-2">
            <a href="projets.php" class="card card-hover text-center text-decoration-none border-start border-info border-4 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-kanban fs-2 text-info"></i>
                    <h6 class="card-title mt-2">Projets</h6>
                    <p class="fs-4 fw-bold text-info"><?= $total_projets ?></p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-lg-2">
            <a href="ressources.php" class="card card-hover text-center text-decoration-none border-start border-warning border-4 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-box-seam fs-2 text-warning"></i>
                    <h6 class="card-title mt-2">Ressources</h6>
                    <p class="fs-4 fw-bold text-warning"><?= $total_ressources ?></p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-lg-2">
            <a href="taches.php" class="card card-hover text-center text-decoration-none border-start border-danger border-4 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-list-task fs-2 text-danger"></i>
                    <h6 class="card-title mt-2">Tâches</h6>
                    <p class="fs-4 fw-bold text-danger"><?= $total_taches ?></p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-lg-2">
            <a href="suivi.php" class="card card-hover text-center text-decoration-none border-start border-secondary border-4 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-graph-up-arrow fs-2 text-secondary"></i>
                    <h6 class="card-title mt-2">Suivi</h6>
                    <p class="fs-4 fw-bold text-secondary"><?= $total_suivis ?></p>
                </div>
            </a>
        </div>
    </div>

    <!-- Graphique Totaux -->
    <div class="card shadow p-3 mb-4">
        <h5 class="text-center mb-3">Totaux des entités</h5>
        <canvas id="totauxChart" style="height:300px;"></canvas>
    </div>
</div>

<script>
const ctx = document.getElementById('totauxChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Utilisateurs','Employés','Projets','Ressources','Tâches','Suivi'],
        datasets: [{
            label: 'Totaux',
            data: [<?= $total_users ?>, <?= $total_employes ?>, <?= $total_projets ?>, <?= $total_ressources ?>, <?= $total_taches ?>, <?= $total_suivis ?>],
            backgroundColor: ['#0d6efd','#198754','#0dcaf0','#ffc107','#dc3545','#6c757d']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
