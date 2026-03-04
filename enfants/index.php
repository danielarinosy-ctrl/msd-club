<?php
require_once '../config/database.php';

// Récupérer tous les enfants
$stmt = $pdo->query("SELECT * FROM enfants ORDER BY nom, prenom");
$enfants = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Liste des enfants</h5>
        <a href="ajouter.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouvel enfant
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom complet</th>
                        <th>Âge</th>
                        <th>Parent</th>
                        <th>Téléphone parent</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($enfants as $enfant): 
                        $age = date_diff(date_create($enfant['date_naissance']), date_create('today'))->y;
                    ?>
                    <tr>
                        <td><?= $enfant['id'] ?></td>
                        <td><?= htmlspecialchars($enfant['prenom'] . ' ' . $enfant['nom']) ?></td>
                        <td><?= $age ?> ans</td>
                        <td><?= htmlspecialchars($enfant['parent_nom'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($enfant['parent_telephone'] ?? '-') ?></td>
                        <td>
                            <a href="modifier.php?id=<?= $enfant['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="supprimer.php?id=<?= $enfant['id'] ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet enfant ?')">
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
