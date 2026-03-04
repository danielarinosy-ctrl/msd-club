<?php
require_once 'config/database.php';

// Compter les moniteurs
$stmt = $pdo->query("SELECT COUNT(*) FROM moniteurs");
$total_moniteurs = $stmt->fetchColumn();

// Compter les enfants
$stmt = $pdo->query("SELECT COUNT(*) FROM enfants");
$total_enfants = $stmt->fetchColumn();

// Compter les camps
$stmt = $pdo->query("SELECT COUNT(*) FROM camps");
$total_camps = $stmt->fetchColumn();

// Compter les inscriptions actives
$stmt = $pdo->query("SELECT COUNT(*) FROM inscriptions");
$total_inscriptions = $stmt->fetchColumn();

// Derniers moniteurs ajoutés
$stmt = $pdo->query("SELECT * FROM moniteurs ORDER BY created_at DESC LIMIT 5");
$derniers_moniteurs = $stmt->fetchAll();

// Derniers enfants ajoutés
$stmt = $pdo->query("SELECT * FROM enfants ORDER BY created_at DESC LIMIT 5");
$derniers_enfants = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="text-center mb-4">Bienvenue au MSD Club</h1>
        <p class="text-center text-secondary">Antsirabe Ambohimena - Mandritsara</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <i class="bi bi-person-badge" style="font-size: 2rem; color: #667eea;"></i>
            <div class="stats-number"><?= $total_moniteurs ?></div>
            <div class="text-secondary">Moniteurs</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <i class="bi bi-people" style="font-size: 2rem; color: #43e97b;"></i>
            <div class="stats-number"><?= $total_enfants ?></div>
            <div class="text-secondary">Enfants</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <i class="bi bi-calendar-event" style="font-size: 2rem; color: #764ba2;"></i>
            <div class="stats-number"><?= $total_camps ?></div>
            <div class="text-secondary">Camps</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <i class="bi bi-cash-coin" style="font-size: 2rem; color: #38f9d7;"></i>
            <div class="stats-number"><?= $total_inscriptions ?></div>
            <div class="text-secondary">Inscriptions</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person-badge"></i> Derniers moniteurs ajoutés
                <a href="/msd-club/moniteurs/ajouter.php" class="btn btn-sm btn-primary float-end">+ Ajouter</a>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Rôle</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($derniers_moniteurs as $moniteur): ?>
                        <tr>
                            <td><?= htmlspecialchars($moniteur['prenom'] . ' ' . $moniteur['nom']) ?></td>
                            <td><?= htmlspecialchars($moniteur['role'] ?? 'Moniteur') ?></td>
                            <td>
                                <a href="/msd-club/moniteurs/modifier.php?id=<?= $moniteur['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-people"></i> Derniers enfants ajoutés
                <a href="/msd-club/enfants/ajouter.php" class="btn btn-sm btn-primary float-end">+ Ajouter</a>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Âge</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($derniers_enfants as $enfant): 
                            $age = date_diff(date_create($enfant['date_naissance']), date_create('today'))->y;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($enfant['prenom'] . ' ' . $enfant['nom']) ?></td>
                            <td><?= $age ?> ans</td>
                            <td>
                                <a href="/msd-club/enfants/modifier.php?id=<?= $enfant['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
