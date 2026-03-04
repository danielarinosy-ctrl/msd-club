<?php
require_once '../config/database.php';

// Récupérer tous les camps
$stmt = $pdo->query("SELECT * FROM camps ORDER BY date_debut DESC");
$camps = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Liste des camps</h5>
        <a href="ajouter.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouveau camp
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom du camp</th>
                        <th>Dates</th>
                        <th>Lieu</th>
                        <th>Thème</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($camps as $camp): ?>
                    <tr>
                        <td><?= $camp['id'] ?></td>
                        <td><strong><?= htmlspecialchars($camp['nom']) ?></strong></td>
                        <td>
                            <?= date('d/m/Y', strtotime($camp['date_debut'])) ?> - 
                            <?= date('d/m/Y', strtotime($camp['date_fin'])) ?>
                        </td>
                        <td><?= htmlspecialchars($camp['lieu'] ?? '-') ?></td>
                        <td>
                            <span class="badge bg-info"><?= htmlspecialchars($camp['theme'] ?? 'Général') ?></span>
                        </td>
                        <td>
                            <a href="voir.php?id=<?= $camp['id'] ?>" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="modifier.php?id=<?= $camp['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="supprimer.php?id=<?= $camp['id'] ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce camp ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
